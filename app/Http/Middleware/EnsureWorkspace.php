<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureWorkspace
{
    public function handle(Request $request, Closure $next, string $area): Response
    {
        $user = $request->user();

        if ($user === null) {
            abort(403);
        }

        if ($area === 'platform') {
            abort_unless($user->is_platform_admin, 403);

            return $next($request);
        }

        $membership = $user->activeMembership();
        abort_unless($membership !== null, 403);

        if ($area === 'teacher') {
            abort_unless($membership->role === 'teacher', 403);
        }

        if ($area === 'institute') {
            abort_unless(in_array($membership->role, ['owner', 'employee'], true), 403);
        }

        $request->attributes->set('membership', $membership);
        $request->attributes->set('tenant', $membership->tenant);

        return $next($request);
    }
}
