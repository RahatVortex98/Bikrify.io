@extends('layouts.admin')
@section('title','Blog posts')
@section('content')
<div class="mx-auto max-w-7xl px-5 py-10">
 <div class="flex flex-wrap items-center justify-between gap-4">
  <div><h1 class="text-3xl font-semibold text-brand">Blog posts</h1><p class="mt-2">Drafts are private; posts with a publication date in the past are public.</p></div>
  <a href="{{ route('admin.blog.create') }}" class="rounded-full bg-spark px-5 py-2.5 text-sm font-medium text-white">Write a post</a>
 </div>
 @if(session('ok'))<p role="status" class="mt-5 rounded-xl bg-green-50 p-3 text-sm text-green-800">{{ session('ok') }}</p>@endif
 <div class="mt-6 overflow-x-auto rounded-2xl border border-slate-200">
  <table class="w-full text-left text-sm"><thead class="bg-mist text-brand"><tr><th class="p-3">Title</th><th>Status</th><th>Publication date</th><th></th></tr></thead><tbody>
   @forelse($posts as $post)
    @php($on = $post->is_active && $post->published_at)
    <tr class="border-t border-slate-200">
     <td class="p-3 font-medium">{{ $post->title }}</td>
     <td>
      <form method="post" action="{{ route('admin.blog.toggle',$post) }}">
       @csrf @method('PATCH')
       <button role="switch" aria-checked="{{ $on ? 'true' : 'false' }}" aria-label="Active: {{ $post->title }}" class="flex items-center gap-2">
        <span aria-hidden="true" class="flex h-5 w-9 items-center rounded-[999px] p-0.5 {{ $on ? 'justify-end bg-green-600' : 'bg-slate-300' }}"><span class="h-4 w-4 rounded-[999px] bg-white shadow"></span></span>
        <span>{{ $on ? 'Active' : 'Inactive' }}{{ $on && $post->published_at->isFuture() ? ' (scheduled)' : '' }}</span>
       </button>
      </form>
     </td>
     <td>{{ $post->published_at?->timezone('Asia/Dhaka')->format('j M Y H:i') ?? 'Not scheduled' }}</td>
     <td class="p-3">
      <div class="flex justify-end gap-4">
       <a class="text-brand underline" href="{{ route('admin.blog.edit',$post) }}">Edit</a>
       <form method="post" action="{{ route('admin.blog.destroy',$post) }}" onsubmit="return confirm('Delete this post permanently?')">@csrf @method('DELETE')<button class="text-red-700 underline">Delete</button></form>
      </div>
     </td>
    </tr>
   @empty
    <tr><td class="p-4" colspan="4">No posts yet.</td></tr>
   @endforelse
  </tbody></table>
 </div>
 <div class="mt-5">{{ $posts->links() }}</div>
</div>
@endsection
