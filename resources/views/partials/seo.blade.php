@php
    $title = trim($__env->yieldContent('title')) ?: config('seo.title');
    $description = trim($__env->yieldContent('desc')) ?: config('seo.description');
    // @section escapes its short form already, so decode before {{ }} escapes again.
    $title = html_entity_decode($title, ENT_QUOTES);
    $description = html_entity_decode($description, ENT_QUOTES);
    $path = trim(request()->path(), '/');
    $canonical = trim($__env->yieldContent('canonical')) ?: rtrim(config('app.url'), '/').($path === '' ? '' : '/'.$path);
    $robots = config('seo.indexing') ? (trim($__env->yieldContent('robots')) ?: 'index, follow') : 'noindex, nofollow';
    $image = trim($__env->yieldContent('ogImage')) ?: asset(config('seo.image'));
@endphp
<title>{{ $title }}</title>
<meta name="description" content="{{ $description }}">
<meta name="robots" content="{{ $robots }}">
<link rel="canonical" href="{{ $canonical }}">
<meta property="og:site_name" content="Bikrify">
<meta property="og:title" content="{{ $title }}">
<meta property="og:description" content="{{ $description }}">
<meta property="og:url" content="{{ $canonical }}">
<meta property="og:type" content="@yield('ogType','website')">
<meta property="og:image" content="{{ $image }}">
<meta property="og:image:alt" content="Bikrify business software">
<meta property="og:locale" content="en_BD">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="{{ $title }}">
<meta name="twitter:description" content="{{ $description }}">
<meta name="twitter:image" content="{{ $image }}">
@if(config('seo.google_verification'))<meta name="google-site-verification" content="{{ config('seo.google_verification') }}">@endif
@if(config('seo.bing_verification'))<meta name="msvalidate.01" content="{{ config('seo.bing_verification') }}">@endif
@if(config('seo.gtm_id'))
<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],j=d.createElement(s);j.async=true;j.src='https://www.googletagmanager.com/gtm.js?id='+i;f.parentNode.insertBefore(j,f);})(window,document,'script','dataLayer',@js(config('seo.gtm_id')));</script>
@elseif(config('seo.ga4_id'))
<script async src="https://www.googletagmanager.com/gtag/js?id={{ urlencode(config('seo.ga4_id')) }}"></script>
<script>window.dataLayer=window.dataLayer||[];function gtag(){dataLayer.push(arguments);}gtag('js',new Date());gtag('config',@js(config('seo.ga4_id')));</script>
@endif
