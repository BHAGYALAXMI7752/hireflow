<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\AuditLog;
use App\Models\JobPost;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CandidateController extends Controller
{
    public function applications()
    {
        $apps = Application::where('candidate_id', auth()->id())->with('job')->latest()->get();
        return view('candidate.applications', compact('apps'));
    }

    /** Polled by the Applications page to reflect stage changes in near real time. */
    public function status()
    {
        return Application::where('candidate_id', auth()->id())->pluck('stage', 'id');
    }

    public function saved()
    {
        $jobs = auth()->user()->savedJobs()->latest('saved_jobs.id')->paginate(8);
        $saved = $jobs->pluck('id')->all();
        return view('candidate.saved', compact('jobs', 'saved'));
    }

    public function apply(Request $r, JobPost $job)
    {
        abort_unless($job->status === 'open', 404);
        $r->validate([
            'resume' => 'required|file|mimes:pdf|max:5120',
            'answers' => 'nullable|array',
            'answers.*' => 'nullable|string|max:2000',
        ]);

        if (Application::where('job_post_id', $job->id)->where('candidate_id', auth()->id())->exists()) {
            return back()->with('error', 'You have already applied to this job.');
        }

        $path = $r->file('resume')->store('resumes', 'public');
        $qa = collect($job->screening_questions ?? [])
            ->map(fn ($q, $i) => ['q' => $q, 'a' => (string) $r->input("answers.$i", '')])->all();

        Application::create([
            'job_post_id' => $job->id,
            'candidate_id' => auth()->id(),
            'resume_url' => Storage::url($path),
            'screening_answers' => $qa,
            'stage' => 'applied',
        ]);
        AuditLog::record('Applied to job', "Job #{$job->id} {$job->title}");

        return redirect()->route('candidate.applications')->with('success', 'Application submitted. Good luck!');
    }

    public function toggleSave(JobPost $job)
    {
        $res = auth()->user()->savedJobs()->toggle($job->id);
        return ['saved' => count($res['attached']) > 0];
    }
}
