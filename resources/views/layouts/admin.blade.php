<!doctype html>
<html lang="en"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><meta name="robots" content="noindex,nofollow"><meta name="csrf-token" content="{{ csrf_token() }}">
<title>@yield('title','Admin') | Bikrify Admin</title>
<link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
@vite(['resources/css/app.css'])
</head>
@php
 // label, link, active path pattern, icon path
 $menu = [
  '' => [['Dashboard','/admin/dashboard','admin/dashboard','M4 20V10M10 20V4M16 20v-8M3 20h18']],
  'Sales' => [
   ['Customer hunting','/admin/prospects','admin/prospects*','M11 4a7 7 0 1 0 0 14 7 7 0 0 0 0-14Zm9 16-4-4'],
   ['Customers & billing','/admin/customers','admin/customers*','M3 7h18v11H3zM3 11h18M7 15h3'],
   ['Website leads','/admin/leads','admin/leads*','M4 5h16v11H9l-5 4zM8 10h8'],
  ],
  'Website content' => [
   ['Blog posts','/admin/blog/posts','admin/blog/posts*','M6 3h9l4 4v14H6zM9 11h7M9 15h7'],
   ['Services','/admin/services','admin/services*','M12 3 3 8l9 5 9-5zM3 13l9 5 9-5'],
   ['Homepage cards','/admin/homepage/what-we-build','admin/homepage/what-we-build*','M4 4h7v7H4zM13 4h7v7h-7zM4 13h7v7H4zM13 13h7v7h-7z'],
  ],
  'Access' => [
   ['Users & admins','/admin/users','admin/users*','M9 5a3.5 3.5 0 1 0 0 7 3.5 3.5 0 0 0 0-7ZM3 20a6 6 0 0 1 12 0M16 6a3 3 0 0 1 0 6M18 15a5 5 0 0 1 3 5'],
  ],
 ];
 $current = collect($menu)->flatten(1)->first(fn ($item) => request()->is($item[2]));
@endphp
<body class="admin min-h-screen bg-slate-50 font-sans text-slate-700 antialiased">
<a href="#admin-content" class="sr-only z-50 rounded bg-white px-4 py-2 text-brand focus:not-sr-only focus:fixed focus:left-3 focus:top-3">Skip to content</a>
<div id="admin-backdrop" class="fixed inset-0 z-30 hidden bg-ink/50 lg:hidden"></div>

<aside id="admin-sidebar" aria-label="Admin menu" class="invisible fixed inset-y-0 left-0 z-40 flex w-64 -translate-x-full flex-col bg-ink text-slate-200 transition-[translate,visibility] duration-200 motion-reduce:transition-none lg:visible lg:translate-x-0">
 <div class="flex h-16 shrink-0 items-center justify-between border-b border-white/10 px-5">
  <a href="/admin/dashboard" aria-label="Admin home"><x-logo :dark="true"/></a>
  <button type="button" id="admin-close" class="rounded-lg p-2 text-xl leading-none hover:bg-white/10 lg:hidden" aria-label="Close menu">&times;</button>
 </div>
 <nav class="flex-1 overflow-y-auto px-3 py-4 text-sm" aria-label="Admin">
  @foreach($menu as $group => $items)
   @if($group)<p class="mt-5 px-3 pb-2 text-xs text-slate-400">{{ $group }}</p>@endif
   @foreach($items as [$label, $url, $pattern, $icon])
    <a href="{{ $url }}" @if(request()->is($pattern)) aria-current="page" @endif class="mb-1 flex items-center gap-3 rounded-lg border-l-[3px] px-3 py-2.5 {{ request()->is($pattern) ? 'border-spark bg-white/10 font-medium text-white' : 'border-transparent hover:bg-white/5 hover:text-white' }}">
     <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="{{ $icon }}"/></svg>{{ $label }}</a>
   @endforeach
  @endforeach
 </nav>
 <div class="shrink-0 border-t border-white/10 p-4 text-sm">
  <p class="truncate font-medium text-white">{{ auth()->user()?->name }}</p>
  <p class="truncate text-xs text-slate-400">{{ auth()->user()?->email }}</p>
  <form method="post" action="{{ route('admin.logout') }}" class="mt-3">@csrf<button class="w-full rounded-lg border border-white/20 px-4 py-2 text-white hover:bg-white/10">Sign out</button></form>
 </div>
</aside>

<div id="admin-shell" class="lg:pl-64">
 <header class="sticky top-0 z-20 flex h-16 items-center gap-3 border-b border-slate-200 bg-white px-4 lg:px-8">
  <button type="button" id="admin-open" class="rounded-lg border border-slate-200 p-2 text-brand lg:hidden" aria-label="Open menu" aria-controls="admin-sidebar" aria-expanded="false">
   <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h16"/></svg></button>
  <p class="truncate font-medium text-ink">{{ $current[0] ?? 'Admin' }}</p>
  <a href="{{ route('home') }}" target="_blank" rel="noopener" class="ml-auto shrink-0 rounded-lg border border-slate-200 px-4 py-2 text-sm text-brand hover:bg-mist">View site</a>
 </header>
 <main id="admin-content" class="admin-main">@yield('content')</main>
</div>

<script>
 (() => {
  const side = document.getElementById('admin-sidebar'), open = document.getElementById('admin-open'),
        close = document.getElementById('admin-close'), back = document.getElementById('admin-backdrop'),
        shell = document.getElementById('admin-shell');
  const set = (on) => {
   side.classList.toggle('-translate-x-full', !on);
   side.classList.toggle('invisible', !on);
   back.classList.toggle('hidden', !on);
   document.body.classList.toggle('overflow-hidden', on);
   shell.inert = on;
   open.setAttribute('aria-expanded', on);
  };
  open.addEventListener('click', () => { set(true); close.focus(); });
  [close, back].forEach((el) => el.addEventListener('click', () => { set(false); open.focus(); }));
  addEventListener('keydown', (e) => { if (e.key === 'Escape' && shell.inert) { set(false); open.focus(); } });
  matchMedia('(min-width: 1024px)').addEventListener('change', () => set(false));

  // A row with an edit link opens it on click. Controls inside the row keep their own behaviour,
  // and keyboard users still have the Edit link itself.
  document.querySelectorAll('.admin-main tbody tr').forEach((row) => {
   const edit = row.querySelector('a[href$="/edit"]');
   if (!edit) return;
   row.classList.add('cursor-pointer');
   row.addEventListener('click', (e) => {
    if (e.target.closest('a, button, input, select, textarea, label, form') || String(getSelection())) return;
    if (e.ctrlKey || e.metaKey) window.open(edit.href, '_blank'); else location.assign(edit.href);
   });
  });

  // Label each cell with its column heading so tables can stack into cards on phones.
  document.querySelectorAll('.admin-main table').forEach((table) => {
   const heads = [...table.querySelectorAll('thead th')].map((th) => th.textContent.trim());
   table.querySelectorAll('tbody tr').forEach((row) => [...row.cells].forEach((cell, i) => {
    if (cell.colSpan === 1 && heads[i]) cell.dataset.label = heads[i];
   }));
   table.classList.add('stack');
  });
 })();
</script>
</body></html>
