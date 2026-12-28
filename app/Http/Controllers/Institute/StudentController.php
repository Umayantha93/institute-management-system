<?php

namespace App\Http\Controllers\Institute;

use App\Actions\RegisterStudent;
use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Models\TuitionClass;
use App\Support\Money;
use App\Support\Phone;
use App\Support\QrCodeSvg;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class StudentController extends Controller
{
    public function index(Request $request): Response
    {
        $tenant = $request->attributes->get('tenant');
        $search = trim((string) $request->string('q'));

        $students = Student::query()
            ->with(['enrolments.tuitionClass'])
            ->where('tenant_id', $tenant->id)
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($inner) use ($search) {
                    $inner->where('full_name', 'like', "%{$search}%")
                        ->orWhere('admission_no', 'like', "%{$search}%")
                        ->orWhere('parent_mobile', 'like', "%{$search}%")
                        ->orWhere('parent_name', 'like', "%{$search}%");
                });
            })
            ->orderBy('full_name')
            ->get()
            ->map(fn (Student $student) => [
                'id' => $student->id,
                'full_name' => $student->full_name,
                'admission_no' => $student->admission_no,
                'grade' => $student->grade,
                'parent_name' => $student->parent_name,
                'parent_mobile' => Phone::display($student->parent_mobile),
                'classes' => $student->enrolments->pluck('tuitionClass.name')->filter()->values(),
            ]);

        return Inertia::render('institute/students/index', [
            'students' => $students,
            'q' => $search,
        ]);
    }

    public function create(Request $request): Response
    {
        $tenant = $request->attributes->get('tenant');

        $classes = TuitionClass::query()
            ->where('tenant_id', $tenant->id)
            ->where('status', 'active')
            ->orderBy('name')
            ->get()
            ->map(fn (TuitionClass $class) => [
                'id' => $class->id,
                'name' => $class->name,
                'mode' => $class->mode,
                'fee' => Money::format($class->fee_cents),
                'fee_cents' => $class->fee_cents,
            ]);

        return Inertia::render('institute/students/create', [
            'classes' => $classes,
            'nextAdmission' => 'APX-'.str_pad((string) (Student::query()->where('tenant_id', $tenant->id)->count() + 1249), 4, '0', STR_PAD_LEFT),
        ]);
    }

    public function store(Request $request, RegisterStudent $registerStudent): RedirectResponse
    {
        $tenant = $request->attributes->get('tenant');

        $data = $request->validate([
            'full_name' => ['required', 'string', 'max:120'],
            'admission_no' => ['required', 'string', 'max:40'],
            'grade' => ['required', 'string', 'max:40'],
            'parent_name' => ['required', 'string', 'max:120'],
            'parent_mobile' => ['required', 'string', 'max:20'],
            'parent_relationship' => ['required', 'string', 'max:40'],
            'parent_locale' => ['required', 'string', 'max:40'],
            'class_ids' => ['required', 'array', 'min:1'],
            'class_ids.*' => ['integer'],
        ], [
            'parent_name.required' => 'Parent name is required so the payment notice can be addressed.',
            'parent_mobile.required' => 'Parent mobile number is required so the system can send an SMS or WhatsApp link after payment.',
            'class_ids.required' => 'Select at least one class.',
        ]);

        $student = $registerStudent->handle($tenant, $data);

        return redirect()
            ->route('students.show', $student)
            ->with('success', 'Student registered. Class cards are ready to issue.');
    }

    public function show(Request $request, Student $student): Response
    {
        $tenant = $request->attributes->get('tenant');
        abort_unless($student->tenant_id === $tenant->id, 404);

        $student->load(['enrolments.tuitionClass', 'enrolments.card', 'enrolments.charges']);

        return Inertia::render('institute/students/show', [
            'student' => [
                'id' => $student->id,
                'full_name' => $student->full_name,
                'admission_no' => $student->admission_no,
                'grade' => $student->grade,
                'parent_name' => $student->parent_name,
                'parent_mobile' => Phone::display($student->parent_mobile),
                'parent_relationship' => $student->parent_relationship,
                'parent_locale' => $student->parent_locale,
                'cards' => $student->enrolments->map(fn ($enrolment) => [
                    'id' => $enrolment->id,
                    'class' => $enrolment->tuitionClass->name.' · '.$enrolment->tuitionClass->mode,
                    'serial' => $enrolment->card?->serial,
                    'token' => $enrolment->card?->token,
                    'qr' => $enrolment->card ? QrCodeSvg::make($enrolment->card->token, 140) : null,
                    'balance' => Money::format($enrolment->charges->sum(fn ($charge) => $charge->balanceCents())),
                ]),
            ],
        ]);
    }
}
