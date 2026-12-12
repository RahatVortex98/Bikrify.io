@props(['post', 'level' => 'h2'])
<article {{ $attributes->class('card card-link group relative flex flex-col overflow-hidden !p-0') }}>
 <img src="{{ asset($post->imagePath()) }}" alt="" width="1200" height="630" loading="lazy" class="aspect-[1200/630] w-full object-cover">
 <div class="flex flex-1 flex-col p-6">
  <p class="flex flex-wrap gap-x-3 text-xs text-slate-600">
   @if($post->category)<span class="font-medium text-action">{{ $post->category->name }}</span>@endif
   <time datetime="{{ $post->published_at->toAtomString() }}">{{ $post->published_at->timezone('Asia/Dhaka')->format('j M Y') }}</time>
   <span>{{ $post->readingMinutes() }} min read</span>
  </p>
  <{{ $level }} class="mt-3 text-lg font-semibold leading-snug text-brand"><a href="{{ route('blog.show', $post) }}" class="after:absolute after:inset-0">{{ $post->title }}</a></{{ $level }}>
  <p class="mt-3 flex-1 text-sm leading-7">{{ $post->excerpt }}</p>
  <p class="mt-4 text-sm font-medium text-action group-hover:underline" aria-hidden="true">Read article</p>
 </div>
</article>
