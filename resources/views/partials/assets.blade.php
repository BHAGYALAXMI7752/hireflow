<meta name="csrf-token" content="{{ csrf_token() }}">
<script>
// Apply saved/system theme before paint to avoid a flash.
(function () {
  var t = null;
  try { t = localStorage.getItem('theme'); } catch (e) {}
  if (!t) t = window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
  document.documentElement.classList.toggle('dark', t === 'dark');
})();
function toggleTheme() {
  var d = document.documentElement.classList.toggle('dark');
  try { localStorage.setItem('theme', d ? 'dark' : 'light'); } catch (e) {}
}
</script>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
{{-- Tailwind Play CDN keeps Laragon setup zero-build. For production, swap for Vite + Tailwind. --}}
<script src="https://cdn.tailwindcss.com/3.4.17"></script>
<script src="https://unpkg.com/lucide@0.469.0/dist/umd/lucide.min.js"></script>
<style type="text/tailwindcss">
@@layer components {
  .btn{@@apply inline-flex min-h-[44px] cursor-pointer items-center justify-center rounded-lg border border-transparent bg-gradient-to-r from-blue-600 to-indigo-600 px-6 text-sm font-semibold text-white shadow-sm shadow-blue-600/30 transition duration-150 hover:shadow-md hover:brightness-110 active:scale-[.98] disabled:opacity-50}
  .btn-o{@@apply border-slate-300 bg-white bg-none text-blue-700 shadow-none hover:bg-blue-50 hover:brightness-100}
  .btn-s{@@apply min-h-[32px] px-4}
  .btn-d{@@apply bg-none bg-red-700 shadow-none hover:bg-red-800}
  .card{@@apply rounded-2xl border border-slate-200 bg-white p-6 shadow-sm}
  .pill{@@apply inline-block rounded-full px-3 py-1 text-xs font-semibold}
  .fld{@@apply flex flex-col gap-2 text-[13px] font-semibold text-slate-700}
  .fld input,.fld select,.fld textarea{@@apply rounded-lg border border-slate-300 bg-white px-4 text-sm font-normal text-slate-900 transition focus:border-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-600/40}
  .fld input,.fld select{@@apply h-12}
  .fld textarea{@@apply py-3}
}
</style>
<style>
body{font-family:Inter,Arial,sans-serif;background:linear-gradient(180deg,#f8fafc 0%,#eef2ff 100%) fixed;-webkit-font-smoothing:antialiased}
main{animation:hf-fade .35s ease both}
@keyframes hf-fade{from{opacity:0;transform:translateY(6px)}to{opacity:1;transform:none}}
:focus-visible{outline:2px solid #2563eb;outline-offset:2px}
.hero{background:radial-gradient(60% 90% at 85% 0%,rgba(99,102,241,.22),transparent 70%),radial-gradient(50% 70% at 0% 100%,rgba(37,99,235,.16),transparent 70%),#fff}
.grad-text{background:linear-gradient(90deg,#2563eb,#7c3aed);-webkit-background-clip:text;background-clip:text;color:transparent}
.i-sun{display:none}.dark .i-sun{display:block}.dark .i-moon{display:none}
::-webkit-scrollbar{height:10px;width:10px}::-webkit-scrollbar-thumb{background:#cbd5e1;border-radius:8px}

/* ---------- Dark theme: remaps the utility colours used across the views ---------- */
html.dark{color-scheme:dark}
html.dark body{background:linear-gradient(180deg,#0b1220 0%,#0f1830 100%) fixed;color:#e8edf7}
html.dark .hero{background:radial-gradient(60% 90% at 85% 0%,rgba(99,102,241,.30),transparent 70%),radial-gradient(50% 70% at 0% 100%,rgba(37,99,235,.22),transparent 70%),#0b1220}
html.dark ::-webkit-scrollbar-thumb{background:#34425f}
html.dark .bg-white,html.dark .card{background-color:#111a2e}
html.dark .bg-white\/80{background-color:rgba(11,18,32,.8)}
html.dark .bg-slate-50{background-color:transparent}
html.dark .bg-slate-100{background-color:#18233b}
html.dark .bg-slate-200{background-color:#26324d}
html.dark .hover\:bg-slate-100:hover,html.dark .hover\:bg-slate-200:hover{background-color:#26324d}
html.dark .border-slate-200{border-color:#24304a}
html.dark .border-slate-300{border-color:#34425f}
html.dark .text-slate-900{color:#e8edf7}
html.dark .text-slate-700{color:#cbd5e1}
html.dark .text-slate-600{color:#94a3b8}
html.dark .text-blue-700{color:#60a5fa}
html.dark .text-indigo-700{color:#a5b4fc}
html.dark .btn-o{background-color:#18233b;color:#93c5fd;border-color:#34425f}
html.dark .btn-o:hover,html.dark .hover\:bg-blue-50:hover{background-color:#1f2d4d}
html.dark .fld input,html.dark .fld select,html.dark .fld textarea,html.dark input,html.dark select,html.dark textarea{background-color:#0b1220;border-color:#34425f;color:#e8edf7}
html.dark .fld{color:#cbd5e1}
html.dark .bg-blue-100{background-color:rgba(59,130,246,.2)}.dark .text-blue-800{color:#93c5fd}
html.dark .bg-green-100{background-color:rgba(34,197,94,.18)}.dark .text-green-800{color:#86efac}
html.dark .bg-amber-100{background-color:rgba(245,158,11,.18)}.dark .text-amber-800{color:#fcd34d}
html.dark .bg-red-100{background-color:rgba(239,68,68,.2)}.dark .text-red-800{color:#fca5a5}
html.dark .bg-indigo-50{background-color:rgba(99,102,241,.18)}
html.dark .shadow-sm{box-shadow:0 1px 2px rgba(0,0,0,.4)}
html.dark code{background:#18233b}
</style>
