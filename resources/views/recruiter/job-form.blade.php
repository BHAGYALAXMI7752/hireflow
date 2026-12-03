@extends('layouts.app')
@section('title', $job->exists ? 'Edit job' : 'Post a job')
@section('content')
<h1 class="text-2xl font-bold">{{ $job->exists ? 'Edit job' : 'Post a job' }}</h1>
@php $v = fn ($k, $d = '') => old($k, $job->$k ?? $d); @endphp
<form method="POST" action="{{ $job->exists ? route('recruiter.jobs.update', $job) : route('recruiter.jobs.store') }}" class="card grid max-w-4xl gap-4 md:grid-cols-2">
  @csrf @if($job->exists) @method('PUT') @endif
  <label class="fld">Title<input name="title" value="{{ $v('title') }}" required></label>
  <label class="fld">Company<input name="company" value="{{ $v('company') }}" required></label>
  <label class="fld">Department<input name="department" value="{{ $v('department') }}"></label>
  <label class="fld">Location<input name="location" value="{{ $v('location') }}" required></label>
  <label class="fld">Work mode<select name="work_mode">@foreach(['Remote','Hybrid','Onsite'] as $o)<option @selected($v('work_mode') === $o)>{{ $o }}</option>@endforeach</select></label>
  <label class="fld">Job type<select name="job_type">@foreach(['Full-time','Part-time','Contract'] as $o)<option @selected($v('job_type') === $o)>{{ $o }}</option>@endforeach</select></label>
  <label class="fld">Experience<select name="experience_level">@foreach(['Fresher','1-3 years','3-5 years','5+ years'] as $o)<option @selected($v('experience_level') === $o)>{{ $o }}</option>@endforeach</select></label>
  <label class="fld">Skills (comma separated)<input name="skills" value="{{ $v('skills') }}"></label>
  <label class="fld">Salary min (LPA)<input type="number" min="0" name="salary_min" value="{{ $v('salary_min') }}" required></label>
  <label class="fld">Salary max (LPA)<input type="number" min="0" name="salary_max" value="{{ $v('salary_max') }}" required></label>
  <label class="fld md:col-span-2">Description<textarea name="description" rows="5" required>{{ $v('description') }}</textarea></label>
  <label class="fld md:col-span-2">Requirements<textarea name="requirements" rows="4">{{ $v('requirements') }}</textarea></label>
  <label class="fld md:col-span-2">Screening questions (one per line)<textarea name="questions" rows="3">{{ old('questions', implode("\n", $job->screening_questions ?? [])) }}</textarea></label>
  <div class="flex gap-3 md:col-span-2"><button class="btn">{{ $job->exists ? 'Save changes' : 'Publish job' }}</button><a href="{{ route('recruiter.jobs') }}" class="btn btn-o">Cancel</a></div>
</form>
@endsection
