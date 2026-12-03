@extends('layouts.app')
@section('title', 'Saved jobs')
@section('content')
<h1 class="text-2xl font-bold">Saved jobs</h1>
<div class="flex flex-col gap-4">
  @if($jobs->count())
    @include('partials.job-list')
  @else
    @include('partials.empty', ['title' => 'Nothing saved yet', 'text' => 'Tap Save on any job to keep it here.', 'href' => route('candidate.discover'), 'cta' => 'Discover jobs'])
  @endif
</div>
@endsection
