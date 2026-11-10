@extends('layouts.admin')
@section('title','Services')
@section('content')
<div class="mx-auto max-w-7xl px-5 py-10">
 <div class="flex flex-wrap items-center justify-between gap-4">
  <div><h1 class="text-3xl font-semibold text-brand">Services</h1><p class="mt-2">Manage public service pages and their content.</p></div>
  <a href="{{ route('admin.services.create') }}" class="rounded-full bg-spark px-5 py-2.5 text-sm font-medium text-white">Add a service</a>
 </div>
 @if(session('ok'))<p role="status" class="mt-5 rounded-xl bg-green-50 p-3 text-sm text-green-800">{{ session('ok') }}</p>@endif
 <div class="mt-6 overflow-x-auto rounded-2xl border border-slate-200">
  <table class="w-full text-left text-sm">
   <thead class="bg-mist text-brand"><tr><th class="p-3">Title</th><th class="p-3">Slug</th><th class="p-3">Status</th><th class="p-3">Sort</th><th class="p-3"></th></tr></thead>
   <tbody>
    @forelse($services as $service)
     <tr class="border-t border-slate-200 align-top">
      <td class="p-3 font-medium">{{ $service->title }}</td>
      <td class="p-3">{{ $service->slug }}</td>
      <td class="p-3">{{ $service->is_published ? 'Published' : 'Draft' }}</td>
      <td class="p-3">{{ $service->sort }}</td>
      <td class="p-3 text-right">
       <div class="flex flex-wrap justify-end gap-3">
        <a class="text-brand underline" href="{{ route('admin.services.edit',$service) }}">Edit</a>
        <a class="text-brand underline" href="{{ route('service',$service) }}" target="_blank" rel="noopener">View</a>
        <form method="post" action="{{ route('admin.services.destroy',$service) }}" onsubmit="return confirm('Delete this service?')">
         @csrf @method('DELETE')
         <button class="text-red-700 underline">Delete</button>
        </form>
       </div>
      </td>
     </tr>
    @empty
     <tr><td class="p-4" colspan="5">No services yet.</td></tr>
    @endforelse
   </tbody>
  </table>
 </div>
 <div class="mt-5">{{ $services->links() }}</div>
</div>
@endsection
