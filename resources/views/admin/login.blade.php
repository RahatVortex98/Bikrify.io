<!doctype html>
<html lang="en"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><meta name="robots" content="noindex,nofollow">
<title>Sign in | Bikrify Admin</title>
<link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
@vite(['resources/css/app.css'])
<style>
 .rise{animation:rise .6s cubic-bezier(.2,.8,.3,1) both}
 .road{animation:road 1s linear infinite}
 .van{animation:van 6s linear infinite}
 .stop{opacity:0;animation:stop 6s ease-out infinite}
 @keyframes rise{from{opacity:0;transform:translateY(14px)}}
 @keyframes road{to{stroke-dashoffset:-22}}
 @keyframes van{from{transform:translateX(-80px)}to{transform:translateX(400px)}}
 @keyframes stop{0%{opacity:0}8%,60%{opacity:1}100%{opacity:0}}
 @media (prefers-reduced-motion:reduce){.rise,.road,.van,.stop{animation:none}.van{transform:translateX(165px)}.stop{opacity:1}}
</style>
</head>
<body class="min-h-screen bg-white font-sans text-slate-700 antialiased">
<div class="grid min-h-screen lg:grid-cols-[1.05fr_1fr]">
 <aside class="hidden flex-col justify-between bg-ink p-12 text-slate-300 lg:flex xl:p-16">
  <a href="{{ route('home') }}" aria-label="Bikrify home" class="w-fit"><x-logo :dark="true"/></a>
  <div>
   <h2 class="rise max-w-md text-4xl font-semibold leading-tight text-white">Welcome back. Let's move today's orders.</h2>
   <p class="rise mt-4 max-w-sm leading-7" style="animation-delay:.1s">Sign in to follow up with shops, record payments and keep your website up to date.</p>

   {{-- A parcel's trip: the van crosses while each stop lights up in turn. --}}
   <svg class="mt-12 w-full max-w-md" viewBox="0 0 400 110" aria-hidden="true">
    <line x1="10" y1="82" x2="390" y2="82" stroke="#fff" stroke-opacity=".25" stroke-width="3" stroke-dasharray="12 10" class="road"/>
    @foreach([40, 146, 252, 358] as $i => $x)
     <circle cx="{{ $x }}" cy="82" r="9" fill="#12296b" stroke="#94a3b8" stroke-width="3"/>
     <circle cx="{{ $x }}" cy="82" r="5" fill="#f97316" class="stop" style="animation-delay:{{ 0.6 + $i * 1.33 }}s"/>
    @endforeach
    <g class="van">
     <rect x="0" y="34" width="46" height="30" rx="4" fill="#fff"/><path d="M49 45h12l9 11v8H49z" fill="#f97316"/>
     <rect x="14" y="43" width="16" height="12" rx="2" fill="#f97316"/>
     <circle cx="13" cy="66" r="7" fill="#c7d2fe"/><circle cx="56" cy="66" r="7" fill="#c7d2fe"/>
    </g>
   </svg>
   <ul class="mt-2 grid max-w-md grid-cols-4 gap-2 text-center text-xs">
    @foreach(['New order','Confirmed','On the way','Delivered'] as $stop)<li class="rise" style="animation-delay:{{ .2 + $loop->index * .1 }}s">{{ $stop }}</li>@endforeach
   </ul>
  </div>
  <p class="text-sm">&copy; {{ date('Y') }} Bikrify</p>
 </aside>

 <main class="flex flex-col items-center justify-center bg-slate-50 px-5 py-12">
  <div class="rise w-full max-w-sm">
   <a href="{{ route('home') }}" aria-label="Bikrify home" class="mb-10 flex justify-center lg:hidden"><x-logo/></a>
   <h1 class="text-2xl font-semibold text-ink">Admin sign in</h1>
   <p class="mt-1 text-sm text-slate-500">Enter your email and password to open the dashboard.</p>
   @if($errors->any())<p role="alert" id="login-error" class="mt-5 rounded-lg border border-red-200 bg-red-50 p-3 text-sm text-red-800">{{ $errors->first() }}</p>@endif
   <form method="post" action="{{ route('admin.login.store') }}" class="mt-6 grid gap-5">
    @csrf
    <label class="grid gap-1.5 text-sm font-medium text-ink">Email
     <input type="email" name="email" value="{{ old('email') }}" required autocomplete="username" autofocus @if($errors->any()) aria-invalid="true" aria-describedby="login-error" @endif class="w-full rounded-lg border border-slate-300 bg-white px-4 py-3 text-base font-normal text-slate-900 focus:border-brand focus:outline-2 focus:outline-brand">
    </label>
    <div class="grid gap-1.5">
     <label for="password" class="text-sm font-medium text-ink">Password</label>
     <div class="relative">
      <input id="password" type="password" name="password" required autocomplete="current-password" class="w-full rounded-lg border border-slate-300 bg-white py-3 pl-4 pr-16 text-base text-slate-900 focus:border-brand focus:outline-2 focus:outline-brand">
      <button type="button" id="reveal" aria-controls="password" class="absolute inset-y-0 right-0 rounded-r-lg px-4 text-sm font-medium text-brand">Show</button>
     </div>
    </div>
    <button class="cursor-pointer rounded-lg bg-action px-6 py-3 font-medium text-white hover:bg-orange-800 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand">Sign in</button>
   </form>
   <a href="{{ route('home') }}" class="mt-8 block text-center text-sm text-brand underline">Back to the website</a>
  </div>
 </main>
</div>
<script>
 const toggle = document.getElementById('reveal'), field = document.getElementById('password');
 toggle.addEventListener('click', () => {
  const show = field.type === 'password';
  field.type = show ? 'text' : 'password';
  toggle.textContent = show ? 'Hide' : 'Show';
 });
</script>
</body></html>
