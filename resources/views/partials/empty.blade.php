<div class="card flex flex-col items-center gap-3 py-12 text-center">
  <svg width="96" height="96" viewBox="0 0 96 96" role="img" aria-label="Empty folder"><rect x="12" y="28" width="72" height="48" rx="8" fill="#DBEAFE"/><path d="M12 36a8 8 0 0 1 8-8h16l8 8h32a8 8 0 0 1 8 8v4H12z" fill="#2563EB"/></svg>
  <h2 class="text-base font-semibold">{{ $title }}</h2>
  <p class="text-slate-600">{{ $text ?? '' }}</p>
  @isset($href)<a class="btn" href="{{ $href }}">{{ $cta }}</a>@endisset
</div>
