<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class EnsurePermission
{
    public function handle(Request $request, Closure $next, string $permission)
    {
        $user = $request->user();
        if (!$user || !$user->allowed($permission)) {
            abort_if($request->expectsJson(), 403, 'Your role does not have this permission.');
            return redirect($user?->home() ?? route('login'))->with('error', 'Your role does not have this permission.');
        }
        return $next($request);
    }
}
