<?php

namespace App\Actions;

use App\Models\Charge;
use App\Models\Payment;
use App\Models\PaymentNotice;
use App\Models\Student;
use App\Models\Tenant;
use App\Models\User;
use App\Support\Money;
use App\Support\Phone;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PostPayment
{
    /**
     * @param  array{student_id: int, method: string, allocations: list<array{charge_id: int, amount_cents: int}>}  $data
     */
    public function handle(Tenant $tenant, User $cashier, array $data): Payment
    {
        return DB::transaction(function () use ($tenant, $cashier, $data) {
            $student = Student::query()
                ->where('tenant_id', $tenant->id)
                ->whereKey($data['student_id'])
                ->lockForUpdate()
                ->firstOrFail();

            if (blank($student->parent_name) || blank($student->parent_mobile)) {
                throw ValidationException::withMessages([
                    'student_id' => 'This student has no parent name and mobile number, so a payment notice cannot be prepared.',
                ]);
            }

            $total = 0;
            $lockedCharges = [];

            foreach ($data['allocations'] as $row) {
                $charge = Charge::query()
                    ->where('tenant_id', $tenant->id)
                    ->whereKey($row['charge_id'])
                    ->lockForUpdate()
                    ->firstOrFail();

                $amount = (int) $row['amount_cents'];

                if ($amount <= 0) {
                    continue;
                }

                if ($amount > $charge->balanceCents()) {
                    throw ValidationException::withMessages([
                        'allocations' => 'A payment cannot exceed the remaining charge.',
                    ]);
                }

                $lockedCharges[] = [$charge, $amount];
                $total += $amount;
            }

            if ($total <= 0) {
                throw ValidationException::withMessages([
                    'allocations' => 'Enter an amount to collect.',
                ]);
            }

            $lastReceipt = Payment::query()
                ->where('tenant_id', $tenant->id)
                ->lockForUpdate()
                ->orderByDesc('id')
                ->value('receipt_no');
            $next = $lastReceipt ? ((int) substr((string) $lastReceipt, 4)) + 1 : 1;
            $receipt = 'REC-'.str_pad((string) $next, 4, '0', STR_PAD_LEFT);

            $payment = Payment::query()->create([
                'tenant_id' => $tenant->id,
                'student_id' => $student->id,
                'cashier_id' => $cashier->id,
                'receipt_no' => $receipt,
                'method' => $data['method'],
                'amount_cents' => $total,
                'status' => $data['method'] === 'bank' ? 'pending' : 'paid',
                'paid_at' => now(),
            ]);

            foreach ($lockedCharges as [$charge, $amount]) {
                $teacher = (int) round($amount * $charge->teacher_bps / 10000);
                $institute = $amount - $teacher;

                $payment->allocations()->create([
                    'charge_id' => $charge->id,
                    'amount_cents' => $amount,
                    'teacher_cents' => $teacher,
                    'institute_cents' => $institute,
                ]);

                if ($payment->status === 'paid') {
                    $charge->paid_cents += $amount;
                    $charge->status = $charge->balanceCents() === 0 ? 'paid' : 'partial';
                    $charge->save();
                }
            }

            if ($payment->status === 'paid') {
                $this->recordNotice($tenant, $student, $payment);
            }

            return $payment->load(['student', 'allocations.charge.enrolment.tuitionClass', 'notice']);
        });
    }

    public function recordNotice(Tenant $tenant, Student $student, Payment $payment): PaymentNotice
    {
        $balance = Charge::query()
            ->where('tenant_id', $tenant->id)
            ->whereHas('enrolment', fn ($query) => $query->where('student_id', $student->id))
            ->get()
            ->sum(fn (Charge $charge) => $charge->balanceCents());

        $body = sprintf(
            '%s: Payment received for %s. Receipt %s. Paid %s. Balance %s. Thank you.',
            $tenant->name,
            $student->full_name,
            $payment->receipt_no,
            Money::format($payment->amount_cents),
            Money::format((int) $balance),
        );

        $mobile = Phone::normalize($student->parent_mobile) ?? $student->parent_mobile;

        return PaymentNotice::query()->updateOrCreate(
            ['payment_id' => $payment->id],
            [
                'tenant_id' => $tenant->id,
                'parent_name' => $student->parent_name,
                'parent_mobile' => $mobile,
                'sms_body' => $body,
                'whatsapp_url' => 'https://wa.me/'.$mobile.'?text='.rawurlencode($body),
                'status' => 'ready',
            ],
        );
    }
}
