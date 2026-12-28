<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __invoke(Request $request): RedirectResponse
    {
        $user = $request->user();

        if ($user?->is_platform_admin) {
            return redirect()->route('platform.billing');
        }

        $membership = $user?->activeMembership();

        if ($membership?->role === 'teacher') {
            return redirect()->route('teacher.schedule');
        }

        return redirect()->route('overview');
    }
}
