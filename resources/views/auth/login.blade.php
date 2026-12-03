<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Sign in · HireFlow</title>
  @include('partials.assets')
</head>
<body class="bg-slate-50 text-sm text-slate-900">
<div class="fixed right-5 top-5 z-50">@include('partials.theme-toggle')</div>
@php $tab = request('tab', 'login'); $defRole = old('role', request('role', 'ROLE_CANDIDATE')); @endphp
<div class="flex min-h-screen flex-wrap items-start justify-center gap-12 p-8 md:p-16">
  <div class="card flex w-full max-w-[440px] flex-col gap-5">
    <a href="{{ route('home') }}" class="text-2xl font-bold text-blue-600">HireFlow</a>
    <h1 class="text-2xl font-bold">Sign in or create account</h1>
    <div class="flex rounded-lg bg-slate-100 p-1" role="tablist">
      <button type="button" data-tab="login" class="tab flex-1 rounded-md py-2 font-semibold">Sign in</button>
      <button type="button" data-tab="register" class="tab flex-1 rounded-md py-2 font-semibold">Create account</button>
    </div>

    <form id="login" method="POST" action="{{ route('login.post') }}" class="flex flex-col gap-4">@csrf
      @include('auth._roles', ['set' => $roles, 'sel' => $defRole])
      <label class="fld">Email<input name="email" type="email" value="{{ old('email') }}" placeholder="you@company.com" required></label>
      <label class="fld">Password<input name="password" type="password" placeholder="••••••••" required></label>
      <label class="flex items-center gap-2"><input type="checkbox" name="remember" class="h-4 w-4"> Remember me</label>
      <button class="btn">Continue</button>
    </form>

    <form id="register" method="POST" action="{{ route('register.post') }}" class="hidden flex-col gap-4">@csrf
      @include('auth._roles', ['set' => $signupRoles, 'sel' => $defRole])
      <label class="fld">Full name<input name="name" value="{{ old('name') }}" required></label>
      <label class="fld">Email<input name="email" type="email" required></label>
      <label class="fld">Password (min 8 characters)<input name="password" type="password" minlength="8" required></label>
      <button class="btn">Create account</button>
    </form>
  </div>

</div>
@include('partials.toast')
<script>
const forms = {login: document.getElementById('login'), register: document.getElementById('register')};
function tab(t) {
  for (const k in forms) { forms[k].classList.toggle('hidden', k !== t); forms[k].classList.toggle('flex', k === t); }
  document.querySelectorAll('.tab').forEach(b => b.className = 'tab flex-1 rounded-md py-2 font-semibold ' + (b.dataset.tab === t ? 'bg-blue-600 text-white' : 'text-slate-600'));
}
document.querySelectorAll('.tab').forEach(b => b.onclick = () => tab(b.dataset.tab));
tab(@json($tab === 'register' ? 'register' : 'login'));
</script>
</body>
</html>
