@php
  $u = auth()->user();
  $nav = match ($u->role) {
    'ROLE_CANDIDATE' => [['Discover jobs', 'candidate.discover', 'search'], ['My Applications', 'candidate.applications', 'file-text'], ['Saved jobs', 'candidate.saved', 'bookmark']],
    'ROLE_RECRUITER' => [['Overview', 'recruiter.dashboard', 'layout-dashboard'], ['Jobs', 'recruiter.jobs', 'briefcase'], ['Pipeline', 'recruiter.ats', 'kanban']],
    'ROLE_ADMIN' => [['Team & Roles', 'admin.team', 'users'], ['Permissions', 'admin.permissions', 'shield-check'], ['Analytics', 'admin.analytics', 'bar-chart-3'], ['Audit logs', 'admin.audit', 'scroll-text']],
  };
@endphp
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
  <title>@yield('title', 'HireFlow')</title>
  @include('partials.assets')
</head>
<body class="bg-slate-50 text-sm text-slate-900">
<div class="flex min-h-screen">
  <aside class="flex w-[248px] flex-none flex-col gap-2 bg-gradient-to-b from-slate-900 to-slate-950 p-4">
    <div class="mb-6 flex items-center gap-3 rounded-xl bg-slate-800 p-2 text-white">
      <div class="flex h-8 w-8 items-center justify-center rounded-full bg-blue-600 text-[13px] font-semibold">HF</div>
      <div>HireFlow<small class="block font-semibold text-blue-300">{{ $u->roleLabel() }}</small></div>
    </div>
    @foreach($nav as [$label, $route, $icon])
      <a href="{{ route($route) }}" class="flex h-11 items-center gap-3 rounded-lg px-4 font-medium transition {{ request()->routeIs($route . '*') ? 'bg-gradient-to-r from-blue-600 to-indigo-600 text-white shadow-lg shadow-blue-600/30' : 'text-slate-300 hover:bg-slate-800' }}">
        <i data-lucide="{{ $icon }}" class="h-4 w-4"></i>{{ $label }}
      </a>
    @endforeach
    <form method="POST" action="{{ route('logout') }}" class="mt-auto">@csrf
      <button class="flex h-11 w-full items-center gap-3 rounded-lg px-4 font-medium text-slate-300 hover:bg-slate-800"><i data-lucide="log-out" class="h-4 w-4"></i>Sign out</button>
    </form>
  </aside>
  <div class="min-w-0 flex-1">
    <header class="sticky top-0 z-30 flex h-16 items-center gap-4 border-b border-slate-200 bg-white/80 px-8 backdrop-blur">
      @if($u->role === 'ROLE_CANDIDATE')
        <form action="{{ route('candidate.discover') }}" class="max-w-xl flex-1">
          <input name="q" type="search" aria-label="Search jobs" placeholder="Search jobs by title or skill" class="h-10 w-full rounded-lg border border-slate-300 px-4 text-sm">
        </form>
      @endif
      <div class="ml-auto flex items-center gap-3">
        @include('partials.theme-toggle')
        <span class="text-slate-600">{{ $u->name }}</span>
        <div class="flex h-8 w-8 items-center justify-center rounded-full bg-blue-600 text-[13px] font-semibold text-white" aria-label="Profile">{{ $u->initials() }}</div>
      </div>
    </header>
    <main class="flex flex-col gap-6 p-8">@yield('content')</main>
  </div>
</div>
@include('partials.toast')
</body>
</html>
