<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class StaffTypeMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, string $staffType): Response
    {
        $user = $request->user();

        if (!$user || $user->role !== 'staff' || !$user->staff || $user->staff->jenis_staff !== $staffType) {
            abort(403, 'Unauthorized');
        }

        return $next($request);
    }
}
