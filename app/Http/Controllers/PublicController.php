<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\JobPost;
use Illuminate\Http\Request;

class PublicController extends Controller
{
    public function home()
    {
        $featured = JobPost::where('status', 'open')->latest()->take(3)->get();
        return view('home', compact('featured'));
    }

    public function jobs(Request $r)
    {
        $q = JobPost::where('status', 'open');

        if ($s = $r->input('q')) {
            $q->where(fn ($x) => $x->where('title', 'like', "%$s%")->orWhere('skills', 'like', "%$s%")->orWhere('company', 'like', "%$s%"));
        }
        if ($l = $r->input('location')) {
            $q->where('location', 'like', "%$l%");
        }
        foreach (['work_mode', 'job_type'] as $col) {
            if ($r->filled($col)) {
                $q->where($col, $r->input($col));
            }
        }
        if ($r->filled('experience')) {
            $q->where('experience_level', $r->input('experience'));
        }
        match ($r->input('salary')) {
            'lt6' => $q->where('salary_min', '<=', 6),
            '6-10' => $q->where('salary_max', '>=', 6)->where('salary_min', '<=', 10),
            'gt10' => $q->where('salary_max', '>=', 10),
            default => null,
        };
        $r->input('sort') === 'salary' ? $q->orderByDesc('salary_max') : $q->latest();

        $jobs = $q->paginate(8)->withQueryString();
        $saved = auth()->check() ? auth()->user()->savedJobs()->pluck('job_posts.id')->all() : [];

        if ($r->ajax()) {
            return view('partials.job-list', compact('jobs', 'saved'));
        }
        return view('jobs.index', ['jobs' => $jobs, 'saved' => $saved, 'layout' => $r->route('app') ? 'layouts.app' : 'layouts.public']);
    }

    public function show(JobPost $job)
    {
        $app = auth()->check() ? Application::where('job_post_id', $job->id)->where('candidate_id', auth()->id())->first() : null;
        $saved = auth()->check() ? auth()->user()->savedJobs()->pluck('job_posts.id')->all() : [];
        return view('jobs.show', compact('job', 'app', 'saved'));
    }
}
