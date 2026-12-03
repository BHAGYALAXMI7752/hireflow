<div class="flex gap-1 rounded-lg bg-slate-100 p-1" role="group" aria-label="Role">
  @foreach($set as $v => $l)
    <label class="flex-1">
      <input type="radio" name="role" value="{{ $v }}" class="peer sr-only" @checked($v === $sel || ($loop->first && !isset($set[$sel])))>
      <span class="block cursor-pointer rounded-md py-2 text-center text-sm font-semibold text-slate-600 peer-checked:bg-blue-600 peer-checked:text-white peer-focus-visible:ring-2">{{ $l }}</span>
    </label>
  @endforeach
</div>
