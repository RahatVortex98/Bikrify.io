@extends('layouts.app')
@section('title','FAQ: Pricing, Payments and Support | Bikrify')
@section('desc','Answers on Bikrify plans, pricing, payments by bKash, Nagad or bank, setup steps, support, and how your customer data is handled.')
@php
 $groups=[
  'Plans and pricing'=>[
   ['How can I pay for Bikrify software?','There are two options: a monthly subscription, or a one-time purchase of the full system.'],
   ['How much does it cost?','Pricing depends on modules, users, and branches. We give a fixed quote after a short discovery call.'],
   ['What does the monthly subscription include?','Hosting, updates, backups, support, and fixes. You can add modules as your business grows.'],
   ['What does a one-time purchase include?','Setup and delivery of the services you choose, your own branding and domain, and training. Hosting and maintenance are an optional add-on.'],
  ],
  'Payments and terms'=>[
   ['Which payment methods do you accept?','bKash, Nagad, and bank transfer to the accounts Bikrify provides.'],
   ['What happens if a monthly fee is not paid?','The system is suspended and shows a paused page until payment is recorded. Your data is not deleted during suspension. After 60 unpaid days Bikrify may end the service and remove hosted data.'],
   ['Are fees refundable?','Setup and purchase fees are non-refundable after delivery. Monthly fees are non-refundable for months already used.'],
  ],
  'Getting started'=>[
   ['How do we start?','Request a demo. We begin with a short call and show the system using your own products.'],
   ['Do I need a technical specification?','No. Describe the steps you follow today and the changes you want to make.'],
   ['Will my team get training?','Yes. Your team learns with quick guides and a trial run.'],
  ],
 ];
@endphp
@push('structured-data')
@php($faqSchema=['@context'=>'https://schema.org','@type'=>'FAQPage','mainEntity'=>collect($groups)->flatten(1)->map(fn($f)=>['@type'=>'Question','name'=>$f[0],'acceptedAnswer'=>['@type'=>'Answer','text'=>$f[1]]])->all()])
<script type="application/ld+json">{!! Illuminate\Support\Js::encode($faqSchema) !!}</script>
@endpush
@section('content')
<div class="wrap section max-w-3xl">
 <x-breadcrumbs :trail="['FAQ' => route('faq')]"/>
 <h1 class="h-display mt-5">Frequently asked questions</h1>
 <p class="lede">Plans, payments, and getting started. Full terms are in our <a class="text-link" href="{{ url('/policies') }}">rules and policies</a>.</p>
 @foreach($groups as $group=>$items)
  <h2 class="mt-12 mb-4 text-xl font-semibold text-brand">{{ $group }}</h2>
  <x-accordion :items="$items" :id="'faq-'.$loop->index"/>
 @endforeach
 <h2 class="mt-12 text-xl font-semibold text-brand">Questions about a specific service</h2>
 <ul class="mt-4 space-y-2">@foreach($services as $n)<li><a class="text-link" href="{{ route('service',$n) }}#questions">{{ $n->title }}</a></li>@endforeach</ul>
 <a href="{{ route('contact') }}" class="btn btn-primary mt-10">Ask us something else</a>
</div>
@endsection
