<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
  <title>@yield('title', 'HireFlow')</title>
  @include('partials.assets')
</head>
<body class="bg-slate-50 text-sm text-slate-900">
<nav class="sticky top-0 z-40 border-b border-slate-200 bg-white/80 backdrop-blur">
  <div class="mx-auto flex h-16 max-w-6xl items-center gap-6 px-6">
    <a href="{{ route('home') }}" class="text-xl font-bold text-indigo-700">HireFlow</a>
    <a href="{{ route('jobs.index') }}" class="font-medium text-slate-700">Find jobs</a>
    <div class="ml-auto flex items-center gap-5">
      @include('partials.theme-toggle')
      @auth
        <a href="{{ auth()->user()->home() }}" class="font-medium">Dashboard</a>
        <form method="POST" action="{{ route('logout') }}">@csrf<button class="font-medium text-slate-600">Sign out</button></form>
      @else
        <a href="{{ route('login') }}" class="font-medium">Sign in</a>
        <a href="{{ route('login', ['tab' => 'register', 'role' => 'ROLE_RECRUITER']) }}" class="btn">Post a job</a>
      @endauth
    </div>
  </div>
</nav>
<main>@yield('content')</main>
@include('partials.toast')
</body>
</html>
