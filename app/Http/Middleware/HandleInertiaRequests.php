<?php

namespace App\Http\Middleware;

use Illuminate\Http\Request;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
    protected $rootView = 'app';

    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    /**
     * @return array<string, mixed>
     */
    public function share(Request $request): array
    {
        $user = $request->user();
        $membership = $user?->activeMembership();

        return [
            ...parent::share($request),
            'name' => config('app.name'),
            'auth' => [
                'user' => $user,
            ],
            'workspace' => $membership ? [
                'role' => $membership->role,
                'title' => $membership->title,
                'tenant' => [
                    'id' => $membership->tenant->id,
                    'name' => $membership->tenant->name,
                    'city' => $membership->tenant->city,
                    'slug' => $membership->tenant->slug,
                ],
            ] : ($user?->is_platform_admin ? [
                'role' => 'platform',
                'title' => 'Super admin',
                'tenant' => null,
            ] : null),
            'flash' => [
                'success' => $request->session()->get('success'),
            ],
            'sidebarOpen' => ! $request->hasCookie('sidebar_state') || $request->cookie('sidebar_state') === 'true',
        ];
    }
}
