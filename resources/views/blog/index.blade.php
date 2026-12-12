@extends('layouts.app')
@php
    $heading = $category ? $category->name.' articles' : ($tag ? 'Articles tagged '.$tag->name : 'Bikrify blog');
    $title = $category ? $category->name.' Guides | Bikrify Blog' : ($tag ? $tag->name.' Articles | Bikrify Blog' : 'Bikrify Blog | Practical Business Software Guides');
    $base = $category ? route('blog.category', $category) : ($tag ? route('blog.tag', $tag) : route('blog.index'));
    if ($posts->currentPage() > 1) { $title = 'Page '.$posts->currentPage().': '.$title; }
@endphp
@section('title', $title)
@section('desc', $category ? 'Bikrify guides on '.strtolower($category->name).' for Bangladeshi business owners, with practical steps you can apply.' : 'Practical guides for Bangladeshi businesses on online orders, inventory, POS, and choosing business software.')
@section('canonical', $base.($posts->currentPage() > 1 ? '?page='.$posts->currentPage() : ''))
@if($search !== '' || $tag) @section('robots', 'noindex, follow') @endif
@section('content')
<div class="border-b border-slate-200 bg-mist"><div class="wrap pt-10">
 <x-breadcrumbs :trail="($category || $tag) ? ['Blog' => route('blog.index'), ($category ?? $tag)->name => $base] : ['Blog' => route('blog.index')]"/>
 <div class="mt-6 grid items-end gap-6 md:grid-cols-[1fr_22rem]">
  <div>
   <h1 class="h-display">{{ $heading }}</h1>
   <p class="lede">Practical notes on managing orders, stock, and everyday business work with software.</p>
  </div>
  <form method="get" action="{{ route('blog.index') }}" role="search" class="flex gap-2">
   <input type="search" name="q" value="{{ $search }}" maxlength="80" placeholder="Search articles" aria-label="Search articles" class="field !py-2">
   <button class="btn btn-primary !px-4 !py-2">Search</button>
  </form>
 </div>
 <nav aria-label="Blog categories" class="mt-8 flex flex-wrap gap-x-6 gap-y-3">
  @php($tab = 'border-b-[3px] border-transparent pb-3 text-sm font-medium hover:text-brand aria-[current=page]:border-spark aria-[current=page]:text-brand')
  <a class="{{ $tab }}" href="{{ route('blog.index') }}" @if(!$category && !$tag && $search === '') aria-current="page" @endif>All articles</a>
  @foreach($categories as $c)<a class="{{ $tab }}" href="{{ route('blog.category', $c) }}" @if($category?->is($c)) aria-current="page" @endif>{{ $c->name }}</a>@endforeach
 </nav>
</div></div>
<div class="wrap section">
 @if($search !== '')<p role="status" class="mb-6">{{ $posts->total() }} {{ \Illuminate\Support\Str::plural('result', $posts->total()) }} for “{{ $search }}”. <a class="text-link" href="{{ route('blog.index') }}">Clear search</a></p>@endif
 @if($featured)
  <article class="group relative mb-14 grid items-center gap-8 md:grid-cols-[1.3fr_1fr]">
   <img src="{{ asset($featured->imagePath()) }}" alt="" width="1200" height="630" class="aspect-[1200/630] w-full rounded-card border border-slate-200 object-cover">
   <div>
    <p class="chip">Start here</p>
    <h2 class="mt-4 text-3xl font-semibold leading-tight text-brand"><a class="after:absolute after:inset-0 group-hover:underline" href="{{ route('blog.show', $featured) }}">{{ $featured->title }}</a></h2>
    <p class="mt-4 leading-8">{{ $featured->excerpt }}</p>
    <p class="mt-4 text-sm text-slate-600">{{ $featured->category?->name }}, {{ $featured->readingMinutes() }} min read</p>
   </div>
  </article>
 @endif
 @php($list = $featured ? $posts->getCollection()->reject(fn ($p) => $p->is($featured)) : $posts->getCollection())
 @if($posts->isEmpty())
  <p class="rounded-card bg-mist p-6">{{ $search !== '' ? 'Nothing matched. Try a shorter or different word.' : 'No articles have been published yet. Please check back later.' }}</p>
 @else
  <h2 class="sr-only">{{ $featured ? 'More articles' : 'Articles' }}</h2>
  <div class="rows">
   @foreach($list as $post)
    <article class="group relative grid gap-5 sm:grid-cols-[14rem_1fr] md:gap-8 md:!py-8">
     <img src="{{ asset($post->imagePath()) }}" alt="" width="1200" height="630" loading="lazy" class="aspect-[1200/630] w-full rounded-lg border border-slate-200 object-cover">
     <div class="max-w-2xl">
      <h3 class="text-xl font-semibold leading-snug text-brand"><a class="after:absolute after:inset-0 group-hover:underline" href="{{ route('blog.show', $post) }}">{{ $post->title }}</a></h3>
      <p class="mt-2 text-sm leading-7">{{ $post->excerpt }}</p>
      <p class="mt-3 text-xs text-slate-600"><span class="font-medium text-action">{{ $post->category?->name }}</span>, <time datetime="{{ $post->published_at->toAtomString() }}">{{ $post->published_at->timezone('Asia/Dhaka')->format('j M Y') }}</time>, {{ $post->readingMinutes() }} min read</p>
     </div>
    </article>
   @endforeach
  </div>
  <div class="mt-10">{{ $posts->links() }}</div>
 @endif
</div>
@endsection
