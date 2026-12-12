@extends('layouts.app')
@section('title','Contact Bikrify | Request a Free Software Demo')
@section('desc','Contact Bikrify in Dhaka by phone or WhatsApp, or send the form to book a free demo of our order management, POS, and ERP software.')
@push('structured-data')
@php($contactSchema=['@context'=>'https://schema.org','@type'=>'ContactPage','name'=>'Contact Bikrify','url'=>route('contact')])
<script type="application/ld+json">{!! Illuminate\Support\Js::encode($contactSchema) !!}</script>
@endpush
@section('content')
<div class="wrap py-12">
 <x-breadcrumbs :trail="['Contact' => route('contact')]"/>
 <h1 class="h-display mt-5">Contact Bikrify</h1>
 <p class="lede">Tell us how your business works today. We reply within one business day.</p>
 <ul class="mt-8 grid gap-5 sm:grid-cols-3">
  <li class="card"><p class="text-sm text-slate-600">Phone</p><a class="text-link" href="tel:{{ preg_replace('/[^0-9+]/','',config('bikrify.phone')) }}">{{ config('bikrify.phone') }}</a></li>
  <li class="card"><p class="text-sm text-slate-600">WhatsApp</p><a class="text-link" href="https://wa.me/{{ config('bikrify.whatsapp') }}">Send a message</a></li>
  <li class="card"><p class="text-sm text-slate-600">Location</p><p class="font-medium text-brand">{{ config('bikrify.address') }}</p></li>
 </ul>
</div>
@include('partials.form')
@endsection
