<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function show()
    {
        $roles = User::ROLES;
        $signupRoles = config('hireflow.allow_admin_signup') ? $roles : array_diff_key($roles, ['ROLE_ADMIN' => 1]);
        return view('auth.login', compact('roles', 'signupRoles'));
    }

    public function login(Request $r)
    {
        $d = $r->validate([
            'email' => 'required|email',
            'password' => 'required',
            'role' => 'required|in:' . implode(',', array_keys(User::ROLES)),
        ]);

        if (!Auth::attempt(['email' => $d['email'], 'password' => $d['password']], $r->boolean('remember'))) {
            return back()->withErrors(['email' => 'Invalid email or password.'])->onlyInput('email', 'role');
        }

        $u = Auth::user();
        if ($u->status === 'suspended' || $u->role !== $d['role']) {
            $msg = $u->status === 'suspended' ? 'Your account has been suspended.' : 'This account is not registered as ' . User::ROLES[$d['role']] . '.';
            Auth::logout();
            $r->session()->invalidate();
            $r->session()->regenerateToken();
            return back()->withErrors(['role' => $msg])->onlyInput('email');
        }

        if ($u->status === 'invited') {
            $u->update(['status' => 'active']);
        }
        $r->session()->regenerate();
        AuditLog::record('Signed in', $u->email);
        return redirect()->intended($u->home());
    }

    public function register(Request $r)
    {
        $allowed = config('hireflow.allow_admin_signup') ? array_keys(User::ROLES) : ['ROLE_CANDIDATE', 'ROLE_RECRUITER'];
        $d = $r->validate([
            'name' => 'required|max:100',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:8',
            'role' => 'required|in:' . implode(',', $allowed),
        ]);
        $u = User::create($d + ['status' => 'active']);
        Auth::login($u);
        $r->session()->regenerate();
        AuditLog::record('Registered account (' . $u->role . ')', $u->email);
        return redirect($u->home())->with('success', 'Welcome to HireFlow!');
    }

    public function logout(Request $r)
    {
        Auth::logout();
        $r->session()->invalidate();
        $r->session()->regenerateToken();
        return redirect()->route('home');
    }
}
