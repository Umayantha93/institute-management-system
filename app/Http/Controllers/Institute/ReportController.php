<?php

namespace App\Http\Controllers\Institute;

use App\Http\Controllers\Controller;
use App\Models\Allocation;
use App\Models\Charge;
use App\Models\Payment;
use App\Models\Student;
use App\Support\Money;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class ReportController extends Controller
{
    public function earnings(Request $request): Response
    {
        $tenant = $request->attributes->get('tenant');

        $rows = Allocation::query()
            ->with(['charge.enrolment.tuitionClass.teacher.user', 'payment'])
            ->whereHas('payment', fn ($query) => $query->where('tenant_id', $tenant->id)->where('status', 'paid'))
            ->get()
            ->groupBy(fn (Allocation $allocation) => $allocation->charge->enrolment->tuitionClass->name)
            ->map(function ($group, $name) {
                $paid = $group->sum('amount_cents');
                $teacher = $group->sum('teacher_cents');
                $institute = $group->sum('institute_cents');

                return [
                    'class' => $name,
                    'teacher' => $group->first()->charge->enrolment->tuitionClass->teacher?->user?->name,
                    'paid' => Money::format((int) $paid),
                    'teacher_share' => Money::format((int) $teacher),
                    'institute_share' => Money::format((int) $institute),
                ];
            })
            ->values();

        return Inertia::render('institute/reports', [
            'rows' => $rows,
            'month' => now('Asia/Colombo')->format('F Y'),
        ]);
    }

    public function payouts(Request $request): Response
    {
        $tenant = $request->attributes->get('tenant');

        $rows = Allocation::query()
            ->with(['charge.enrolment.tuitionClass.teacher.user', 'payment'])
            ->whereHas('payment', fn ($query) => $query->where('tenant_id', $tenant->id)->where('status', 'paid'))
            ->get()
            ->groupBy(fn (Allocation $allocation) => $allocation->charge->enrolment->tuitionClass->teacher?->user?->name ?? 'Unassigned')
            ->map(fn ($group, $name) => [
                'teacher' => $name,
                'earned' => Money::format((int) $group->sum('teacher_cents')),
                'classes' => $group->pluck('charge.enrolment.tuitionClass.name')->unique()->values(),
            ])
            ->values();

        return Inertia::render('institute/payouts', [
            'rows' => $rows,
        ]);
    }

    public function team(Request $request): Response
    {
        $tenant = $request->attributes->get('tenant');

        return Inertia::render('institute/team', [
            'members' => $tenant->memberships()->with('user')->get()->map(fn ($membership) => [
                'name' => $membership->user->name,
                'email' => $membership->user->email,
                'role' => $membership->role,
                'title' => $membership->title,
            ]),
        ]);
    }

    public function settings(Request $request): Response
    {
        $tenant = $request->attributes->get('tenant');

        return Inertia::render('institute/settings', [
            'tenant' => [
                'name' => $tenant->name,
                'city' => $tenant->city,
                'timezone' => $tenant->timezone,
                'platform_fee' => Money::format($tenant->platform_fee_cents),
            ],
            'arrears' => Charge::query()->where('tenant_id', $tenant->id)->where('status', '!=', 'paid')->count(),
            'students' => Student::query()->where('tenant_id', $tenant->id)->count(),
            'collected' => Money::format((int) Payment::query()->where('tenant_id', $tenant->id)->where('status', 'paid')->sum('amount_cents')),
        ]);
    }
}
