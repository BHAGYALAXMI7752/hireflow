@extends('layouts.app')
@section('title', 'Recruiter overview')
@section('content')
<h1 class="text-2xl font-bold">Recruiter overview</h1>
<div class="grid gap-6 sm:grid-cols-2 xl:grid-cols-4">
  @foreach($stats as $label => $n)<div class="card"><div class="text-slate-600">{{ $label }}</div><div class="text-2xl font-bold">{{ $n }}</div></div>@endforeach
</div>
<div class="card flex flex-col gap-4">
  <h2 class="text-base font-semibold">Recent applicant activity</h2>
  @forelse($recent as $a)
    <div class="flex flex-wrap items-center gap-3">
      <b>{{ $a->candidate->name }}</b><span class="text-slate-600">{{ $a->stage === 'applied' ? 'applied to' : 'is in ' . $a->label() . ' for' }} {{ $a->job->title }}</span>
      <span class="pill {{ $a->stageClass() }} ml-auto">{{ $a->label() }}</span>
    </div>
  @empty
    @include('partials.empty', ['title' => 'No applicants yet', 'text' => 'Share your job post to start receiving candidates.'])
  @endforelse
</div>
@endsection
