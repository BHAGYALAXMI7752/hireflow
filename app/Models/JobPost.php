<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JobPost extends Model
{
    protected $fillable = ['title', 'company', 'department', 'location', 'work_mode', 'job_type', 'experience_level',
        'skills', 'salary_min', 'salary_max', 'description', 'requirements', 'screening_questions', 'status', 'recruiter_id'];

    protected $casts = ['screening_questions' => 'array'];

    public function recruiter() { return $this->belongsTo(User::class, 'recruiter_id'); }
    public function applications() { return $this->hasMany(Application::class); }

    public function initials(): string
    {
        return collect(explode(' ', $this->company))->filter()->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))->take(2)->join('');
    }

    public function salaryLabel(): string
    {
        $u = auth()->user();
        if ($u && !$u->allowed('can_view_salary')) {
            return 'Salary hidden';
        }
        return "₹{$this->salary_min}–{$this->salary_max} LPA";
    }

    public function skillList(): array
    {
        return array_values(array_filter(array_map('trim', explode(',', (string) $this->skills))));
    }
}
