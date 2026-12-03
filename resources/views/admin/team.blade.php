@extends('layouts.app')
@section('title', 'Team & roles')
@section('content')
<div class="flex items-center gap-4"><h1 class="text-2xl font-bold">Team &amp; roles</h1><button type="button" id="open-invite" class="btn ml-auto">Invite member</button></div>
<div class="card overflow-x-auto !p-0">
  <table class="w-full border-collapse">
    <thead><tr class="bg-slate-100 text-left text-xs text-slate-600"><th class="p-3 px-4">Name</th><th class="p-3 px-4">Email</th><th class="p-3 px-4">Role</th><th class="p-3 px-4">Department</th><th class="p-3 px-4">Status</th></tr></thead>
    @foreach($users as $u)
      @php $self = $u->id === auth()->id(); $fid = 'f' . $u->id; @endphp
      <tr class="border-t border-slate-200">
        <td class="p-3 px-4 font-semibold">{{ $u->name }}
          <form id="{{ $fid }}" method="POST" action="{{ route('admin.update', $u) }}">@csrf @method('PATCH')</form></td>
        <td class="p-3 px-4 text-slate-600">{{ $u->email }}</td>
        <td class="p-3 px-4"><select name="role" form="{{ $fid }}" onchange="this.form.submit()" @disabled($self) class="h-9 rounded-lg border border-slate-300 bg-white px-2" aria-label="Role for {{ $u->name }}">
          @foreach(\App\Models\User::ROLES as $k => $l)<option value="{{ $k }}" @selected($u->role === $k)>{{ $l }}</option>@endforeach</select></td>
        <td class="p-3 px-4">{{ $u->department ?? '—' }}</td>
        <td class="p-3 px-4"><select name="status" form="{{ $fid }}" onchange="this.form.submit()" @disabled($self) class="h-9 rounded-lg border border-slate-300 bg-white px-2" aria-label="Status for {{ $u->name }}">
          @foreach(['active' => 'Active', 'invited' => 'Invited', 'suspended' => 'Suspended'] as $k => $l)<option value="{{ $k }}" @selected($u->status === $k)>{{ $l }}</option>@endforeach</select></td>
      </tr>
    @endforeach
  </table>
</div>

<div id="invite" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/50 p-4" role="dialog" aria-modal="true">
  <form method="POST" action="{{ route('admin.invite') }}" class="card flex w-full max-w-md flex-col gap-4">@csrf
    <h2 class="text-lg font-bold">Invite team member</h2>
    <label class="fld">Name<input name="name" required></label>
    <label class="fld">Email<input name="email" type="email" required></label>
    <label class="fld">Role<select name="role">@foreach(\App\Models\User::ROLES as $k => $l)<option value="{{ $k }}" @selected($k === 'ROLE_RECRUITER')>{{ $l }}</option>@endforeach</select></label>
    <label class="fld">Department<input name="department"></label>
    <div class="flex gap-3"><button type="button" id="close-invite" class="btn btn-o flex-1">Cancel</button><button class="btn flex-1">Send invite</button></div>
  </form>
</div>
<script>
const inv = document.getElementById('invite');
document.getElementById('open-invite').onclick = () => inv.classList.replace('hidden', 'flex');
document.getElementById('close-invite').onclick = () => inv.classList.replace('flex', 'hidden');
</script>
@endsection
