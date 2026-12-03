@extends('layouts.app')
@section('title', 'Permissions')
@section('content')
<h1 class="text-2xl font-bold">Permissions matrix</h1>
<p class="-mt-3 text-slate-600">Changes apply immediately. Super Admin always keeps every permission.</p>
<div class="card overflow-x-auto !p-0">
  <table class="w-full border-collapse">
    <thead><tr class="bg-slate-100 text-left text-xs text-slate-600"><th class="p-3 px-4">Permission</th><th class="p-3 px-4">Super Admin</th><th class="p-3 px-4">Recruiter</th><th class="p-3 px-4">Job Seeker</th></tr></thead>
    @foreach($perms as $key => $label)
      <tr class="border-t border-slate-200">
        <td class="p-3 px-4">{{ $label }}</td>
        <td class="p-3 px-4"><input type="checkbox" checked disabled aria-label="{{ $label }} for Super Admin" class="h-6 w-6 accent-blue-600"></td>
        @foreach(['ROLE_RECRUITER', 'ROLE_CANDIDATE'] as $role)
          <td class="p-3 px-4"><input type="checkbox" class="perm h-6 w-6 accent-blue-600" data-role="{{ $role }}" data-perm="{{ $key }}" aria-label="{{ $label }} for {{ \App\Models\User::ROLES[$role] }}" @checked($rows[$role]->$key ?? false)></td>
        @endforeach
      </tr>
    @endforeach
  </table>
</div>
<script>
document.querySelectorAll('.perm').forEach(c => c.onchange = () => {
  api('{{ route('admin.permissions.toggle') }}', 'POST', {role: c.dataset.role, permission: c.dataset.perm, value: c.checked})
    .then(() => toast('Permission updated'))
    .catch(err => { c.checked = !c.checked; toast(err.message, 'err'); });
});
</script>
@endsection
