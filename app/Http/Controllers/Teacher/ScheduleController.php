<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\ClassSession;
use App\Models\Membership;
use App\Models\TuitionClass;
use App\Support\Money;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class ScheduleController extends Controller
{
    public function schedule(Request $request): Response
    {
        $user = $request->user();
        $memberships = Membership::query()
            ->with('tenant')
            ->where('user_id', $user->id)
            ->where('role', 'teacher')
            ->where('status', 'active')
            ->get();

        $classIds = TuitionClass::query()
            ->whereIn('teacher_membership_id', $memberships->pluck('id'))
            ->pluck('id');

        $sessions = ClassSession::query()
            ->with(['tuitionClass.tenant', 'tuitionClass.enrolments'])
            ->whereIn('tuition_class_id', $classIds)
            ->whereDate('starts_at', now('Asia/Colombo')->toDateString())
            ->orderBy('starts_at')
            ->get();

        $selected = $sessions->firstWhere('id', $request->integer('session'))
            ?? $sessions->firstWhere('status', 'live')
            ?? $sessions->first();

        $roster = [];
        $checkedIn = 0;
        $total = 0;

        if ($selected) {
            $marks = Attendance::query()
                ->where('class_session_id', $selected->id)
                ->get()
                ->keyBy('enrolment_id');

            $enrolments = $selected->tuitionClass->enrolments()->with('student')->where('status', 'active')->get();
            $total = $enrolments->count();

            foreach ($enrolments as $enrolment) {
                $mark = $marks->get($enrolment->id);
                if ($mark) {
                    $checkedIn++;
                }
                $roster[] = [
                    'name' => $enrolment->student->full_name,
                    'initials' => collect(explode(' ', $enrolment->student->full_name))->map(fn ($part) => mb_substr($part, 0, 1))->take(2)->implode(''),
                    'time' => $mark?->marked_at?->timezone('Asia/Colombo')->format('h:i A'),
                    'result' => $mark?->result ?? 'unmarked',
                ];
            }
        }

        return Inertia::render('teacher/schedule', [
            'today' => now('Asia/Colombo')->format('l, d F Y'),
            'institutes' => $memberships->map(fn (Membership $membership) => [
                'name' => $membership->tenant->name,
                'city' => $membership->tenant->city,
            ]),
            'sessions' => $sessions->map(fn (ClassSession $session) => [
                'id' => $session->id,
                'name' => $session->tuitionClass->name,
                'institute' => $session->tuitionClass->tenant->name,
                'room' => $session->tuitionClass->room,
                'starts_at' => $session->starts_at->timezone('Asia/Colombo')->format('h:i A'),
                'ends_at' => $session->ends_at->timezone('Asia/Colombo')->format('h:i A'),
                'status' => $session->status,
            ]),
            'selected' => $selected ? [
                'id' => $selected->id,
                'name' => $selected->tuitionClass->name,
                'institute' => $selected->tuitionClass->tenant->name,
                'room' => $selected->tuitionClass->room,
                'starts_at' => $selected->starts_at->timezone('Asia/Colombo')->format('h:i A'),
                'ends_at' => $selected->ends_at->timezone('Asia/Colombo')->format('h:i A'),
                'checked_in' => $checkedIn,
                'total' => $total,
                'roster' => $roster,
            ] : null,
        ]);
    }

    public function classes(Request $request): Response
    {
        $membershipIds = Membership::query()
            ->where('user_id', $request->user()->id)
            ->where('role', 'teacher')
            ->pluck('id');

        $classes = TuitionClass::query()
            ->with('tenant')
            ->withCount('enrolments')
            ->whereIn('teacher_membership_id', $membershipIds)
            ->get()
            ->map(fn (TuitionClass $class) => [
                'name' => $class->name,
                'institute' => $class->tenant->name,
                'room' => $class->room,
                'students' => $class->enrolments_count,
                'fee' => Money::format($class->fee_cents),
            ]);

        return Inertia::render('teacher/classes', [
            'classes' => $classes,
        ]);
    }

    public function earnings(Request $request): Response
    {
        $membershipIds = Membership::query()
            ->where('user_id', $request->user()->id)
            ->where('role', 'teacher')
            ->pluck('id');

        $classes = TuitionClass::query()
            ->whereIn('teacher_membership_id', $membershipIds)
            ->with(['enrolments.charges.allocations'])
            ->get();

        $rows = $classes->map(function (TuitionClass $class) {
            $earned = $class->enrolments
                ->flatMap->charges
                ->flatMap->allocations
                ->sum('teacher_cents');

            return [
                'class' => $class->name,
                'earned' => Money::format((int) $earned),
            ];
        });

        return Inertia::render('teacher/earnings', [
            'rows' => $rows,
        ]);
    }
}
