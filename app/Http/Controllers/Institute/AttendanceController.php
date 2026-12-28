<?php

namespace App\Http\Controllers\Institute;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Card;
use App\Models\ClassSession;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class AttendanceController extends Controller
{
    public function index(Request $request): Response
    {
        $tenant = $request->attributes->get('tenant');
        $sessionId = $request->integer('session');

        $sessions = ClassSession::query()
            ->with('tuitionClass.teacher.user')
            ->where('tenant_id', $tenant->id)
            ->whereDate('starts_at', now('Asia/Colombo')->toDateString())
            ->orderBy('starts_at')
            ->get();

        $session = $sessions->firstWhere('id', $sessionId) ?? $sessions->firstWhere('status', 'live') ?? $sessions->first();

        $roster = [];
        $recent = [];
        $counts = ['present' => 0, 'late' => 0, 'unmarked' => 0, 'total' => 0];

        if ($session) {
            $enrolments = $session->tuitionClass->enrolments()
                ->with(['student', 'card'])
                ->where('status', 'active')
                ->get();

            $marks = Attendance::query()
                ->where('class_session_id', $session->id)
                ->get()
                ->keyBy('enrolment_id');

            $counts['total'] = $enrolments->count();

            foreach ($enrolments as $enrolment) {
                $mark = $marks->get($enrolment->id);
                $result = $mark?->result ?? 'unmarked';
                if ($result === 'present') {
                    $counts['present']++;
                } elseif ($result === 'late') {
                    $counts['late']++;
                } else {
                    $counts['unmarked']++;
                }

                $roster[] = [
                    'name' => $enrolment->student->full_name,
                    'admission_no' => $enrolment->student->admission_no,
                    'result' => $result,
                    'time' => $mark?->marked_at?->timezone('Asia/Colombo')->format('h:i A'),
                    'token' => $enrolment->card?->token,
                ];
            }

            $recent = Attendance::query()
                ->with('enrolment.student')
                ->where('class_session_id', $session->id)
                ->latest('marked_at')
                ->limit(8)
                ->get()
                ->map(fn (Attendance $attendance) => [
                    'name' => $attendance->enrolment->student->full_name,
                    'initials' => collect(explode(' ', $attendance->enrolment->student->full_name))->map(fn ($part) => mb_substr($part, 0, 1))->take(2)->implode(''),
                    'time' => $attendance->marked_at->timezone('Asia/Colombo')->format('h:i A'),
                    'result' => $attendance->result,
                ]);
        }

        return Inertia::render('institute/attendance', [
            'today' => now('Asia/Colombo')->format('l, d F Y'),
            'sessions' => $sessions->map(fn (ClassSession $item) => [
                'id' => $item->id,
                'name' => $item->tuitionClass->name,
                'room' => $item->tuitionClass->room,
                'teacher' => $item->tuitionClass->teacher?->user?->name,
                'starts_at' => $item->starts_at->timezone('Asia/Colombo')->format('h:i A'),
                'ends_at' => $item->ends_at->timezone('Asia/Colombo')->format('h:i A'),
                'status' => $item->status,
            ]),
            'session' => $session ? [
                'id' => $session->id,
                'name' => $session->tuitionClass->name,
                'room' => $session->tuitionClass->room,
                'teacher' => $session->tuitionClass->teacher?->user?->name,
                'starts_at' => $session->starts_at->timezone('Asia/Colombo')->format('h:i A'),
                'ends_at' => $session->ends_at->timezone('Asia/Colombo')->format('h:i A'),
                'status' => $session->status,
            ] : null,
            'counts' => $counts,
            'recent' => $recent,
            'roster' => $roster,
            'flashScan' => $request->session()->get('scan'),
        ]);
    }

    public function scan(Request $request): RedirectResponse
    {
        $tenant = $request->attributes->get('tenant');
        $data = $request->validate([
            'session_id' => ['required', 'integer'],
            'token' => ['required', 'string'],
        ]);

        $session = ClassSession::query()
            ->with('tuitionClass')
            ->where('tenant_id', $tenant->id)
            ->whereKey($data['session_id'])
            ->firstOrFail();

        $card = Card::query()
            ->with(['enrolment.student', 'enrolment.tuitionClass'])
            ->where('tenant_id', $tenant->id)
            ->where('token', $data['token'])
            ->whereNull('revoked_at')
            ->first();

        if ($card === null || $card->enrolment->tuition_class_id !== $session->tuition_class_id) {
            return back()->with('scan', [
                'ok' => false,
                'title' => 'Invalid for this session',
                'detail' => 'Refer to desk. No student details shown.',
            ]);
        }

        $existing = Attendance::query()
            ->where('class_session_id', $session->id)
            ->where('enrolment_id', $card->enrolment_id)
            ->first();

        if ($existing) {
            return back()->with('scan', [
                'ok' => true,
                'title' => 'Already marked',
                'detail' => $card->enrolment->student->full_name.' · '.$existing->marked_at->timezone('Asia/Colombo')->format('h:i A'),
            ]);
        }

        $lateAfter = $session->starts_at->copy()->addMinutes(10);
        $result = now()->greaterThan($lateAfter) ? 'late' : 'present';

        Attendance::query()->create([
            'tenant_id' => $tenant->id,
            'class_session_id' => $session->id,
            'enrolment_id' => $card->enrolment_id,
            'result' => $result,
            'marked_at' => now(),
            'source' => 'scan',
        ]);

        return back()->with('scan', [
            'ok' => true,
            'title' => 'Entry approved',
            'detail' => $card->enrolment->student->full_name.' · '.$card->enrolment->student->admission_no,
            'time' => now('Asia/Colombo')->format('h:i A'),
        ]);
    }

    public function close(Request $request): RedirectResponse
    {
        $tenant = $request->attributes->get('tenant');
        $session = ClassSession::query()
            ->where('tenant_id', $tenant->id)
            ->whereKey($request->integer('session_id'))
            ->firstOrFail();

        $session->update(['status' => 'completed']);

        return back()->with('success', 'Session closed.');
    }
}
