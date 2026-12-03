@extends('layouts.public')
@section('content')
<section class="hero border-b border-slate-200">
  <div class="mx-auto flex max-w-6xl flex-col gap-7 px-6 py-[72px]">
    <h1 class="max-w-[760px] text-5xl font-bold leading-[1.08]">Find the work that fits your <span class="grad-text">next chapter.</span></h1>
    <p class="max-w-[620px] text-lg text-slate-600">Search roles from companies hiring now, save the ones you like and apply in a few clicks.</p>
    <form action="{{ route('jobs.index') }}" class="card flex flex-wrap items-end gap-4 !p-5 shadow-lg shadow-slate-900/5">
      <label class="fld min-w-[200px] flex-1">Job title or skill<input name="q" placeholder="e.g. Frontend developer"></label>
      <label class="fld min-w-[160px] flex-1">Location<input name="location" placeholder="City or remote"></label>
      <label class="fld">Experience<select name="experience"><option value="">Any</option>@foreach(['Fresher','1-3 years','3-5 years','5+ years'] as $e)<option>{{ $e }}</option>@endforeach</select></label>
      <button class="btn h-12 px-8">Search jobs</button>
    </form>
    <div class="flex flex-wrap items-center gap-2.5"><span class="text-slate-600">Popular:</span>
      @foreach(['React', 'WordPress', 'Angular', 'Data', 'Fresher'] as $t)<a href="{{ route('jobs.index', ['q' => $t]) }}" class="pill bg-slate-100 text-slate-700 hover:bg-slate-200">{{ $t }}</a>@endforeach
      <a href="{{ route('jobs.index', ['work_mode' => 'Remote']) }}" class="pill bg-slate-100 text-slate-700 hover:bg-slate-200">Remote</a>
    </div>
  </div>
</section>
<section class="mx-auto max-w-6xl px-6 pt-14">
  <h2 class="mb-5 text-[28px] font-bold">Browse by category</h2>
  <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
    @foreach([['Engineering', 'Frontend, backend, mobile, QA', 'Developer'], ['Design', 'UI/UX, graphic, product', 'Design'], ['Marketing', 'SEO, content, growth', 'Marketing'], ['Data & AI', 'Analytics, ML, BI', 'Data'], ['Sales & Support', 'Account, success, helpdesk', 'Sales'], ['Finance & HR', 'Accounting, recruiting, ops', 'HR']] as [$t, $d, $q])
      <a href="{{ route('jobs.index', ['q' => $q]) }}" class="card transition duration-200 hover:-translate-y-0.5 hover:border-blue-500 hover:shadow-lg"><div class="text-[17px] font-semibold">{{ $t }}</div><div class="text-slate-600">{{ $d }}</div></a>
    @endforeach
  </div>
</section>
<section class="mx-auto max-w-6xl px-6 pb-16 pt-14">
  <div class="mb-5 flex items-center justify-between"><h2 class="text-[28px] font-bold">Featured jobs</h2><a href="{{ route('jobs.index') }}" class="font-semibold text-indigo-700">View all jobs</a></div>
  <div class="grid gap-4 md:grid-cols-3">
    @forelse($featured as $job) @include('partials.job-card') @empty
      <div class="md:col-span-3">@include('partials.empty', ['title' => 'No jobs posted yet', 'text' => 'Recruiters can post roles from their dashboard.'])</div>
    @endforelse
  </div>
</section>
<section class="bg-gradient-to-r from-indigo-700 to-blue-700">
  <div class="mx-auto flex max-w-6xl flex-wrap items-center justify-between gap-6 px-6 py-12">
    <div><h2 class="text-3xl font-bold text-white">Hiring? Reach candidates today.</h2><p class="mt-2 text-indigo-100">Post a role and manage applicants in one place.</p></div>
    <a href="{{ route('login', ['tab' => 'register', 'role' => 'ROLE_RECRUITER']) }}" class="btn border-white bg-white bg-none !text-indigo-800">Post a job</a>
  </div>
</section>
@endsection
