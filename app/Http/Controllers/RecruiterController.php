<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\AuditLog;
use App\Models\JobPost;
use Illuminate\Http\Request;

class RecruiterController extends Controller
{
    public function dashboard()
    {
        $id = auth()->id();
        $apps = Application::whereIn('job_post_id', JobPost::where('recruiter_id', $id)->select('id'));
        $stats = [
            'Active jobs' => JobPost::where('recruiter_id', $id)->where('status', 'open')->count(),
            'Total applicants' => (clone $apps)->count(),
            'In interviews' => (clone $apps)->whereIn('stage', ['technical', 'final'])->count(),
            'Offers sent' => (clone $apps)->where('stage', 'offer')->count(),
        ];
        $recent = (clone $apps)->with(['candidate', 'job'])->latest('updated_at')->take(6)->get();
        return view('recruiter.dashboard', compact('stats', 'recent'));
    }

    public function jobs()
    {
        $jobs = JobPost::where('recruiter_id', auth()->id())->withCount('applications')->latest()->get();
        return view('recruiter.jobs', compact('jobs'));
    }

    public function create() { return view('recruiter.job-form', ['job' => new JobPost()]); }

    public function store(Request $r)
    {
        $job = JobPost::create($this->data($r) + ['recruiter_id' => auth()->id(), 'status' => 'open']);
        AuditLog::record('Created job', "Job #{$job->id} {$job->title}");
        return redirect()->route('recruiter.jobs')->with('success', 'Job posted.');
    }

    public function edit(JobPost $job)
    {
        $this->own($job);
        return view('recruiter.job-form', compact('job'));
    }

    public function update(Request $r, JobPost $job)
    {
        $this->own($job);
        $job->update($this->data($r));
        AuditLog::record('Updated job', "Job #{$job->id} {$job->title}");
        return redirect()->route('recruiter.jobs')->with('success', 'Job updated.');
    }

    public function toggle(JobPost $job)
    {
        $this->own($job);
        $job->update(['status' => $job->status === 'open' ? 'closed' : 'open']);
        AuditLog::record($job->status === 'open' ? 'Reopened job' : 'Closed job', "Job #{$job->id} {$job->title}");
        return back()->with('success', 'Job ' . ($job->status === 'open' ? 'reopened' : 'closed') . '.');
    }

    public function ats(Request $r)
    {
        $jobs = JobPost::where('recruiter_id', auth()->id())->latest()->get();
        $job = $r->filled('job') ? $jobs->firstWhere('id', (int) $r->input('job')) : $jobs->first();
        $apps = $job ? $job->applications()->with('candidate')->get()->groupBy('stage') : collect();
        return view('recruiter.ats', compact('jobs', 'job', 'apps'));
    }

    public function move(Request $r, Application $application)
    {
        $this->ownApp($application);
        $stage = $r->validate(['stage' => 'required|in:' . implode(',', array_keys(Application::STAGES))])['stage'];
        if ($stage === 'offer' && !auth()->user()->allowed('can_approve_offers')) {
            return response()->json(['message' => 'Your role cannot send offers.'], 403);
        }
        $from = $application->stage;
        $application->update(['stage' => $stage]);
        AuditLog::record("Moved candidate {$from} → {$stage}", "Application #{$application->id}");
        return ['ok' => true];
    }

    public function review(Request $r, Application $application)
    {
        $this->ownApp($application);
        $d = $r->validate(['rating' => 'nullable|integer|between:1,5', 'notes' => 'nullable|string|max:5000']);
        $application->update($d);
        AuditLog::record('Saved scorecard', "Application #{$application->id}");
        return ['ok' => true];
    }

    private function own(JobPost $job): void { abort_unless($job->recruiter_id === auth()->id(), 403); }
    private function ownApp(Application $a): void { abort_unless($a->job->recruiter_id === auth()->id(), 403); }

    private function data(Request $r): array
    {
        $d = $r->validate([
            'title' => 'required|max:120', 'company' => 'required|max:120', 'department' => 'nullable|max:80',
            'location' => 'required|max:120', 'work_mode' => 'required|in:Remote,Hybrid,Onsite',
            'job_type' => 'required|in:Full-time,Part-time,Contract',
            'experience_level' => 'required|in:Fresher,1-3 years,3-5 years,5+ years',
            'skills' => 'nullable|max:255', 'salary_min' => 'required|integer|min:0', 'salary_max' => 'required|integer|gte:salary_min',
            'description' => 'required', 'requirements' => 'nullable', 'questions' => 'nullable|string',
        ]);
        $d['screening_questions'] = array_values(array_filter(array_map('trim', preg_split('/\r?\n/', (string) ($d['questions'] ?? '')))));
        unset($d['questions']);
        return $d;
    }
}
