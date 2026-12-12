<!doctype html>
<html lang="en">
<head>
 <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
 @include('partials.seo')
 <meta name="theme-color" content="#1e3a8a">
 <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="32x32">
 <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
 <link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}">
 <link rel="manifest" href="{{ asset('site.webmanifest') }}">
 <link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
 <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
 @vite(['resources/css/app.css','resources/js/app.js'])
 @php $organizationSchema=['@context'=>'https://schema.org','@type'=>'Organization','name'=>'Bikrify','description'=>'Bikrify builds online stores, order management, POS, and custom ERP for Bangladeshi sellers and growing businesses.','url'=>route('home'),'logo'=>asset('icon-512.png'),'telephone'=>config('bikrify.phone'),'address'=>['@type'=>'PostalAddress','streetAddress'=>config('bikrify.address'),'addressCountry'=>'BD']]; @endphp
 <script type="application/ld+json">{!! Illuminate\Support\Js::encode($organizationSchema) !!}</script>
 @php $websiteSchema=['@context'=>'https://schema.org','@type'=>'WebSite','name'=>'Bikrify','url'=>route('home'),'inLanguage'=>'en']; @endphp
 <script type="application/ld+json">{!! Illuminate\Support\Js::encode($websiteSchema) !!}</script>
 @stack('structured-data')
</head>
<body>
<a href="#main" class="btn btn-light sr-only shadow focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-50">Skip to content</a>
@php
 $onProducts = request()->is('services/*');
 $navLinks = collect([
  ['Pricing', route('home').'#pricing', false],
  ['Blog', route('blog.index'), request()->is('blog*')],
  ['About', route('about'), request()->routeIs('about')],
  ['Contact', route('contact'), request()->routeIs('contact')],
 ]);
@endphp
<header class="sticky top-0 z-30 border-b border-slate-200 bg-white">
 <div class="wrap flex items-center justify-between gap-4 py-3">
  <a href="{{ route('home') }}" aria-label="Bikrify home"><x-logo/></a>
  <nav aria-label="Main" class="hidden items-center gap-8 lg:flex">
   <div class="relative" data-dropdown>
    <button type="button" data-dropdown-toggle aria-expanded="false" aria-controls="products-menu" class="nav-link flex cursor-pointer items-center gap-1.5 {{ $onProducts ? '!font-semibold' : '' }}">Products
     <svg aria-hidden="true" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m6 9 6 6 6-6"/></svg>
    </button>
    <div id="products-menu" data-dropdown-panel hidden class="absolute left-1/2 top-full z-40 mt-3 w-[26rem] -translate-x-1/2 rounded-xl border border-slate-200 bg-white p-2 shadow-xl shadow-slate-300/50">
     @foreach($services as $n)
      <a href="{{ route('service',$n) }}" @if(request()->is('services/'.$n->slug)) aria-current="page" @endif class="block rounded-lg px-4 py-3 hover:bg-mist focus-visible:bg-mist aria-[current=page]:bg-mist">
       <span class="block text-sm font-semibold text-ink">{{ $n->data['nav_title'] ?? $n->title }}</span>
       <span class="mt-0.5 line-clamp-2 block text-xs leading-5 text-slate-500">{{ $n->tagline }}</span>
      </a>
     @endforeach
    </div>
   </div>
   @foreach($navLinks as [$label,$url,$active])<a class="nav-link" href="{{ $url }}" @if($active) aria-current="page" @endif>{{ $label }}</a>@endforeach
  </nav>
  <div class="flex items-center gap-2">
   <a href="{{ route('contact') }}" class="btn btn-primary max-sm:!px-4 max-sm:!py-2">Get a free demo</a>
   <button type="button" data-menu-toggle aria-controls="mobile-menu" aria-expanded="false" class="rounded-lg border border-slate-300 p-2 text-brand lg:hidden">
    <span class="sr-only">Menu</span>
    <svg aria-hidden="true" class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
   </button>
  </div>
 </div>
 <nav id="mobile-menu" aria-label="Mobile" hidden class="hero-row border-t border-slate-200 lg:hidden">
  <div class="wrap flex flex-col py-3">
   <p class="pt-1 text-sm text-slate-500">Products</p>
   @foreach($services as $n)
    <a class="border-b border-slate-100 py-3 pl-3 text-brand aria-[current=page]:font-semibold" href="{{ route('service',$n) }}" @if(request()->is('services/'.$n->slug)) aria-current="page" @endif>{{ $n->data['nav_title'] ?? $n->title }}</a>
   @endforeach
   @foreach($navLinks->push(['FAQ', route('faq'), request()->routeIs('faq')]) as [$label,$url,$active])
    <a class="border-b border-slate-100 py-3 text-brand aria-[current=page]:font-semibold" href="{{ $url }}" @if($active) aria-current="page" @endif>{{ $label }}</a>
   @endforeach
  </div>
 </nav>
</header>
<main id="main">@yield('content')</main>
<footer class="bg-ink text-slate-200">
 <div class="wrap grid gap-10 py-14 sm:grid-cols-2 lg:grid-cols-4">
  <div>
   <x-logo :dark="true"/>
   <p class="mt-4 max-w-xs text-sm leading-7">Software that runs your orders, stock, and accounts, so you can focus on growing.</p>
   <p class="mt-4 text-sm"><a class="hover:underline" href="tel:{{ preg_replace('/[^0-9+]/','',config('bikrify.phone')) }}">{{ config('bikrify.phone') }}</a><br>{{ config('bikrify.address') }}</p>
  </div>
  <nav aria-label="Services" class="text-sm"><p class="mb-3 font-medium text-white">Services</p>
   @foreach($services as $n)<a class="block py-1.5 hover:text-white hover:underline" href="{{ route('service',$n) }}">{{ $n->data['nav_title'] ?? $n->title }}</a>@endforeach
  </nav>
  <nav aria-label="Company" class="text-sm"><p class="mb-3 font-medium text-white">Company</p>
   @foreach(['About'=>route('about'),'Blog'=>route('blog.index'),'FAQ'=>route('faq'),'Contact'=>route('contact'),'Case Studies'=>url('/case-studies'),'Security Center'=>url('/security'),'System Status'=>url('/status'),'Rules & Policies'=>url('/policies')] as $label=>$url)
    <a class="block py-1.5 hover:text-white hover:underline" href="{{ $url }}">{{ $label }}</a>
   @endforeach
  </nav>
  <div class="text-sm"><p class="mb-3 font-medium text-white">Business tips by email</p>
   <form method="post" action="/subscribe" class="flex gap-2" data-once>@csrf<input type="email" name="email" required autocomplete="email" placeholder="Your email" aria-label="Email" class="field min-w-0 flex-1 !py-2"><button type="submit" class="btn btn-primary !px-4 !py-2">Subscribe</button></form>
   @if(session('sub'))<p role="status" class="mt-2 text-green-300">{{ session('sub') }}</p>@endif
  </div>
 </div>
 <p class="border-t border-white/10 px-5 pt-5 pb-24 text-center text-xs sm:pb-5">&copy; {{ date('Y') }} Bikrify</p>
</footer>
<a href="https://wa.me/{{ config('bikrify.whatsapp') }}?text=Hi%20Bikrify%2C%20I%20want%20a%20free%20demo" class="whatsapp-contact fixed bottom-5 right-5 z-40 inline-flex items-center gap-2 rounded-full bg-[#0e7a40] p-3 sm:px-5 text-sm font-medium text-white shadow-lg focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-brand">
 <svg aria-hidden="true" class="h-6 w-6 shrink-0" viewBox="0 0 24 24" fill="currentColor"><path d="M20.52 3.48A11.9 11.9 0 0 0 12.05 0C5.47 0 .11 5.35.1 11.94c0 2.1.55 4.16 1.6 5.98L0 24l6.24-1.64a11.96 11.96 0 0 0 5.8 1.48h.01c6.58 0 11.94-5.35 11.95-11.94a11.87 11.87 0 0 0-3.48-8.42ZM12.05 21.8a9.9 9.9 0 0 1-5.04-1.38l-.36-.21-3.7.97.99-3.61-.24-.37a9.86 9.86 0 0 1-1.51-5.26c0-5.46 4.45-9.9 9.92-9.9a9.83 9.83 0 0 1 7 2.9 9.83 9.83 0 0 1 2.9 7c-.01 5.46-4.46 9.9-9.96 9.9Zm5.43-7.42c-.3-.15-1.76-.87-2.03-.97-.27-.1-.47-.15-.67.15-.2.3-.77.97-.94 1.17-.17.2-.35.22-.65.07-.3-.15-1.26-.46-2.4-1.48-.89-.8-1.49-1.78-1.66-2.08-.17-.3-.02-.46.13-.61.13-.13.3-.35.45-.52.15-.17.2-.3.3-.5.1-.2.05-.37-.03-.52-.07-.15-.67-1.62-.92-2.22-.24-.58-.49-.5-.67-.51h-.57c-.2 0-.52.07-.8.37-.27.3-1.04 1.02-1.04 2.49s1.07 2.88 1.22 3.08c.15.2 2.1 3.2 5.09 4.49.71.31 1.26.49 1.69.63.71.23 1.36.2 1.87.12.57-.08 1.76-.72 2.01-1.42.25-.7.25-1.29.17-1.42-.07-.12-.27-.2-.57-.35Z"/></svg>
 <span class="sr-only sm:not-sr-only">WhatsApp us</span>
</a>
</body></html>
