<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    const ROLES = [
        'ROLE_CANDIDATE' => 'Job Seeker',
        'ROLE_RECRUITER' => 'Recruiter',
        'ROLE_ADMIN' => 'Super Admin',
    ];

    protected $fillable = ['name', 'email', 'password', 'role', 'department', 'status'];
    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return ['email_verified_at' => 'datetime', 'password' => 'hashed'];
    }

    public function home(): string
    {
        return match ($this->role) {
            'ROLE_ADMIN' => route('admin.team'),
            'ROLE_RECRUITER' => route('recruiter.dashboard'),
            default => route('candidate.discover'),
        };
    }

    public function roleLabel(): string
    {
        return self::ROLES[$this->role] ?? $this->role;
    }

    public function initials(): string
    {
        return collect(explode(' ', trim($this->name)))->filter()->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))->take(2)->join('');
    }

    /** Permission matrix check. Super Admin always passes so the matrix can never lock them out. */
    public function allowed(string $perm): bool
    {
        if ($this->role === 'ROLE_ADMIN') {
            return true;
        }
        static $cache = [];
        $cache[$this->role] ??= RolePermission::where('role', $this->role)->first()?->toArray() ?? [];
        return (bool) ($cache[$this->role][$perm] ?? false);
    }

    public function savedJobs()
    {
        return $this->belongsToMany(JobPost::class, 'saved_jobs', 'user_id', 'job_post_id');
    }
}
