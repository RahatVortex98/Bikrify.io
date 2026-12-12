@extends('layouts.app')
@section('title', $post->meta_title ?: $post->title)
@section('desc', $post->meta_description)
@section('ogType', 'article')
@push('structured-data')
<meta property="article:published_time" content="{{ $post->published_at->toAtomString() }}">
<meta property="article:modified_time" content="{{ $post->updated_at->toAtomString() }}">
@php($articleSchema=['@context'=>'https://schema.org','@type'=>'Article','headline'=>$post->title,'description'=>$post->meta_description,'image'=>asset($post->imagePath()),'datePublished'=>$post->published_at->toAtomString(),'dateModified'=>$post->updated_at->toAtomString(),'mainEntityOfPage'=>route('blog.show',$post),'articleSection'=>$post->category?->name,'keywords'=>$post->tags->pluck('name')->implode(', '),'author'=>['@type'=>'Organization','name'=>$post->author_name ?? 'Bikrify','url'=>route('about')],'publisher'=>['@type'=>'Organization','name'=>'Bikrify','url'=>route('home'),'logo'=>['@type'=>'ImageObject','url'=>asset('icon-512.png')]]])
<script type="application/ld+json">{!! Illuminate\Support\Js::encode($articleSchema) !!}</script>
@endpush
@section('content')
<article class="wrap max-w-3xl py-12 md:py-16">
 <x-breadcrumbs :trail="['Blog' => route('blog.index')] + ($post->category ? [$post->category->name => route('blog.category', $post->category)] : []) + [$post->title => route('blog.show', $post)]"/>
 <h1 class="h-display mt-6">{{ $post->title }}</h1>
 <p class="mt-4 flex flex-wrap gap-x-4 gap-y-1 text-sm text-slate-600">
  <span>By {{ $post->author_name ?? 'Bikrify' }}</span>
  <time datetime="{{ $post->published_at->toAtomString() }}">{{ $post->published_at->timezone('Asia/Dhaka')->format('j M Y') }}</time>
  <span>{{ $post->readingMinutes() }} min read</span>
 </p>
 <p class="mt-5 text-xl leading-9">{{ $post->excerpt }}</p>
 @if($post->image)<img src="{{ asset($post->image) }}" alt="Illustration for {{ $post->title }}" width="1200" height="630" fetchpriority="high" class="mt-8 aspect-[1200/630] w-full rounded-card border border-slate-200">@endif
 <div class="prose-content mt-8">{!! $html !!}</div>
 @if($post->tags->isNotEmpty())
  <p class="mt-10 flex flex-wrap items-center gap-2 text-sm">Tags: @foreach($post->tags as $t)<a class="chip" href="{{ route('blog.tag', $t) }}">{{ $t->name }}</a>@endforeach</p>
 @endif
 <div class="mt-6 flex flex-wrap items-center gap-3 border-y border-slate-200 py-4 text-sm">
  <span class="font-medium text-brand">Share:</span>
  @php($u = urlencode(route('blog.show', $post)))
  @foreach(['Facebook'=>'https://www.facebook.com/sharer/sharer.php?u='.$u, 'LinkedIn'=>'https://www.linkedin.com/sharing/share-offsite/?url='.$u, 'WhatsApp'=>'https://wa.me/?text='.urlencode($post->title.' ').$u, 'X'=>'https://twitter.com/intent/tweet?url='.$u.'&text='.urlencode($post->title)] as $name=>$href)
   <a class="text-link" href="{{ $href }}" target="_blank" rel="noopener noreferrer">{{ $name }}</a>
  @endforeach
  <button type="button" data-copy-link="{{ route('blog.show', $post) }}" class="text-link cursor-pointer">Copy link</button>
 </div>
 <aside class="mt-10 rounded-card bg-brand p-6 text-white">
  <h2 class="text-xl font-semibold">See this with your own products</h2>
  <p class="mt-2 text-blue-100">Book a free demo and tell us how your shop works today.</p>
  <a href="{{ route('contact') }}" class="btn btn-light mt-4">Book a free demo</a>
 </aside>
</article>
@if($related->isNotEmpty())
 <section class="section bg-mist"><div class="wrap">
  <h2 class="h-section mb-8">Related articles</h2>
  <div class="grid gap-6 md:grid-cols-3">@foreach($related as $r)<x-post-card :post="$r" level="h3" data-reveal/>@endforeach</div>
 </div></section>
@endif
@endsection
