@extends('layouts.admin')
@section('title',$post->exists ? 'Edit blog post' : 'Write a blog post')
@section('content')
<div class="mx-auto max-w-3xl px-5 py-10">
 <a href="{{ route('admin.blog.index') }}" class="text-sm text-brand underline">Back to blog posts</a>
 <h1 class="mt-4 text-3xl font-semibold text-brand">{{ $post->exists ? 'Edit blog post' : 'Write a blog post' }}</h1>
 @if(session('ok'))<p role="status" class="mt-4 rounded-xl bg-green-50 p-3 text-sm text-green-800">{{ session('ok') }}</p>@endif
 @if($errors->any())<div role="alert" class="mt-4 rounded-xl bg-red-50 p-4 text-sm text-red-800"><p class="font-medium">Please correct the following:</p><ul class="mt-2 list-inside list-disc">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
 <form id="post-form" method="post" action="{{ $post->exists ? route('admin.blog.update',$post) : route('admin.blog.store') }}" class="mt-6 grid gap-5">
  @csrf
  @if($post->exists) @method('PUT') @endif
  <section class="grid gap-5">
   <div><h2 class="text-lg font-medium text-ink">Content</h2><p class="text-sm text-slate-500">What readers see.</p></div>
  <label class="grid gap-1 text-sm font-medium text-brand">Title
   <input name="title" value="{{ old('title',$post->title) }}" required maxlength="60" class="rounded-xl border border-slate-300 px-4 py-3 text-slate-800">
  </label>
  <label class="grid gap-1 text-sm font-medium text-brand">Excerpt
   <textarea name="excerpt" required maxlength="300" rows="3" class="rounded-xl border border-slate-300 px-4 py-3 text-slate-800">{{ old('excerpt',$post->excerpt) }}</textarea>
  </label>
  <label class="grid gap-1 text-sm font-medium text-brand">Article body (Markdown: ## for headings, - for lists)
   <textarea name="body" required minlength="100" maxlength="100000" rows="18" class="rounded-xl border border-slate-300 px-4 py-3 text-slate-800">{{ old('body',$post->body) }}</textarea>
  </label>
  </section>
  <section class="grid gap-5">
   <div><h2 class="text-lg font-medium text-ink">SEO</h2><p class="text-sm text-slate-500">How the post appears in search results and link previews.</p></div>
  <label class="grid gap-1 text-sm font-medium text-brand">SEO title (optional)
   <input name="meta_title" value="{{ old('meta_title',$post->meta_title) }}" maxlength="60" class="rounded-xl border border-slate-300 px-4 py-3 text-slate-800">
  </label>
  <label class="grid gap-1 text-sm font-medium text-brand">Meta description (max 155 characters)
   <textarea name="meta_description" required maxlength="155" rows="2" class="rounded-xl border border-slate-300 px-4 py-3 text-slate-800">{{ old('meta_description',$post->meta_description) }}</textarea>
  </label>
  <label class="grid gap-1 text-sm font-medium text-brand">URL slug (optional)
   <input name="slug" value="{{ old('slug',$post->slug) }}" maxlength="180" class="rounded-xl border border-slate-300 px-4 py-3 text-slate-800">
  </label>
  <label class="grid gap-1 text-sm font-medium text-brand">Primary keyword
   <input name="focus_keyword" value="{{ old('focus_keyword',$post->focus_keyword) }}" maxlength="120" class="rounded-xl border border-slate-300 px-4 py-3 text-slate-800">
  </label>
  <label class="grid gap-1 text-sm font-medium text-brand">Secondary keywords, comma separated
   <input name="secondary_keywords" value="{{ old('secondary_keywords',$post->secondary_keywords) }}" maxlength="300" class="rounded-xl border border-slate-300 px-4 py-3 text-slate-800">
  </label>
  </section>
  <section class="grid gap-5">
   <div><h2 class="text-lg font-medium text-ink">Organise and publish</h2><p class="text-sm text-slate-500">Category, cover image and visibility.</p></div>
  <label class="grid gap-1 text-sm font-medium text-brand">Category
   <select name="category_id" class="rounded-xl border border-slate-300 px-4 py-3 text-slate-800"><option value="">None</option>@foreach(\App\Models\Category::orderBy('name')->get() as $c)<option value="{{ $c->id }}" @selected(old('category_id',$post->category_id)==$c->id)>{{ $c->name }}</option>@endforeach</select>
  </label>
  <label class="grid gap-1 text-sm font-medium text-brand">Tags, comma separated
   <input name="tags" value="{{ old('tags',$post->tags->pluck('name')->implode(', ')) }}" maxlength="300" class="rounded-xl border border-slate-300 px-4 py-3 text-slate-800">
  </label>
  <label class="grid gap-1 text-sm font-medium text-brand">Cover image
   <select name="image" class="rounded-xl border border-slate-300 px-4 py-3 text-slate-800"><option value="">None</option>@foreach(\App\Http\Controllers\Admin\PostController::images() as $path)<option value="{{ $path }}" @selected(old('image',$post->image)===$path)>{{ basename($path) }}</option>@endforeach</select>
  </label>
  <label class="grid gap-1 text-sm font-medium text-brand">Publish date and time (leave blank to keep private)
   <input type="datetime-local" name="published_at" value="{{ old('published_at',$post->published_at?->timezone('Asia/Dhaka')->format('Y-m-d\TH:i')) }}" class="rounded-xl border border-slate-300 px-4 py-3 text-slate-800">
  </label>
  <label class="flex items-center gap-2 text-sm font-medium text-brand"><input type="hidden" name="is_featured" value="0"><input type="checkbox" name="is_featured" value="1" @checked(old('is_featured',$post->is_featured))> Feature on the blog page</label>
  <label class="flex items-center gap-2 text-sm font-medium text-brand"><input type="hidden" name="is_active" value="0"><input type="checkbox" name="is_active" value="1" @checked(old('is_active',$post->is_active ?? true))> Active (untick to hide this post from the website)</label>
  </section>
  <button class="w-fit rounded-full bg-spark px-6 py-3 font-medium text-white">{{ $post->exists ? 'Save changes' : 'Create post' }}</button>
 </form>
</div>
@endsection
