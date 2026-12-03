<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Application extends Model
{
    const STAGES = [
        'applied' => 'New Applied',
        'screening' => 'Screening',
        'technical' => 'Technical Interview',
        'final' => 'Final Round',
        'offer' => 'Offer Sent',
        'rejected' => 'Rejected',
    ];

    protected $fillable = ['job_post_id', 'candidate_id', 'resume_url', 'screening_answers', 'stage', 'rating', 'notes'];
    protected $casts = ['screening_answers' => 'array'];

    public function job() { return $this->belongsTo(JobPost::class, 'job_post_id'); }
    public function candidate() { return $this->belongsTo(User::class, 'candidate_id'); }

    public function label(): string { return self::STAGES[$this->stage] ?? $this->stage; }

    public function stageClass(): string
    {
        return match ($this->stage) {
            'applied' => 'bg-blue-100 text-blue-800',
            'offer' => 'bg-green-100 text-green-800',
            'rejected' => 'bg-red-100 text-red-800',
            default => 'bg-amber-100 text-amber-800',
        };
    }
}
