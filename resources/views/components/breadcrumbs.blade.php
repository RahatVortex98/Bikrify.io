{{-- trail: [label => url]; the last entry is the current page. --}}
@props(['trail'])
@php
    $trail = ['Home' => route('home')] + $trail;
    $position = 0;
    $schema = ['@context' => 'https://schema.org', '@type' => 'BreadcrumbList', 'itemListElement' => collect($trail)->map(function ($url, $label) use (&$position) {
        return ['@type' => 'ListItem', 'position' => ++$position, 'name' => $label, 'item' => $url];
    })->values()->all()];
@endphp
<nav aria-label="Breadcrumb" {{ $attributes->class('text-sm text-slate-600') }}>
 <ol class="flex flex-wrap items-center gap-x-2">
  @foreach($trail as $label => $url)
   <li class="flex items-center gap-x-2">
    @if($loop->last)<span aria-current="page">{{ $label }}</span>
    @else<a class="hover:text-brand hover:underline" href="{{ $url }}">{{ $label }}</a><span aria-hidden="true">/</span>@endif
   </li>
  @endforeach
 </ol>
</nav>
<script type="application/ld+json">{!! Illuminate\Support\Js::encode($schema) !!}</script>
