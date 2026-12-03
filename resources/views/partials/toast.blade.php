<div id="toasts" class="fixed right-6 top-6 z-[60] flex flex-col gap-2"></div>
<script>
function toast(m, t = 'ok') {
  const d = document.createElement('div');
  d.setAttribute('role', 'status');
  d.className = 'max-w-sm rounded-lg px-4 py-3 text-sm font-semibold text-white shadow-lg ' + (t === 'err' ? 'bg-red-700' : 'bg-slate-900');
  d.textContent = m;
  document.getElementById('toasts').appendChild(d);
  setTimeout(() => d.remove(), 5000);
}
function api(url, method, body) {
  return fetch(url, {
    method, body: body ? JSON.stringify(body) : undefined,
    headers: {'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content, 'Accept': 'application/json', 'Content-Type': 'application/json'},
  }).then(async r => { const j = await r.json().catch(() => ({})); if (!r.ok) throw new Error(j.message || 'Request failed'); return j; });
}
document.addEventListener('click', e => {
  const b = e.target.closest('[data-save]');
  if (!b) return;
  api('{{ url('/candidate/jobs') }}/' + b.dataset.save + '/save', 'POST').then(r => {
    b.textContent = r.saved ? 'Saved' : 'Save';
    toast(r.saved ? 'Job saved' : 'Removed from saved jobs');
  }).catch(err => toast(err.message, 'err'));
});
@if(session('success')) toast(@json(session('success'))); @endif
@if(session('error')) toast(@json(session('error')), 'err'); @endif
@if($errors->any()) toast(@json($errors->first()), 'err'); @endif
window.addEventListener('DOMContentLoaded', () => window.lucide && lucide.createIcons());
</script>
