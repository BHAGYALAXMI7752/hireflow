<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EnsureRole
{
    public function handle(Request $request, Closure $next, string ...$roles)
    {
        $user = $request->user();
        if (!$user) {
            return redirect()->route('login');
        }
        if ($user->status === 'suspended') {
            Auth::logout();
            $request->session()->invalidate();
            return redirect()->route('login')->withErrors(['email' => 'Your account has been suspended.']);
        }
        if (!in_array($user->role, $roles, true)) {
            abort_if($request->expectsJson(), 403, 'Forbidden');
            return redirect($user->home())->with('error', 'You do not have access to that page.');
        }
        return $next($request);
    }
}
