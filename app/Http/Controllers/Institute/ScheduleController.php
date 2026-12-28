<?php

namespace App\Http\Controllers\Institute;

use App\Http\Controllers\Controller;
use App\Models\ClassSession;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class ScheduleController extends Controller
{
    public function __invoke(Request $request): Response
    {
        $tenant = $request->attributes->get('tenant');

        $sessions = ClassSession::query()
            ->with('tuitionClass.teacher.user')
            ->where('tenant_id', $tenant->id)
            ->whereDate('starts_at', now('Asia/Colombo')->toDateString())
            ->orderBy('starts_at')
            ->get()
            ->map(fn (ClassSession $session) => [
                'id' => $session->id,
                'name' => $session->tuitionClass->name,
                'room' => $session->tuitionClass->room,
                'teacher' => $session->tuitionClass->teacher?->user?->name,
                'starts_at' => $session->starts_at->timezone('Asia/Colombo')->format('h:i A'),
                'ends_at' => $session->ends_at->timezone('Asia/Colombo')->format('h:i A'),
                'status' => $session->status,
            ]);

        return Inertia::render('institute/schedule', [
            'today' => now('Asia/Colombo')->format('l, d F Y'),
            'sessions' => $sessions,
        ]);
    }
}
