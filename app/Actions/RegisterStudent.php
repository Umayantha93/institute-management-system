<?php

namespace App\Actions;

use App\Models\Card;
use App\Models\Charge;
use App\Models\Enrolment;
use App\Models\Student;
use App\Models\Tenant;
use App\Models\TuitionClass;
use App\Support\Phone;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class RegisterStudent
{
    /**
     * @param  array{
     *     full_name: string,
     *     admission_no: string,
     *     grade: string,
     *     parent_name: string,
     *     parent_mobile: string,
     *     parent_relationship: string,
     *     parent_locale: string,
     *     class_ids: list<int>
     * }  $data
     */
    public function handle(Tenant $tenant, array $data): Student
    {
        $mobile = Phone::normalize($data['parent_mobile']);

        if (! Phone::isValidLkMobile($mobile)) {
            throw ValidationException::withMessages([
                'parent_mobile' => 'Enter a valid Sri Lankan mobile number so the parent can receive the payment notice.',
            ]);
        }

        if ($data['class_ids'] === []) {
            throw ValidationException::withMessages([
                'class_ids' => 'Select at least one class.',
            ]);
        }

        return DB::transaction(function () use ($tenant, $data, $mobile) {
            $classes = TuitionClass::query()
                ->where('tenant_id', $tenant->id)
                ->whereIn('id', $data['class_ids'])
                ->where('status', 'active')
                ->lockForUpdate()
                ->get();

            if ($classes->count() !== count($data['class_ids'])) {
                throw ValidationException::withMessages([
                    'class_ids' => 'One or more selected classes are not available.',
                ]);
            }

            $student = Student::query()->create([
                'tenant_id' => $tenant->id,
                'admission_no' => $data['admission_no'],
                'full_name' => $data['full_name'],
                'grade' => $data['grade'],
                'parent_name' => $data['parent_name'],
                'parent_mobile' => $mobile,
                'parent_relationship' => $data['parent_relationship'],
                'parent_locale' => $data['parent_locale'],
                'status' => 'active',
            ]);

            $feeMonth = now('Asia/Colombo')->startOfMonth()->toDateString();

            foreach ($classes as $class) {
                $enrolment = Enrolment::query()->create([
                    'tenant_id' => $tenant->id,
                    'student_id' => $student->id,
                    'tuition_class_id' => $class->id,
                    'status' => 'active',
                    'starts_on' => now('Asia/Colombo')->toDateString(),
                ]);

                Card::query()->create([
                    'tenant_id' => $tenant->id,
                    'enrolment_id' => $enrolment->id,
                    'serial' => $student->admission_no.'-'.$class->id,
                    'token' => Str::lower(Str::random(40)),
                    'issued_at' => now(),
                ]);

                Charge::query()->create([
                    'tenant_id' => $tenant->id,
                    'enrolment_id' => $enrolment->id,
                    'fee_month' => $feeMonth,
                    'amount_cents' => $class->fee_cents,
                    'paid_cents' => 0,
                    'teacher_bps' => $class->teacher_bps,
                    'status' => 'open',
                ]);
            }

            return $student->load(['enrolments.tuitionClass', 'enrolments.card']);
        });
    }
}
