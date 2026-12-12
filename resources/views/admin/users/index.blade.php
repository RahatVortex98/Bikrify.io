@extends('layouts.admin')
@section('title','Users & admins')
@section('content')
<div class="mx-auto max-w-6xl px-5 py-10">
 <div class="flex flex-wrap items-center justify-between gap-4"><h1 class="text-3xl font-semibold text-brand">Users & admins</h1><a href="{{ route('admin.users.create') }}" class="rounded-full bg-spark px-5 py-3 font-medium text-white">Add admin manually</a></div>
 @if(session('ok'))<p role="status" class="mt-4 rounded-xl bg-green-50 p-3 text-green-800">{{ session('ok') }}</p>@endif
 <section aria-labelledby="invite-heading" class="mt-6 rounded-xl border border-slate-200 bg-white p-5">
  <h2 id="invite-heading" class="font-medium text-ink">Invite an admin</h2>
  <p class="text-sm text-slate-500">They get an email with a link to choose their own password. The link lasts {{ \App\Models\AdminInvitation::DAYS }} days.</p>
  <form method="post" action="{{ route('admin.invitations.store') }}" class="mt-4 flex flex-wrap gap-3">@csrf
   <label class="sr-only" for="invite_email">Email address</label>
   <input id="invite_email" type="email" name="invite_email" value="{{ old('invite_email') }}" required maxlength="255" placeholder="name@company.com" class="min-w-0 flex-1 rounded-lg border border-slate-300 px-4 py-2.5">
   <button class="rounded-lg bg-action px-5 py-2.5 text-sm font-medium text-white">Send invitation</button>
  </form>
  @error('invite_email')<p role="alert" class="mt-2 text-sm text-red-700">{{ $message }}</p>@enderror
 </section>

 @if($invitations->isNotEmpty())
  <h2 class="mt-8 font-medium text-ink">Invitations</h2>
  <div class="mt-3 overflow-x-auto"><table class="w-full text-left text-sm">
   <thead><tr><th class="p-3">Email</th><th>Status</th><th>Invited by</th><th>Sent</th><th></th></tr></thead>
   <tbody>@foreach($invitations as $invitation)
    @php($state = $invitation->status())
    <tr class="border-t border-slate-200">
     <td class="p-3 font-medium break-all">{{ $invitation->email }}</td>
     <td class="p-3"><span class="rounded-full px-3 py-1 text-xs font-medium {{ ['Accepted'=>'bg-green-100 text-green-800','Pending'=>'bg-amber-100 text-amber-800','Expired'=>'bg-slate-200 text-slate-700'][$state] }}">{{ $state }}</span></td>
     <td class="p-3">{{ $invitation->inviter?->name ?? '-' }}</td>
     <td class="p-3">{{ $invitation->updated_at->timezone('Asia/Dhaka')->format('j M Y H:i') }}</td>
     <td class="p-3">@unless($invitation->accepted_at)<div class="flex justify-end gap-4">
      <form method="post" action="{{ route('admin.invitations.resend',$invitation) }}">@csrf<button class="text-brand underline">Resend</button></form>
      <form method="post" action="{{ route('admin.invitations.destroy',$invitation) }}" onsubmit="return confirm('Revoke this invitation?')">@csrf @method('DELETE')<button class="text-red-700 underline">Revoke</button></form>
     </div>@endunless</td>
    </tr>
   @endforeach</tbody>
  </table></div>
 @endif

 <h2 class="mt-8 font-medium text-ink">Accounts</h2>
 <div class="mt-3 overflow-x-auto"><table class="w-full text-left text-sm">
  <thead><tr class="border-b border-slate-200"><th class="p-3">Name</th><th class="p-3">Email</th><th class="p-3">Access</th><th class="p-3">Actions</th></tr></thead>
  <tbody>@foreach($users as $user)<tr class="border-b border-slate-200"><td class="p-3">{{ $user->name }}{{ $user->is(auth()->user()) ? ' (you)' : '' }}</td><td class="p-3">{{ $user->email }}</td><td class="p-3">{{ $user->is_admin ? 'Admin' : 'User' }}</td><td class="p-3"><a href="{{ route('admin.users.edit',$user) }}" class="text-brand underline">Edit / change password</a></td></tr>@endforeach</tbody>
 </table></div>
 <div class="mt-6">{{ $users->links() }}</div>
</div>
@endsection
