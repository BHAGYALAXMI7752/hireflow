@extends('layouts.app')
@section('title', 'My Applications')
@section('content')
<h1 class="text-2xl font-bold">My Applications</h1>
@php $steps = ['applied', 'screening', 'technical', 'final', 'offer']; @endphp
@forelse($apps as $a)
  @php $idx = array_search($a->stage, $steps); @endphp
  <div class="card flex flex-col gap-4" data-app="{{ $a->id }}" data-stage="{{ $a->stage }}">
    <div class="flex flex-wrap items-center gap-4">
      <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-blue-100 font-bold text-blue-800">{{ $a->job->initials() }}</div>
      <div><a href="{{ route('jobs.show', $a->job) }}" class="text-base font-semibold hover:underline">{{ $a->job->title }}</a>
        <div class="text-slate-600">{{ $a->job->company }} · applied {{ $a->created_at->diffForHumans() }}</div></div>
      <span class="pill {{ $a->stageClass() }} ml-auto">{{ $a->label() }}</span>
    </div>
    @if($a->stage === 'rejected')
      <p class="text-slate-600">Thanks for applying. The team decided to move forward with other candidates.</p>
    @else
      <ol class="grid grid-cols-5 gap-2 text-xs font-semibold text-slate-600">
        @foreach($steps as $i => $s)
          <li><div class="mb-1 h-2 rounded {{ $i <= $idx ? 'bg-blue-600' : 'bg-slate-200' }}"></div>{{ \App\Models\Application::STAGES[$s] }}</li>
        @endforeach
      </ol>
    @endif
  </div>
@empty
  @include('partials.empty', ['title' => 'No applications yet', 'text' => 'Find a role you like and apply in a few clicks.', 'href' => route('candidate.discover'), 'cta' => 'Discover jobs'])
@endforelse
<script>
// Near-real-time status: poll every 15s and refresh when a recruiter moves a card.
setInterval(() => {
  fetch('{{ route('candidate.status') }}', {headers: {'Accept': 'application/json'}}).then(r => r.json()).then(map => {
    const changed = [...document.querySelectorAll('[data-app]')].some(el => map[el.dataset.app] && map[el.dataset.app] !== el.dataset.stage);
    if (changed) { toast('An application status was updated'); setTimeout(() => location.reload(), 1200); }
  }).catch(() => {});
}, 15000);
</script>
@endsection
