<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class RoleMiddleware
{
    /** Pemakaian: role:mentor (mentor+admin), role:admin, role:magang */
    public function handle(Request $request, Closure $next, string $role)
    {
        $u = $request->user();
        $ok = match ($role) {
            'admin' => $u?->isAdmin(),
            'mentor' => $u?->isMentor(),
            'magang' => $u?->isMagang(),
            default => false,
        };
        abort_unless($ok, 403);
        return $next($request);
    }
}
