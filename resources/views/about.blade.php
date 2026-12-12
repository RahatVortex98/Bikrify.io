@extends('layouts.app')
@section('title','About Bikrify | Business Software Built in Dhaka')
@section('desc','Bikrify builds order management, POS, and custom ERP software for Bangladeshi sellers and businesses. See how we scope, build, and support.')
@push('structured-data')
@php($aboutSchema=['@context'=>'https://schema.org','@type'=>'AboutPage','name'=>'About Bikrify','url'=>route('about'),'about'=>['@type'=>'Organization','name'=>'Bikrify','url'=>route('home')]])
<script type="application/ld+json">{!! Illuminate\Support\Js::encode($aboutSchema) !!}</script>
@endpush
@section('content')
<section class="border-b border-slate-200 bg-mist"><div class="wrap py-12 md:py-20">
 <x-breadcrumbs :trail="['About' => route('about')]"/>
 <h1 class="h-display mt-5">About Bikrify</h1>
 <p class="lede">Bikrify builds online stores, order management, POS, and custom ERP software for Bangladeshi sellers and growing businesses. We are based in {{ config('bikrify.address') }}.</p>
</div></section>
<section class="wrap section">
 <h2 class="h-section">How a project runs</h2>
 <ol class="mt-8 grid gap-5 md:grid-cols-4">
  @foreach([['Discover','A short call and a demo with your own products.'],['Build','We set up your system in weekly, testable steps.'],['Train','Your team learns it with quick guides and a trial run.'],['Support','Updates, backups, and fixes after launch, as your agreement covers.']] as [$t,$d])
   <li class="card" data-reveal><p class="font-semibold text-brand">{{ $loop->iteration }}. {{ $t }}</p><p class="mt-2 text-sm leading-7">{{ $d }}</p></li>
  @endforeach
 </ol>
</section>
<section class="section bg-mist"><div class="wrap">
 <h2 class="h-section">What we work on</h2>
 <div class="mt-8 grid gap-5 md:grid-cols-3">
  @foreach($services as $n)
   <a href="{{ route('service',$n) }}" class="card card-link" data-reveal><h3 class="font-semibold text-brand">{{ $n->title }}</h3><p class="mt-2 text-sm leading-7">{{ $n->tagline }}</p></a>
  @endforeach
 </div>
 <p class="mt-8 text-sm">Read our <a class="text-link" href="{{ url('/policies') }}">rules and policies</a> or <a class="text-link" href="{{ url('/security') }}">how we handle security</a>.</p>
</div></section>
@include('partials.form')
@endsection
