@extends($layout)
@section('title', 'Find jobs')
@section('content')
<div class="{{ $layout === 'layouts.public' ? 'mx-auto max-w-6xl px-6 py-8' : '' }}">
  <h1 class="mb-6 text-2xl font-bold">{{ $layout === 'layouts.app' ? 'Discover jobs' : 'Find jobs' }}</h1>
  <div class="flex flex-wrap items-start gap-7">
    <form id="filters" class="card flex w-full flex-col gap-4 lg:w-72" onsubmit="return false">
      <div class="text-[17px] font-bold">Filters</div>
      <label class="fld">Job title or skill<input name="q" value="{{ request('q') }}" placeholder="React, WordPress…"></label>
      <label class="fld">Location<input name="location" value="{{ request('location') }}" placeholder="Bengaluru"></label>
      <label class="fld">Work mode<select name="work_mode"><option value="">Any</option>@foreach(['Remote','Hybrid','Onsite'] as $m)<option @selected(request('work_mode') === $m)>{{ $m }}</option>@endforeach</select></label>
      <label class="fld">Job type<select name="job_type"><option value="">All</option>@foreach(['Full-time','Part-time','Contract'] as $m)<option @selected(request('job_type') === $m)>{{ $m }}</option>@endforeach</select></label>
      <label class="fld">Experience<select name="experience"><option value="">Any</option>@foreach(['Fresher','1-3 years','3-5 years','5+ years'] as $m)<option @selected(request('experience') === $m)>{{ $m }}</option>@endforeach</select></label>
      <label class="fld">Salary (LPA)<select name="salary"><option value="">Any</option>@foreach(['lt6' => 'Up to 6', '6-10' => '6–10', 'gt10' => '10+'] as $v => $l)<option value="{{ $v }}" @selected(request('salary') === $v)>{{ $l }}</option>@endforeach</select></label>
      <label class="fld">Sort<select name="sort"><option value="">Most recent</option><option value="salary" @selected(request('sort') === 'salary')>Salary</option></select></label>
      <button type="button" id="clear" class="btn btn-o">Clear filters</button>
    </form>
    <div class="min-w-[320px] flex-1"><div id="results" class="flex flex-col gap-4">@include('partials.job-list')</div></div>
  </div>
</div>
<script>
const f = document.getElementById('filters'), box = document.getElementById('results');
const skeleton = '<div class="card h-32 animate-pulse bg-slate-100"></div>'.repeat(4);
let timer;
function load() {
  const qs = new URLSearchParams(new FormData(f)).toString();
  box.innerHTML = skeleton;
  fetch(location.pathname + '?' + qs, {headers: {'X-Requested-With': 'XMLHttpRequest'}})
    .then(r => r.text()).then(h => { box.innerHTML = h; history.replaceState(null, '', '?' + qs); })
    .catch(() => toast('Could not load jobs', 'err'));
}
f.addEventListener('input', () => { clearTimeout(timer); timer = setTimeout(load, 300); });
document.getElementById('clear').onclick = () => { [...f.elements].forEach(e => { if (e.name) e.value = ''; }); load(); };
</script>
@endsection
