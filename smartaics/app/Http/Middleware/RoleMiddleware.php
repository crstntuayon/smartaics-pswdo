<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        $user = $request->user();

        if (! $user) {
            abort(403);
        }

        // Map role names to IDs (adjust if needed)
        $roleMap = [
            'admin' => 1,
            'staff' => 2,
            'beneficiary' => 3,
        ];

        foreach ($roles as $role) {
            if (isset($roleMap[$role]) && $user->role_id === $roleMap[$role]) {
                return $next($request);
            }
        }

        abort(403);
    }
}
