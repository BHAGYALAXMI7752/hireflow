@extends('layouts.app')
@section('title', 'Pipeline')
@section('content')
@php $canOffer = auth()->user()->allowed('can_approve_offers'); @endphp
<div class="flex flex-wrap items-center gap-4">
  <div><h1 class="text-2xl font-bold">{{ $job ? $job->title . ' · Pipeline' : 'Pipeline' }}</h1><p class="text-slate-600">Drag cards between stages. Changes save instantly.</p></div>
  @if($jobs->count())
    <form class="ml-auto"><select name="job" onchange="this.form.submit()" aria-label="Job" class="h-11 rounded-lg border border-slate-300 bg-white px-3">
      @foreach($jobs as $j)<option value="{{ $j->id }}" @selected($job && $job->id === $j->id)>{{ $j->title }}</option>@endforeach</select></form>
  @endif
</div>

@if(!$job)
  @include('partials.empty', ['title' => 'No jobs to track', 'text' => 'Post a job to start building your pipeline.'])
@else
<div class="flex items-start gap-4 overflow-x-auto pb-4">
  @foreach(\App\Models\Application::STAGES as $key => $label)
    <div class="w-[264px] flex-none rounded-xl bg-slate-100 p-4">
      <div class="mb-3 flex items-center"><b>{{ $label }}</b><span data-count class="pill ml-auto bg-blue-100 text-blue-800">{{ ($apps[$key] ?? collect())->count() }}</span></div>
      <div class="kcol flex min-h-[80px] flex-col gap-3" data-stage="{{ $key }}">
        @foreach($apps[$key] ?? [] as $a)
          <div class="space-y-2 rounded-lg border border-slate-200 bg-white p-4" data-id="{{ $a->id }}" data-app="{{ json_encode([
            'id' => $a->id, 'name' => $a->candidate->name, 'email' => $a->candidate->email, 'resume' => $a->resume_url,
            'answers' => $a->screening_answers ?? [], 'rating' => $a->rating, 'notes' => $a->notes]) }}">
            <div class="flex cursor-grab items-center gap-2">
              <div class="flex h-8 w-8 flex-none items-center justify-center rounded-full bg-blue-100 text-xs font-bold text-blue-800">{{ $a->candidate->initials() }}</div>
              <b class="truncate">{{ $a->candidate->name }}</b>
              <span class="pill rating ml-auto bg-amber-100 text-amber-800">★ {{ $a->rating ?? '–' }}</span>
            </div>
            <div class="text-slate-600">Applied {{ $a->created_at->diffForHumans() }}</div>
            <button type="button" class="btn btn-o btn-s open-card">Review</button>
          </div>
        @endforeach
      </div>
    </div>
  @endforeach
</div>

<div id="modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/50 p-4" role="dialog" aria-modal="true">
  <div class="card flex max-h-[90vh] w-full max-w-lg flex-col gap-4 overflow-y-auto">
    <div class="flex items-center"><h2 id="m-name" class="text-lg font-bold"></h2><button type="button" id="m-close" class="btn btn-o btn-s ml-auto">Close</button></div>
    <div id="m-email" class="text-slate-600"></div>
    <div id="m-resume"></div>
    <div id="m-answers" class="flex flex-col gap-3"></div>
    <label class="fld">Scorecard rating<select id="m-rating"><option value="">Not rated</option>@for($i = 1; $i <= 5; $i++)<option>{{ $i }}</option>@endfor</select></label>
    <label class="fld">Evaluation notes<textarea id="m-notes" rows="4"></textarea></label>
    <div class="flex gap-3"><button type="button" id="m-save" class="btn flex-1">Save scorecard</button><button type="button" id="m-reject" class="btn btn-d">Reject</button></div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.2/Sortable.min.js"></script>
<script>
const base = '{{ url('/recruiter/applications') }}', labels = @json(\App\Models\Application::STAGES);
let cur = null;
const recount = () => document.querySelectorAll('.kcol').forEach(c => c.parentElement.querySelector('[data-count]').textContent = c.children.length);

document.querySelectorAll('.kcol').forEach(col => new Sortable(col, {
  group: 'ats', animation: 150, handle: '.cursor-grab',
  onEnd: e => {
    if (e.from === e.to) return;
    api(base + '/' + e.item.dataset.id + '/move', 'PATCH', {stage: e.to.dataset.stage})
      .then(() => { toast('Moved to ' + labels[e.to.dataset.stage]); recount(); })
      .catch(err => { e.from.insertBefore(e.item, e.from.children[e.oldIndex] || null); recount(); toast(err.message, 'err'); });
  },
}));

const modal = document.getElementById('modal'), $ = id => document.getElementById(id);
document.querySelectorAll('.open-card').forEach(b => b.onclick = () => {
  cur = b.closest('[data-id]'); const d = JSON.parse(cur.dataset.app);
  $('m-name').textContent = d.name; $('m-email').textContent = d.email;
  $('m-resume').innerHTML = d.resume ? '<a class="font-semibold text-blue-700 underline" target="_blank" rel="noopener" href="' + encodeURI(d.resume) + '">View resume (PDF)</a>' : '<span class="text-slate-600">No resume uploaded</span>';
  $('m-answers').replaceChildren(...d.answers.map(a => { const w = document.createElement('div'); w.innerHTML = '<div class="font-semibold"></div><div class="text-slate-700"></div>'; w.children[0].textContent = a.q; w.children[1].textContent = a.a || '—'; return w; }));
  $('m-rating').value = d.rating || ''; $('m-notes').value = d.notes || '';
  modal.classList.replace('hidden', 'flex');
});
$('m-close').onclick = () => modal.classList.replace('flex', 'hidden');
$('m-save').onclick = () => {
  const rating = $('m-rating').value || null, notes = $('m-notes').value;
  api(base + '/' + cur.dataset.id + '/review', 'PATCH', {rating, notes}).then(() => {
    const d = JSON.parse(cur.dataset.app); d.rating = rating; d.notes = notes; cur.dataset.app = JSON.stringify(d);
    cur.querySelector('.rating').textContent = '★ ' + (rating || '–'); toast('Scorecard saved'); $('m-close').click();
  }).catch(err => toast(err.message, 'err'));
};
$('m-reject').onclick = () => {
  if (!confirm('Reject this candidate?')) return;
  api(base + '/' + cur.dataset.id + '/move', 'PATCH', {stage: 'rejected'}).then(() => {
    document.querySelector('.kcol[data-stage=rejected]').appendChild(cur); recount(); toast('Candidate rejected'); $('m-close').click();
  }).catch(err => toast(err.message, 'err'));
};
</script>
@endif
@endsection
