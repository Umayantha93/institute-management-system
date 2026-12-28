<?php

namespace App\Http\Controllers\Platform;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\PlatformInvoice;
use App\Models\Student;
use App\Models\Tenant;
use App\Support\Money;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class BillingController extends Controller
{
    public function index(Request $request): Response
    {
        $month = now('Asia/Colombo')->startOfMonth();
        $selectedId = $request->integer('tenant');

        $invoices = PlatformInvoice::query()
            ->with('tenant')
            ->whereDate('service_month', $month->toDateString())
            ->get();

        if ($invoices->isEmpty()) {
            $this->generate();
            $invoices = PlatformInvoice::query()
                ->with('tenant')
                ->whereDate('service_month', $month->toDateString())
                ->get();
        }

        $selected = $invoices->firstWhere('tenant_id', $selectedId) ?? $invoices->first();

        return Inertia::render('platform/billing', [
            'month' => $month->format('F Y'),
            'stats' => [
                'paying' => $invoices->sum('paying_students'),
                'fee' => Money::format(5000),
                'billed' => Money::format((int) $invoices->sum('amount_cents')),
            ],
            'invoices' => $invoices->map(fn (PlatformInvoice $invoice) => [
                'tenant_id' => $invoice->tenant_id,
                'institute' => $invoice->tenant->name,
                'paying_students' => $invoice->paying_students,
                'total' => Money::format($invoice->amount_cents),
                'status' => $invoice->status,
            ]),
            'selected' => $selected ? [
                'institute' => $selected->tenant->name,
                'registered' => $selected->registered_students,
                'unpaid' => max(0, $selected->registered_students - $selected->paying_students),
                'paying' => $selected->paying_students,
                'total' => Money::format($selected->amount_cents),
            ] : null,
        ]);
    }

    public function generateInvoices(): RedirectResponse
    {
        $this->generate();

        return back()->with('success', 'Platform invoices generated for paying students only.');
    }

    public function institutes(): Response
    {
        return Inertia::render('platform/institutes', [
            'institutes' => Tenant::query()->withCount('students')->orderBy('name')->get()->map(fn (Tenant $tenant) => [
                'name' => $tenant->name,
                'city' => $tenant->city,
                'status' => $tenant->status,
                'students' => $tenant->students_count,
            ]),
        ]);
    }

    private function generate(): void
    {
        $month = now('Asia/Colombo')->startOfMonth();

        foreach (Tenant::query()->where('status', 'active')->get() as $tenant) {
            $registered = Student::query()->where('tenant_id', $tenant->id)->count();
            $paying = Payment::query()
                ->where('tenant_id', $tenant->id)
                ->where('status', 'paid')
                ->whereHas('allocations.charge', fn ($query) => $query->whereDate('fee_month', $month->toDateString()))
                ->distinct('student_id')
                ->count('student_id');

            $invoice = PlatformInvoice::query()->firstOrNew([
                'tenant_id' => $tenant->id,
                'service_month' => $month->toDateString(),
            ]);

            $invoice->fill([
                'registered_students' => $registered,
                'paying_students' => $paying,
                'amount_cents' => $paying * $tenant->platform_fee_cents,
            ]);

            if (! $invoice->exists) {
                $invoice->status = $paying > 0 ? 'pending' : 'paid';
            }

            $invoice->save();
        }
    }
}
