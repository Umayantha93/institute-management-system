<?php

namespace App\Http\Controllers\Institute;

use App\Http\Controllers\Controller;
use App\Models\TuitionClass;
use App\Support\Money;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class ClassController extends Controller
{
    public function index(Request $request): Response
    {
        $tenant = $request->attributes->get('tenant');

        $classes = TuitionClass::query()
            ->with(['teacher.user'])
            ->withCount('enrolments')
            ->where('tenant_id', $tenant->id)
            ->orderBy('name')
            ->get()
            ->map(fn (TuitionClass $class) => [
                'id' => $class->id,
                'name' => $class->name,
                'grade' => $class->grade,
                'subject' => $class->subject,
                'mode' => $class->mode,
                'room' => $class->room,
                'teacher' => $class->teacher?->user?->name,
                'fee' => Money::format($class->fee_cents),
                'enrolments' => $class->enrolments_count,
                'capacity' => $class->capacity,
                'schedule' => $class->starts_at && $class->ends_at
                    ? substr((string) $class->starts_at, 0, 5).' – '.substr((string) $class->ends_at, 0, 5)
                    : '—',
            ]);

        return Inertia::render('institute/classes', [
            'classes' => $classes,
        ]);
    }
}
