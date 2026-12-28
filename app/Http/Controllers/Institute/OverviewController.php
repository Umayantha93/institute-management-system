<?php

namespace App\Http\Controllers\Institute;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\ClassSession;
use App\Models\Enrolment;
use App\Models\Payment;
use App\Models\Student;
use App\Models\TuitionClass;
use App\Support\Money;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class OverviewController extends Controller
{
    public function __invoke(Request $request): Response
    {
        $tenant = $request->attributes->get('tenant');
        $today = now('Asia/Colombo')->toDateString();

        $sessions = $tenant->classes()
            ->with(['sessions' => fn ($query) => $query->whereDate('starts_at', $today)->orderBy('starts_at'), 'teacher.user'])
            ->get()
            ->flatMap(fn (TuitionClass $class) => $class->sessions->map(fn ($session) => [
                'id' => $session->id,
                'name' => $class->name,
                'room' => $class->room,
                'starts_at' => $session->starts_at->timezone('Asia/Colombo')->format('h:i A'),
                'ends_at' => $session->ends_at->timezone('Asia/Colombo')->format('h:i A'),
                'status' => $session->status,
            ]))
            ->values();

        $payments = Payment::query()
            ->with(['student', 'allocations.charge.enrolment.tuitionClass'])
            ->where('tenant_id', $tenant->id)
            ->latest('paid_at')
            ->limit(6)
            ->get()
            ->map(fn (Payment $payment) => [
                'id' => $payment->id,
                'student' => $payment->student->full_name,
                'initials' => collect(explode(' ', $payment->student->full_name))->map(fn ($part) => mb_substr($part, 0, 1))->take(2)->implode(''),
                'class' => $payment->allocations->first()?->charge?->enrolment?->tuitionClass?->name,
                'method' => $payment->method,
                'paid_at' => $payment->paid_at->timezone('Asia/Colombo')->format('d M Y, h:i A'),
                'amount' => Money::format($payment->amount_cents),
                'status' => $payment->status,
            ]);

        $monthStart = now('Asia/Colombo')->startOfMonth();
        $collected = Payment::query()
            ->where('tenant_id', $tenant->id)
            ->where('status', 'paid')
            ->where('paid_at', '>=', $monthStart)
            ->sum('amount_cents');

        $todaySessions = ClassSession::query()
            ->where('tenant_id', $tenant->id)
            ->whereDate('starts_at', $today)
            ->get(['id', 'tuition_class_id']);

        $expected = Enrolment::query()
            ->where('tenant_id', $tenant->id)
            ->where('status', 'active')
            ->whereIn('tuition_class_id', $todaySessions->pluck('tuition_class_id'))
            ->count();

        $present = Attendance::query()
            ->where('tenant_id', $tenant->id)
            ->whereIn('class_session_id', $todaySessions->pluck('id'))
            ->whereIn('result', ['present', 'late'])
            ->count();

        return Inertia::render('institute/overview', [
            'stats' => [
                'students' => Student::query()->where('tenant_id', $tenant->id)->count(),
                'classes' => TuitionClass::query()->where('tenant_id', $tenant->id)->where('status', 'active')->count(),
                'attendance' => $expected > 0 ? (int) round(($present / $expected) * 100) : 0,
                'collected' => Money::format((int) $collected),
            ],
            'sessions' => $sessions,
            'payments' => $payments,
            'today' => now('Asia/Colombo')->format('l, d F Y'),
        ]);
    }
}
