{{-- Standalone on purpose: no database, session or built assets, so it still renders when those fail. --}}
<!doctype html>
<html lang="en">
<head>
 <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
 <meta name="robots" content="noindex, follow">
 <title>{{ $heading }} | Bikrify</title>
 <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
 <style>
  *{box-sizing:border-box;margin:0}
  body{min-height:100vh;display:flex;flex-direction:column;font-family:Poppins,ui-sans-serif,system-ui,sans-serif;background:#f4f7ff;color:#475569;text-align:center}
  header{padding:20px}header a{display:inline-flex;align-items:center;gap:10px;font-size:20px;font-weight:600;color:#1e3a8a;text-decoration:none}
  main{flex:1;display:flex;flex-direction:column;justify-content:center;align-items:center;padding:16px 20px 56px}
  svg.scene{width:min(560px,100%);height:auto}
  h1{color:#1e3a8a;font-size:clamp(1.7rem,5vw,2.5rem);line-height:1.2;margin-top:24px}
  p{max-width:32rem;margin-top:12px;line-height:1.8}
  .actions{display:flex;flex-wrap:wrap;justify-content:center;gap:12px;margin-top:28px}
  .actions a{border:1px solid #1e3a8a;border-radius:8px;padding:12px 24px;font-size:14px;font-weight:500;color:#1e3a8a;text-decoration:none;transition:transform .2s,background-color .2s}
  .actions a:first-child{background:#c2410c;border-color:#c2410c;color:#fff}
  .actions a:hover{transform:translateY(-2px)}
  a:focus-visible{outline:2px solid #1e3a8a;outline-offset:3px}
  .road{stroke-dasharray:40 28;animation:road .7s linear infinite}
  .wheel{animation:spin .9s linear infinite;transform-box:fill-box;transform-origin:center}
  .bounce{animation:bounce .5s ease-in-out infinite alternate}
  .drive{animation:drive 1.1s cubic-bezier(.2,.8,.3,1) both}
  .blink{animation:blink 1s steps(1) infinite}
  .logo-dot{animation:logo-blink 1.8s ease-in-out infinite}
  @keyframes logo-blink{50%{opacity:.1}}
  .gate{animation:gate 2.6s ease-in-out infinite;transform-box:fill-box;transform-origin:left center}
  .puff{animation:puff 2s ease-out infinite;opacity:0}.puff+.puff{animation-delay:.65s}.puff+.puff+.puff{animation-delay:1.3s}
  .hand{animation:spin 3s linear infinite;transform-origin:496px 70px}
  @keyframes road{to{stroke-dashoffset:-68}}
  @keyframes spin{to{transform:rotate(360deg)}}
  @keyframes bounce{to{transform:translateY(-4px)}}
  @keyframes drive{from{transform:translateX(-420px)}}
  @keyframes blink{50%{opacity:.15}}
  @keyframes gate{0%,100%{transform:rotate(0)}50%{transform:rotate(-7deg)}}
  @keyframes puff{0%{opacity:.8;transform:translate(0,0) scale(.5)}100%{opacity:0;transform:translate(-30px,-60px) scale(1.6)}}
  @media (prefers-reduced-motion:reduce){*{animation:none!important;transition:none!important}}
 </style>
</head>
<body>
<header><a href="{{ url('/') }}" aria-label="Bikrify home">
 <svg width="36" height="36" viewBox="0 0 72 72" aria-hidden="true"><rect width="72" height="72" rx="16" fill="#1E3A8A"/><path d="M22 16H42Q54 16 54 27Q54 34 48 36Q56 38 56 47Q56 58 44 58H22Z" fill="#fff"/><path d="M31 24H40Q45 24 45 28Q45 32 40 32H31Z M31 40H42Q47 40 47 45Q47 50 42 50H31Z" fill="#1E3A8A"/><circle class="logo-dot" cx="62" cy="10" r="6" fill="#F97316"/></svg>
 Bikrify</a></header>
<main>
 {{-- A delivery van carrying the status code; the scene around it says what went wrong. --}}
 @php($moving = $scene === 'road')
 <svg class="scene" viewBox="0 0 560 250" aria-hidden="true">
  <line x1="0" y1="214" x2="560" y2="214" stroke="#c7d2fe" stroke-width="6" @class(['road' => $moving])/>
  <g class="drive">
   <g @class(['bounce' => $moving])>
    <rect x="120" y="70" width="210" height="112" rx="12" fill="#1e3a8a"/>
    <text x="225" y="150" text-anchor="middle" font-size="68" font-weight="700" fill="#fff" font-family="inherit">{{ $code }}</text>
    <path d="M338 104h54l36 40v38h-90Z" fill="#f97316"/><path d="M350 116h36l22 26h-58Z" fill="#fff"/>
    <rect x="420" y="160" width="12" height="12" rx="3" fill="#fde68a" @class(['blink' => ! $moving])/>
   </g>
   @foreach([170, 382] as $x)
    <g @class(['wheel' => $moving])><circle cx="{{ $x }}" cy="188" r="26" fill="#12296b" stroke="#fff" stroke-width="7"/><path d="M{{ $x }} 172v32M{{ $x - 16 }} 188h32" stroke="#c7d2fe" stroke-width="4"/></g>
   @endforeach
  </g>
  @if($scene === 'barrier')
   <rect x="446" y="120" width="14" height="94" fill="#12296b"/>
   <g class="gate"><rect x="453" y="124" width="100" height="16" rx="8" fill="#c2410c"/><path d="M475 124h18l-10 16h-18ZM515 124h18l-10 16h-18Z" fill="#fff"/></g>
  @elseif($scene === 'smoke')
   <g fill="#94a3b8"><circle class="puff" cx="432" cy="128" r="10"/><circle class="puff" cx="440" cy="120" r="13"/><circle class="puff" cx="426" cy="112" r="9"/></g>
  @elseif($scene === 'clock')
   <circle cx="496" cy="70" r="34" fill="#fff" stroke="#1e3a8a" stroke-width="6"/>
   <path class="hand" d="M496 70V46" stroke="#c2410c" stroke-width="5" stroke-linecap="round"/><path d="M496 70h16" stroke="#1e3a8a" stroke-width="5" stroke-linecap="round"/>
  @elseif($scene === 'cones')
   @foreach([40, 82, 480] as $x)
    <g><path d="M{{ $x }} 214l14-54h10l14 54Z" fill="#f97316"/><path d="M{{ $x + 9 }} 180h20l3 12h-26Z" fill="#fff"/></g>
   @endforeach
  @else
   <g class="blink" fill="#c2410c"><text x="470" y="90" font-size="56" font-weight="700">?</text></g>
   <path d="M20 110h70M40 134h60" stroke="#c7d2fe" stroke-width="7" stroke-linecap="round"/>
  @endif
 </svg>
 <h1>{{ $heading }}</h1>
 <p>{{ $message }}</p>
 <div class="actions">
  <a href="{{ url('/') }}">Go to home</a>
  <a href="{{ url('/blog') }}">Read the blog</a>
  <a href="{{ url('/contact') }}">Contact us</a>
 </div>
</main>
</body>
</html>
