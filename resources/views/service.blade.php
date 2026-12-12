@extends('layouts.app')
@section('title',$s->data['seo_title'] ?? $s->title.' | Bikrify')
@section('desc',$s->data['meta_description'] ?? $s->intro)
@push('structured-data')
@php
 $serviceSchema=['@context'=>'https://schema.org','@type'=>'Service','name'=>$s->title,'description'=>$s->intro,'provider'=>['@type'=>'Organization','name'=>'Bikrify','url'=>route('home')],'areaServed'=>['@type'=>'Country','name'=>'Bangladesh'],'url'=>route('service',$s)];
 $faqSchema=['@context'=>'https://schema.org','@type'=>'FAQPage','mainEntity'=>collect($s->data['faq'] ?? [])->map(fn($faq)=>['@type'=>'Question','name'=>$faq[0],'acceptedAnswer'=>['@type'=>'Answer','text'=>$faq[1]]])->values()->all()];
@endphp
<script type="application/ld+json">{!! Illuminate\Support\Js::encode($serviceSchema) !!}</script>
<script type="application/ld+json">{!! Illuminate\Support\Js::encode($faqSchema) !!}</script>
@endpush
@section('content')
<section class="border-b border-slate-200 bg-mist"><div class="wrap py-10 md:py-16">
 <x-breadcrumbs :trail="['Services' => route('home').'#services', $s->title => route('service',$s)]"/>
 <div class="mt-8 grid items-center gap-12 lg:grid-cols-[1.15fr_1fr]">
  <div>
   <h1 class="h-display">{{ $s->data['h1'] ?? $s->title }}</h1>
   <p class="mt-4 max-w-xl text-xl leading-8 text-ink">{{ $s->tagline }}</p>
   <p class="mt-4 max-w-xl leading-8">{{ $s->intro }}</p>
   <div class="mt-8 flex flex-wrap gap-3"><a href="#demo" class="btn btn-primary">Book a free demo</a><a href="#questions" class="btn btn-outline">Common questions</a></div>
  </div>
  <x-service-visual :slug="$s->slug"/>
 </div>
</div></section>

<section class="wrap section grid gap-10 md:grid-cols-2 md:gap-0">
 <div class="md:pr-10">
  <h2 class="h-section">Problems we remove</h2>
  <ul class="rows mt-6">@foreach($s->data['problems'] ?? [] as $p)<li class="flex gap-4 text-slate-600"><span aria-hidden="true" class="font-semibold text-red-700">✕</span>{{ $p }}</li>@endforeach</ul>
 </div>
 <div class="rounded-card bg-brand p-6 text-white md:p-8">
  <h2 class="text-2xl font-semibold md:text-3xl">What you get instead</h2>
  <ul class="mt-6 divide-y divide-white/20">@foreach($s->data['solutions'] ?? [] as $p)<li class="flex gap-4 py-5"><span aria-hidden="true" class="font-semibold text-spark">✓</span>{{ $p }}</li>@endforeach</ul>
 </div>
</section>

@if(!empty($s->data['caps']))
<section class="border-y border-slate-200 bg-mist"><div class="wrap section grid gap-8 lg:grid-cols-[18rem_1fr]">
 <h2 class="h-section">Capabilities</h2>
 <dl class="grid gap-x-10 sm:grid-cols-2">
  @foreach($s->data['caps'] as [$t,$d])<div class="border-t-2 border-brand py-5"><dt class="font-semibold text-brand">{{ $t }}</dt><dd class="mt-2 text-sm leading-7">{{ $d }}</dd></div>@endforeach
 </dl>
</div></section>
@endif

@if(!empty($s->data['sections']))
<div class="wrap section grid gap-10 lg:grid-cols-[18rem_1fr]">
 <nav data-toc aria-label="On this page" class="self-start text-sm lg:sticky lg:top-24">
  <p class="mb-3 font-semibold text-brand">On this page</p>
  <ul class="border-l border-slate-200">@foreach($s->data['sections'] as [$heading])<li><a class="-ml-px block border-l-2 border-transparent py-2 pl-4 transition-colors hover:text-brand aria-[current=location]:border-spark aria-[current=location]:font-medium aria-[current=location]:text-brand" href="#{{ \Illuminate\Support\Str::slug($heading) }}">{{ $heading }}</a></li>@endforeach</ul>
 </nav>
 <div class="max-w-[68ch] space-y-12">
  @foreach($s->data['sections'] as [$heading,$copy])
   <section id="{{ \Illuminate\Support\Str::slug($heading) }}"><h2 class="text-2xl font-semibold text-brand">{{ $heading }}</h2><div class="prose-content mt-3">{!! Illuminate\Support\Str::markdown($copy, ['html_input' => 'strip', 'allow_unsafe_links' => false]) !!}</div></section>
  @endforeach
 </div>
</div>
@endif

<section class="border-t border-slate-200 bg-mist"><div class="wrap section">
 <h2 class="h-section">How we roll it out</h2>
 <ol class="mt-10 grid md:grid-cols-4">
  @foreach($s->data['steps'] ?? [] as $i=>[$t,$d])
   <li class="relative border-l-2 border-brand pb-8 pl-6 last:pb-0 md:border-l-0 md:border-t-2 md:pt-6 md:pb-0 md:pl-0 md:pr-6">
    <span aria-hidden="true" class="absolute top-0 -left-[7px] h-3 w-3 rounded-full bg-brand md:-top-[7px] md:left-0"></span>
    <p class="font-semibold text-brand">{{ $i+1 }}. {{ $t }}</p><p class="mt-2 text-sm leading-7">{{ $d }}</p>
   </li>
  @endforeach
 </ol>
</div></section>

<section class="wrap section grid gap-10 lg:grid-cols-[18rem_1fr]">
 <div>
  <h2 class="h-section">Pricing</h2>
  <p class="mt-3 text-sm leading-7">{{ $s->data['pricing_text'] ?? 'Pricing depends on modules, users, and branches. We give a fixed quote after a short discovery call.' }}</p>
  <a href="#demo" class="text-link mt-4 inline-block text-sm">Ask for a quote</a>
 </div>
 <div class="max-w-3xl">
  <h2 id="questions" class="h-section">Common questions</h2>
  <x-accordion class="mt-5" id="service-faq" :items="$s->data['faq'] ?? []"/>
  <p class="mt-6 text-sm">See <a class="text-link" href="{{ route('faq') }}">general questions about working with Bikrify</a>.</p>
 </div>
</section>

@if($relatedServices->isNotEmpty())
<section class="wrap pb-16">
 <h2 class="text-xl font-semibold text-brand">Explore related services</h2>
 <ul class="mt-4 grid gap-x-10 md:grid-cols-2">
  @foreach($relatedServices as $related)
   <li class="border-t border-slate-200"><a class="group block py-5" href="{{ route('service',$related) }}"><span class="font-semibold text-brand group-hover:underline">{{ $related->title }}</span><span class="mt-1 block text-sm leading-7">{{ $related->tagline }}</span></a></li>
  @endforeach
 </ul>
</section>
@endif
@include('partials.form')
@endsection
