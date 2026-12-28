<?php

namespace App\Http\Controllers\Institute;

use App\Actions\PostPayment;
use App\Http\Controllers\Controller;
use App\Models\Charge;
use App\Models\Payment;
use App\Models\Student;
use App\Support\Money;
use App\Support\Phone;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class PaymentController extends Controller
{
    public function index(Request $request): Response
    {
        $tenant = $request->attributes->get('tenant');
        $tab = $request->string('tab', 'transactions')->toString();
        $selectedId = $request->integer('payment');

        $payments = Payment::query()
            ->with(['student', 'allocations.charge.enrolment.tuitionClass.teacher.user', 'notice'])
            ->where('tenant_id', $tenant->id)
            ->latest('paid_at')
            ->get()
            ->map(fn (Payment $payment) => $this->present($payment));

        $outstanding = Charge::query()
            ->with(['enrolment.student', 'enrolment.tuitionClass'])
            ->where('tenant_id', $tenant->id)
            ->where('status', '!=', 'paid')
            ->get()
            ->map(fn (Charge $charge) => [
                'id' => $charge->id,
                'student_id' => $charge->enrolment->student_id,
                'student' => $charge->enrolment->student->full_name,
                'parent_name' => $charge->enrolment->student->parent_name,
                'parent_mobile' => Phone::display($charge->enrolment->student->parent_mobile),
                'class' => $charge->enrolment->tuitionClass->name,
                'balance_cents' => $charge->balanceCents(),
                'balance' => Money::format($charge->balanceCents()),
                'status' => $charge->status,
            ]);

        $selected = $selectedId
            ? $payments->firstWhere('id', $selectedId)
            : $payments->first();

        $students = Student::query()
            ->where('tenant_id', $tenant->id)
            ->orderBy('full_name')
            ->get(['id', 'full_name', 'admission_no', 'parent_name', 'parent_mobile']);

        return Inertia::render('institute/payments', [
            'tab' => $tab,
            'month' => now('Asia/Colombo')->format('F Y'),
            'payments' => $payments,
            'outstanding' => $outstanding,
            'selected' => $selected,
            'students' => $students->map(fn (Student $student) => [
                'id' => $student->id,
                'full_name' => $student->full_name,
                'admission_no' => $student->admission_no,
                'parent_name' => $student->parent_name,
                'parent_mobile' => Phone::display($student->parent_mobile),
            ]),
        ]);
    }

    public function store(Request $request, PostPayment $postPayment): RedirectResponse
    {
        $tenant = $request->attributes->get('tenant');

        $data = $request->validate([
            'student_id' => ['required', 'integer'],
            'method' => ['required', 'in:cash,card,bank'],
            'allocations' => ['required', 'array', 'min:1'],
            'allocations.*.charge_id' => ['required', 'integer'],
            'allocations.*.amount_cents' => ['required', 'integer', 'min:0'],
        ]);

        $payment = $postPayment->handle($tenant, $request->user(), $data);

        return redirect()
            ->route('payments.index', ['payment' => $payment->id])
            ->with('success', 'Payment posted. Parent SMS and WhatsApp notice are ready.');
    }

    /**
     * @return array<string, mixed>
     */
    private function present(Payment $payment): array
    {
        $allocation = $payment->allocations->first();
        $teacher = $payment->allocations->sum('teacher_cents');
        $institute = $payment->allocations->sum('institute_cents');
        $total = max(1, $payment->amount_cents);

        return [
            'id' => $payment->id,
            'receipt_no' => $payment->receipt_no,
            'student' => $payment->student->full_name,
            'initials' => collect(explode(' ', $payment->student->full_name))->map(fn ($part) => mb_substr($part, 0, 1))->take(2)->implode(''),
            'class' => $allocation?->charge?->enrolment?->tuitionClass?->name,
            'amount' => Money::format($payment->amount_cents),
            'status' => $payment->status === 'paid' && $allocation?->charge?->status === 'partial' ? 'partial' : $payment->status,
            'method' => $payment->method,
            'paid_at' => $payment->paid_at->timezone('Asia/Colombo')->format('d M Y, h:i A'),
            'fee_month' => $allocation?->charge?->fee_month?->format('F Y'),
            'teacher_cents' => $teacher,
            'institute_cents' => $institute,
            'teacher_share' => Money::format((int) $teacher),
            'institute_share' => Money::format((int) $institute),
            'teacher_pct' => (int) round($teacher / $total * 100),
            'teacher_name' => $allocation?->charge?->enrolment?->tuitionClass?->teacher?->user?->name,
            'notice' => $payment->notice ? [
                'parent_name' => $payment->notice->parent_name,
                'parent_mobile' => Phone::display($payment->notice->parent_mobile),
                'sms_body' => $payment->notice->sms_body,
                'whatsapp_url' => $payment->notice->whatsapp_url,
                'sms_url' => 'sms:'.$payment->notice->parent_mobile.'?body='.rawurlencode($payment->notice->sms_body),
            ] : null,
        ];
    }
}
