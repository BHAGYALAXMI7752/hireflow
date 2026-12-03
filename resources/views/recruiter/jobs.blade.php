@extends('layouts.app')
@section('title', 'Jobs')
@section('content')
<div class="flex items-center gap-4">
  <h1 class="text-2xl font-bold">Jobs</h1>
  @if(auth()->user()->allowed('can_post_jobs'))<a href="{{ route('recruiter.jobs.create') }}" class="btn ml-auto">Post a job</a>@endif
</div>
@if($jobs->isEmpty())
  @include('partials.empty', ['title' => 'No jobs posted yet', 'text' => 'Create your first job to start collecting applicants.'])
@else
<div class="card overflow-x-auto !p-0">
  <table class="w-full border-collapse">
    <thead><tr class="bg-slate-100 text-left text-xs text-slate-600"><th class="p-3 px-4">Job</th><th class="p-3 px-4">Mode</th><th class="p-3 px-4">Applicants</th><th class="p-3 px-4">Status</th><th class="p-3 px-4"></th></tr></thead>
    @foreach($jobs as $j)
      <tr class="border-t border-slate-200">
        <td class="p-3 px-4"><b>{{ $j->title }}</b><div class="text-slate-600">{{ $j->company }} · {{ $j->location }}</div></td>
        <td class="p-3 px-4">{{ $j->work_mode }}</td>
        <td class="p-3 px-4"><a class="font-semibold text-blue-700" href="{{ route('recruiter.ats', ['job' => $j->id]) }}">{{ $j->applications_count }}</a></td>
        <td class="p-3 px-4"><span class="pill {{ $j->status === 'open' ? 'bg-green-100 text-green-800' : 'bg-slate-200 text-slate-700' }}">{{ ucfirst($j->status) }}</span></td>
        <td class="flex justify-end gap-2 p-3 px-4">
          @if(auth()->user()->allowed('can_post_jobs'))
            <a href="{{ route('recruiter.jobs.edit', $j) }}" class="btn btn-o btn-s">Edit</a>
            <form method="POST" action="{{ route('recruiter.jobs.toggle', $j) }}">@csrf @method('PATCH')<button class="btn btn-o btn-s">{{ $j->status === 'open' ? 'Close' : 'Reopen' }}</button></form>
          @endif
        </td>
      </tr>
    @endforeach
  </table>
</div>
@endif
@endsection
