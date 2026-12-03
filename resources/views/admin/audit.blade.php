@extends('layouts.app')
@section('title', 'Audit logs')
@section('content')
<h1 class="text-2xl font-bold">Audit logs</h1>
@if($logs->isEmpty())
  @include('partials.empty', ['title' => 'No activity yet', 'text' => 'Actions across the platform will be recorded here.'])
@else
<div class="card overflow-x-auto !p-0">
  <table class="w-full border-collapse">
    <thead><tr class="bg-slate-100 text-left text-xs text-slate-600"><th class="p-3 px-4">When</th><th class="p-3 px-4">Actor</th><th class="p-3 px-4">Action</th><th class="p-3 px-4">Target</th></tr></thead>
    @foreach($logs as $l)
      <tr class="border-t border-slate-200"><td class="whitespace-nowrap p-3 px-4 text-slate-600">{{ $l->created_at->format('d M Y, H:i') }}</td><td class="p-3 px-4">{{ $l->actor->name ?? 'System' }}</td><td class="p-3 px-4">{{ $l->action }}</td><td class="p-3 px-4 text-slate-600">{{ $l->target_entity }}</td></tr>
    @endforeach
  </table>
</div>
{{ $logs->links() }}
@endif
@endsection
