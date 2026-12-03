<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\AuditLog;
use App\Models\JobPost;
use App\Models\RolePermission;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AdminController extends Controller
{
    const PERMS = [
        'can_post_jobs' => 'Post jobs',
        'can_view_salary' => 'View salary data',
        'can_approve_offers' => 'Approve offers',
        'can_manage_users' => 'Manage users',
    ];

    public function team()
    {
        return view('admin.team', ['users' => User::orderBy('role')->orderBy('name')->get()]);
    }

    public function invite(Request $r)
    {
        $d = $r->validate([
            'name' => 'required|max:100', 'email' => 'required|email|unique:users',
            'role' => 'required|in:' . implode(',', array_keys(User::ROLES)), 'department' => 'nullable|max:80',
        ]);
        $tmp = Str::password(10, symbols: false);
        User::create($d + ['password' => $tmp, 'status' => 'invited']);
        AuditLog::record('Invited member (' . $d['role'] . ')', $d['email']);
        return back()->with('success', "Invited {$d['email']}. Temporary password: {$tmp}");
    }

    public function update(Request $r, User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', "You can't change your own role or status.");
        }
        $d = $r->validate([
            'role' => 'sometimes|in:' . implode(',', array_keys(User::ROLES)),
            'status' => 'sometimes|in:active,invited,suspended',
        ]);
        $user->update($d);
        AuditLog::record('Updated user ' . json_encode($d), $user->email);
        return back()->with('success', 'Member updated.');
    }

    public function permissions()
    {
        return view('admin.permissions', ['perms' => self::PERMS, 'rows' => RolePermission::all()->keyBy('role')]);
    }

    public function toggle(Request $r)
    {
        $d = $r->validate([
            'role' => 'required|in:ROLE_RECRUITER,ROLE_CANDIDATE',
            'permission' => 'required|in:' . implode(',', array_keys(self::PERMS)),
            'value' => 'required|boolean',
        ]);
        RolePermission::where('role', $d['role'])->update([$d['permission'] => $d['value']]);
        AuditLog::record(($d['value'] ? 'Granted ' : 'Revoked ') . $d['permission'], $d['role']);
        return ['ok' => true];
    }

    public function analytics()
    {
        $byStage = Application::selectRaw('stage, count(*) as c')->groupBy('stage')->pluck('c', 'stage');
        $weeks = collect(range(7, 0))->map(function ($i) {
            $start = now()->startOfWeek()->subWeeks($i);
            return ['label' => $start->format('d M'), 'count' => Application::whereBetween('created_at', [$start, $start->copy()->endOfWeek()])->count()];
        });
        $top = JobPost::withCount('applications')->orderByDesc('applications_count')->take(5)->get();
        $totals = [
            'Users' => User::count(), 'Open jobs' => JobPost::where('status', 'open')->count(),
            'Applications' => Application::count(), 'Offers sent' => $byStage['offer'] ?? 0,
        ];
        return view('admin.analytics', compact('byStage', 'weeks', 'top', 'totals'));
    }

    public function audit()
    {
        return view('admin.audit', ['logs' => AuditLog::with('actor')->latest('id')->paginate(25)]);
    }
}
