@php $isCand = auth()->check() && auth()->user()->role === 'ROLE_CANDIDATE'; @endphp
<div class="card flex flex-col gap-3 transition duration-200 hover:-translate-y-0.5 hover:border-blue-300 hover:shadow-lg">
  <div class="flex items-center gap-3.5">
    <div class="flex h-12 w-12 flex-none items-center justify-center rounded-xl bg-indigo-50 font-bold text-indigo-700">{{ $job->initials() }}</div>
    <div class="min-w-0 flex-1">
      <a href="{{ route('jobs.show', $job) }}" class="text-[17px] font-semibold hover:underline">{{ $job->title }}</a>
      <div class="text-slate-600">{{ $job->company }} · {{ $job->location }}</div>
    </div>
    @if($isCand)
      <button type="button" data-save="{{ $job->id }}" class="btn btn-o btn-s">{{ in_array($job->id, $saved ?? []) ? 'Saved' : 'Save' }}</button>
    @endif
  </div>
  <div class="flex flex-wrap gap-2">
    <span class="pill bg-blue-100 text-blue-800">{{ $job->job_type }}</span>
    <span class="pill bg-blue-100 text-blue-800">{{ $job->work_mode }}</span>
    @foreach(array_slice($job->skillList(), 0, 2) as $s)<span class="pill bg-slate-100 text-slate-700">{{ $s }}</span>@endforeach
  </div>
  <div class="flex items-center justify-between">
    <span class="font-semibold">{{ $job->salaryLabel() }}</span>
    <a class="btn btn-o" href="{{ route('jobs.show', $job) }}">View &amp; Apply</a>
  </div>
</div>
