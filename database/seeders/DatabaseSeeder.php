<?php

namespace Database\Seeders;

use App\Models\Allocation;
use App\Models\Attendance;
use App\Models\Card;
use App\Models\Charge;
use App\Models\ClassSession;
use App\Models\Enrolment;
use App\Models\Membership;
use App\Models\Payment;
use App\Models\PlatformInvoice;
use App\Models\Student;
use App\Models\Tenant;
use App\Models\TuitionClass;
use App\Models\User;
use App\Actions\PostPayment;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::query()->create([
            'name' => 'Tharindu W.',
            'email' => 'tharindu@rosterly.lk',
            'password' => 'password',
            'email_verified_at' => now(),
            'is_platform_admin' => true,
        ]);

        $owner = User::query()->create([
            'name' => 'Tharindu W.',
            'email' => 'tharindu.w@apex.lk',
            'password' => 'password',
            'email_verified_at' => now(),
        ]);

        $teacherUser = User::query()->create([
            'name' => 'Kasun Jayasinghe',
            'email' => 'kasun@apex.lk',
            'password' => 'password',
            'email_verified_at' => now(),
        ]);

        $apex = Tenant::query()->create([
            'name' => 'Apex Institute',
            'slug' => 'apex-kandy',
            'city' => 'Kandy',
            'status' => 'active',
        ]);

        $zenith = Tenant::query()->create([
            'name' => 'Zenith Academy',
            'slug' => 'zenith-colombo',
            'city' => 'Colombo',
            'status' => 'active',
        ]);

        foreach ([
            ['Vision College', 'vision-galle', 'Galle'],
            ['Nova Academy', 'nova-matara', 'Matara'],
        ] as [$name, $slug, $city]) {
            Tenant::query()->create([
                'name' => $name,
                'slug' => $slug,
                'city' => $city,
                'status' => 'active',
            ]);
        }

        Membership::query()->create([
            'tenant_id' => $apex->id,
            'user_id' => $owner->id,
            'role' => 'owner',
            'title' => 'Institute admin',
        ]);

        $apexTeacher = Membership::query()->create([
            'tenant_id' => $apex->id,
            'user_id' => $teacherUser->id,
            'role' => 'teacher',
            'title' => 'Teacher',
        ]);

        $zenithTeacher = Membership::query()->create([
            'tenant_id' => $zenith->id,
            'user_id' => $teacherUser->id,
            'role' => 'teacher',
            'title' => 'Teacher',
        ]);

        $classes = [
            ['Grade 10 Mathematics', 'Grade 10', 'Mathematics', 'Hall', 'Hall A', '08:00:00', '09:30:00', 150000, $apexTeacher->id, $apex->id],
            ['Grade 11 Chemistry', 'Grade 11', 'Chemistry', 'Group', 'Room 02', '10:00:00', '11:30:00', 200000, $apexTeacher->id, $apex->id],
            ['Grade 7 English', 'Grade 7', 'English', 'Group', 'Room 03', '13:00:00', '14:30:00', 120000, $apexTeacher->id, $apex->id],
            ['A/L Physics', 'A/L', 'Physics', 'Hall', 'Hall B', '15:00:00', '17:00:00', 300000, $apexTeacher->id, $apex->id],
            ['Grade 10 Science', 'Grade 10', 'Science', 'Group', 'Hall A', '08:00:00', '10:00:00', 200000, $apexTeacher->id, $apex->id],
            ['Grade 10 English', 'Grade 10', 'English', 'Hall', 'Hall 2', '09:00:00', '10:30:00', 120000, $apexTeacher->id, $apex->id],
            ['A/L Chemistry', 'A/L', 'Chemistry', 'Hall', 'Hall B', '15:00:00', '16:30:00', 250000, $zenithTeacher->id, $zenith->id],
        ];

        $classModels = [];
        foreach ($classes as [$name, $grade, $subject, $mode, $room, $start, $end, $fee, $teacherId, $tenantId]) {
            $classModels[$name] = TuitionClass::query()->create([
                'tenant_id' => $tenantId,
                'teacher_membership_id' => $teacherId,
                'name' => $name,
                'grade' => $grade,
                'subject' => $subject,
                'mode' => $mode,
                'room' => $room,
                'weekday' => 6,
                'starts_at' => $start,
                'ends_at' => $end,
                'fee_cents' => $fee,
                'teacher_bps' => 7500,
                'capacity' => 45,
            ]);
        }

        $today = now('Asia/Colombo')->toDateString();
        $sessionMap = [];
        foreach ($classModels as $class) {
            $status = 'upcoming';
            if ($class->name === 'Grade 10 Mathematics') {
                $status = 'completed';
            }
            if ($class->name === 'Grade 11 Chemistry') {
                $status = 'live';
            }

            $sessionMap[$class->name] = ClassSession::query()->create([
                'tenant_id' => $class->tenant_id,
                'tuition_class_id' => $class->id,
                'starts_at' => $today.' '.$class->starts_at,
                'ends_at' => $today.' '.$class->ends_at,
                'status' => $status,
            ]);
        }

        $students = [
            ['Dulith Senevirathne', 'APX-1048', 'Grade 11', 'Grade 11 Chemistry', 'Nimal Senevirathne', '0775550101', true, 'present'],
            ['Kavindi Manage', 'APX-1102', 'Grade 10', 'Grade 10 Mathematics', 'Saman Manage', '0775550102', true, 'present'],
            ['Ravindu Silva', 'APX-1208', 'A/L', 'A/L Physics', 'Kumari Silva', '0775550103', true, 'late'],
            ['Wathsala Nissanka', 'APX-1301', 'Grade 9', 'Grade 7 English', 'Ajith Nissanka', '0775550104', true, 'present'],
            ['Senuri Perera', 'APX-1118', 'Grade 11', 'Grade 10 Mathematics', 'Anusha Perera', '0775550105', false, null],
            ['Tharusha Dissanayake', 'APX-1404', 'A/L', 'A/L Physics', 'Rohan Dissanayake', '0775550106', true, null],
            ['Amaya Hettiarachchi', 'APX-1240', 'Grade 10', 'Grade 10 English', 'Malini Hettiarachchi', '0775550107', true, null],
            ['Nethmi Perera', 'APX-1249', 'Grade 10', 'Grade 10 Science', 'Anusha Perera', '0775550182', false, null],
            ['Dineth Madushanka', 'APX-1051', 'Grade 11', 'Grade 11 Chemistry', 'Priyanthi Madushanka', '0775550108', true, 'present'],
            ['Sithumi Kothalawala', 'APX-1052', 'Grade 11', 'Grade 11 Chemistry', 'Lal Kothalawala', '0775550109', true, 'present'],
            ['Ravindu Manawadu', 'APX-1053', 'Grade 11', 'Grade 11 Chemistry', 'Champa Manawadu', '0775550110', true, 'present'],
            ['Nethmi Senarathne', 'APX-1054', 'Grade 11', 'Grade 11 Chemistry', 'Sunil Senarathne', '0775550111', true, 'present'],
            ['Sithmi Madhushika', 'APX-1055', 'Grade 11', 'Grade 11 Chemistry', 'Indika Madhushika', '0775550112', true, 'present'],
            ['Thilina Dissanayake', 'APX-1056', 'Grade 11', 'Grade 11 Chemistry', 'Fathima Dissanayake', '0775550113', true, 'present'],
            ['Wathmi Nanayakkara', 'APX-1057', 'Grade 11', 'Grade 11 Chemistry', 'Ruwan Nanayakkara', '0775550114', true, 'late'],
        ];

        $month = now('Asia/Colombo')->startOfMonth()->toDateString();
        $receipt = 142;

        foreach ($students as [$name, $admission, $grade, $className, $parent, $mobile, $paid, $attendance]) {
            $class = $classModels[$className];
            $student = Student::query()->create([
                'tenant_id' => $class->tenant_id,
                'admission_no' => $admission,
                'full_name' => $name,
                'grade' => $grade,
                'parent_name' => $parent,
                'parent_mobile' => '94'.substr($mobile, 1),
                'parent_relationship' => 'Guardian',
                'parent_locale' => 'Sinhala',
            ]);

            $enrolment = Enrolment::query()->create([
                'tenant_id' => $class->tenant_id,
                'student_id' => $student->id,
                'tuition_class_id' => $class->id,
                'status' => 'active',
                'starts_on' => $month,
            ]);

            Card::query()->create([
                'tenant_id' => $class->tenant_id,
                'enrolment_id' => $enrolment->id,
                'serial' => $admission.'-'.$class->id,
                'token' => Str::lower(Str::random(40)),
                'issued_at' => now(),
            ]);

            $charge = Charge::query()->create([
                'tenant_id' => $class->tenant_id,
                'enrolment_id' => $enrolment->id,
                'fee_month' => $month,
                'amount_cents' => $class->fee_cents,
                'paid_cents' => 0,
                'teacher_bps' => 7500,
                'status' => 'open',
            ]);

            if ($paid) {
                $amount = $class->name === 'A/L Physics' && $name === 'Ravindu Silva' ? 300000 : $class->fee_cents;
                if ($name === 'Tharusha Dissanayake') {
                    $amount = 200000;
                }

                $payment = Payment::query()->create([
                    'tenant_id' => $class->tenant_id,
                    'student_id' => $student->id,
                    'cashier_id' => $owner->id,
                    'receipt_no' => 'REC-'.str_pad((string) $receipt, 4, '0', STR_PAD_LEFT),
                    'method' => $receipt % 3 === 0 ? 'bank' : ($receipt % 2 === 0 ? 'cash' : 'card'),
                    'amount_cents' => $amount,
                    'status' => 'paid',
                    'paid_at' => now('Asia/Colombo')->subHours(20 - ($receipt % 10)),
                ]);
                $receipt++;

                $teacherCents = (int) round($amount * 0.75);
                Allocation::query()->create([
                    'payment_id' => $payment->id,
                    'charge_id' => $charge->id,
                    'amount_cents' => $amount,
                    'teacher_cents' => $teacherCents,
                    'institute_cents' => $amount - $teacherCents,
                ]);

                $charge->update([
                    'paid_cents' => $amount,
                    'status' => $amount >= $class->fee_cents ? 'paid' : 'partial',
                ]);

                app(PostPayment::class)->recordNotice($class->tenant, $student, $payment);
            }

            if ($attendance && isset($sessionMap[$className])) {
                Attendance::query()->create([
                    'tenant_id' => $class->tenant_id,
                    'class_session_id' => $sessionMap[$className]->id,
                    'enrolment_id' => $enrolment->id,
                    'result' => $attendance,
                    'marked_at' => now('Asia/Colombo')->setTime(10, 5 + ($receipt % 10)),
                    'source' => 'scan',
                ]);
            }
        }

        foreach (Tenant::all() as $tenant) {
            $registered = Student::query()->where('tenant_id', $tenant->id)->count();
            $paying = Payment::query()->where('tenant_id', $tenant->id)->where('status', 'paid')->distinct()->count('student_id');
            PlatformInvoice::query()->create([
                'tenant_id' => $tenant->id,
                'service_month' => $month,
                'registered_students' => max($registered, $tenant->slug === 'apex-kandy' ? 15 : 8),
                'paying_students' => $paying,
                'amount_cents' => $paying * 5000,
                'status' => $tenant->slug === 'nova-matara' ? 'overdue' : ($paying > 0 ? 'pending' : 'paid'),
            ]);
        }

        unset($admin);
    }
}
