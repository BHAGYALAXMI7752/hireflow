@extends('layouts.app')
@section('title', 'Analytics')
@section('content')
<h1 class="text-2xl font-bold">Hiring analytics</h1>
<div class="grid gap-6 sm:grid-cols-2 xl:grid-cols-4">
  @foreach($totals as $l => $n)<div class="card"><div class="text-slate-600">{{ $l }}</div><div class="text-2xl font-bold">{{ $n }}</div></div>@endforeach
</div>
<div class="grid gap-6 lg:grid-cols-2">
  <div class="card flex flex-col gap-3">
    <h2 class="text-base font-semibold">Pipeline funnel</h2>
    @php $max = max(1, $byStage->max() ?? 1); @endphp
    @foreach(\App\Models\Application::STAGES as $k => $l)
      <div><div class="mb-1 flex justify-between"><span>{{ $l }}</span><b>{{ $byStage[$k] ?? 0 }}</b></div>
        <div class="h-2 rounded bg-slate-200"><div class="h-2 rounded bg-blue-600" style="width: {{ (($byStage[$k] ?? 0) / $max) * 100 }}%"></div></div></div>
    @endforeach
  </div>
  <div class="card flex flex-col gap-3">
    <h2 class="text-base font-semibold">Applications per week</h2>
    @php $wm = max(1, $weeks->max('count')); @endphp
    <div class="flex h-40 items-end gap-2">
      @foreach($weeks as $w)<div class="flex flex-1 flex-col items-center gap-1"><b>{{ $w['count'] }}</b><div class="w-full rounded-t bg-blue-600" style="height: {{ max(2, ($w['count'] / $wm) * 100) }}%"></div><span class="text-[11px] text-slate-600">{{ $w['label'] }}</span></div>@endforeach
    </div>
  </div>
</div>
<div class="card flex flex-col gap-3">
  <h2 class="text-base font-semibold">Top jobs by applicants</h2>
  @forelse($top as $j)<div class="flex"><span>{{ $j->title }} · {{ $j->company }}</span><b class="ml-auto">{{ $j->applications_count }}</b></div>@empty<p class="text-slate-600">No jobs yet.</p>@endforelse
</div>
@endsection
