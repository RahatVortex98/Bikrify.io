@extends('layouts.admin')
@section('title','Dashboard')
@section('content')
@php
 $thisMonth = $revenue[5]['value'];
 $lastMonth = $revenue[4]['value'];
 $tiles = [
  ['Received this month', number_format($thisMonth).' BDT', 'Last month: '.number_format($lastMonth).' BDT', '/admin/customers'],
  ['Monthly recurring fees', number_format($recurring).' BDT', 'From active monthly customers', '/admin/customers'],
  ['Active customers', number_format($activeCustomers), $suspendedCustomers.' suspended', '/admin/customers'],
  ['Website leads waiting', number_format($newLeads), 'Not yet marked contacted', '/admin/leads'],
 ];
@endphp
<div class="mx-auto max-w-7xl">
 <h1 class="text-3xl font-semibold">Dashboard</h1>
 <p class="mt-1 text-sm text-slate-500">Sales, billing and content at a glance. Months follow Dhaka time.</p>

 @if($overdue)
  <a href="/admin/customers" class="mt-4 flex items-center gap-2 rounded-xl border border-red-200 bg-red-50 p-3 text-sm text-red-800"><span aria-hidden="true">&#9888;</span><span><strong class="font-medium">{{ $overdue }} overdue</strong> monthly {{ Str::plural('payment', $overdue) }}. Open billing.</span></a>
 @endif

 <div class="mt-5 grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
  @foreach($tiles as [$label, $value, $hint, $url])
   <a href="{{ $url }}" class="rounded-xl border border-slate-200 bg-white p-5 hover:border-brand">
    <span class="block text-sm text-slate-500">{{ $label }}</span>
    <span class="mt-2 block text-2xl font-semibold text-ink">{{ $value }}</span>
    <span class="mt-1 block text-xs text-slate-500">{{ $hint }}</span>
   </a>
  @endforeach
 </div>

 <div class="mt-4 grid gap-4 lg:grid-cols-2">
  @include('admin.partials.columns', ['title' => 'Payments received', 'note' => 'BDT per month, last 6 months', 'data' => $revenue, 'unit' => 'BDT'])
  @include('admin.partials.columns', ['title' => 'Website leads', 'note' => 'Demo requests per month, last 6 months', 'data' => $leads, 'unit' => 'leads'])
  @include('admin.partials.bars', ['title' => 'Sales pipeline', 'note' => 'Prospects in each stage now', 'data' => $pipeline, 'empty' => 'No prospects yet. Upload a list in Customer hunting.'])
  @include('admin.partials.bars', ['title' => 'What leads ask for', 'note' => 'Top interests, all time', 'data' => $interests, 'empty' => 'No demo requests yet.'])

  <section class="rounded-xl border border-slate-200 bg-white p-5">
   <h2 class="font-medium text-ink">Payments due</h2>
   <p class="text-xs text-slate-500">Monthly customers overdue or due within 7 days</p>
   <ul class="mt-3 divide-y divide-slate-100 text-sm">
    @forelse($due as $customer)
     <li class="flex justify-between gap-3 py-2.5"><span class="min-w-0 truncate">{{ $customer->name }}</span>
      <span class="shrink-0 {{ $customer->paid_until->toDateString() < $today ? 'font-medium text-red-700' : 'text-slate-600' }}">{{ $customer->paid_until->toDateString() < $today ? 'Overdue' : 'Due' }} {{ $customer->paid_until->format('d M') }}</span></li>
    @empty
     <li class="py-6 text-center text-slate-500">Nothing due this week.</li>
    @endforelse
   </ul>
  </section>

  <section class="rounded-xl border border-slate-200 bg-white p-5">
   <h2 class="font-medium text-ink">Latest leads</h2>
   <p class="text-xs text-slate-500">Most recent demo requests</p>
   <ul class="mt-3 divide-y divide-slate-100 text-sm">
    @forelse($recentLeads as $lead)
     <li class="flex justify-between gap-3 py-2.5"><span class="min-w-0 truncate">{{ $lead->name }}{{ $lead->business ? ', '.$lead->business : '' }}</span><span class="shrink-0 text-slate-500">{{ $lead->created_at->timezone('Asia/Dhaka')->format('d M') }}</span></li>
    @empty
     <li class="py-6 text-center text-slate-500">No demo requests yet.</li>
    @endforelse
   </ul>
  </section>
 </div>

 <dl class="mt-4 grid grid-cols-2 gap-4 rounded-xl border border-slate-200 bg-white p-5 lg:grid-cols-4">
  @foreach($content as $label => $value)
   <div><dt class="text-sm text-slate-500">{{ $label }}</dt><dd class="mt-1 text-xl font-semibold text-ink">{{ number_format($value) }}</dd></div>
  @endforeach
 </dl>
</div>
@endsection
