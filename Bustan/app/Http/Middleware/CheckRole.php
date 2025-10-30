<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $roles = func_get_args();
        array_shift($roles); // $request
        array_shift($roles); // $next
        $roles = $roles[0] ?? [];
        if (!is_array($roles)) {
            $roles = [$roles];
        }
        $user = auth()->user();
        if (!$user || !in_array($user->role->nama_role ?? '', $roles)) {
            abort(403, 'Unauthorized');
        }
        return $next($request);
    }
}
