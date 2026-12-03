@extends(auth()->check() && auth()->user()->role === 'ROLE_CANDIDATE' ? 'layouts.app' : 'layouts.public')
@section('title', $job->title)
@section('content')
@php $isCand = auth()->check() && auth()->user()->role === 'ROLE_CANDIDATE'; @endphp
<div class="{{ $isCand ? '' : 'mx-auto max-w-6xl px-6 py-8' }} flex flex-wrap items-start gap-6">
  <div class="card flex min-w-[320px] flex-[2] flex-col gap-4">
    <div class="flex items-center gap-4">
      <div class="flex h-14 w-14 items-center justify-center rounded-xl bg-indigo-50 text-lg font-bold text-indigo-700">{{ $job->initials() }}</div>
      <div><h1 class="text-2xl font-bold">{{ $job->title }}</h1><div class="text-slate-600">{{ $job->company }} · {{ $job->location }}</div></div>
      @if($job->status === 'closed')<span class="pill ml-auto bg-red-100 text-red-800">Closed</span>@endif
    </div>
    <div class="flex flex-wrap gap-2">
      <span class="pill bg-blue-100 text-blue-800">{{ $job->job_type }}</span><span class="pill bg-blue-100 text-blue-800">{{ $job->work_mode }}</span>
      <span class="pill bg-blue-100 text-blue-800">{{ $job->experience_level }}</span>
      @foreach($job->skillList() as $s)<span class="pill bg-slate-100 text-slate-700">{{ $s }}</span>@endforeach
    </div>
    <div class="text-lg font-semibold">{{ $job->salaryLabel() }}</div>
    <h2 class="text-base font-semibold">About the role</h2><p class="whitespace-pre-line text-slate-700">{{ $job->description }}</p>
    @if($job->requirements)<h2 class="text-base font-semibold">Requirements</h2><p class="whitespace-pre-line text-slate-700">{{ $job->requirements }}</p>@endif
  </div>

  <div class="card flex min-w-[300px] flex-1 flex-col gap-4">
    @if($isCand)
      @if($app)
        <h2 class="text-base font-semibold">Your application</h2>
        <span class="pill {{ $app->stageClass() }} self-start">{{ $app->label() }}</span>
        <a href="{{ route('candidate.applications') }}" class="btn btn-o">Track status</a>
      @elseif($job->status === 'open')
        <h2 class="text-base font-semibold">Apply for this role</h2>
        <form method="POST" action="{{ route('candidate.apply', $job) }}" enctype="multipart/form-data" class="flex flex-col gap-4">@csrf
          <label class="fld">Resume (PDF, max 5 MB)<input type="file" name="resume" accept="application/pdf" required class="!h-auto py-3"></label>
          @foreach($job->screening_questions ?? [] as $i => $q)
            <label class="fld">{{ $q }}<textarea name="answers[{{ $i }}]" rows="3"></textarea></label>
          @endforeach
          <button class="btn">Submit application</button>
        </form>
        <button type="button" data-save="{{ $job->id }}" class="btn btn-o">{{ in_array($job->id, $saved) ? 'Saved' : 'Save' }}</button>
      @else
        <p class="text-slate-600">This job is no longer accepting applications.</p>
      @endif
    @elseif(!auth()->check())
      <h2 class="text-base font-semibold">Interested?</h2>
      <p class="text-slate-600">Sign in as a job seeker to apply.</p>
      <a href="{{ route('login') }}" class="btn">Sign in to apply</a>
    @else
      <p class="text-slate-600">Only job seeker accounts can apply.</p>
    @endif
  </div>
</div>
@endsection
