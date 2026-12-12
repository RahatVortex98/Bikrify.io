<!doctype html>
<html lang="en"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><meta name="robots" content="noindex,nofollow">
<title>Accept invitation | Bikrify Admin</title>
<link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
@vite(['resources/css/app.css'])
</head>
<body class="flex min-h-screen items-center justify-center bg-slate-50 px-5 py-10 font-sans text-slate-700 antialiased">
<main class="w-full max-w-md">
 <a href="{{ route('home') }}" aria-label="Bikrify home" class="mb-8 flex justify-center"><x-logo/></a>
 <div class="rounded-xl border border-slate-200 bg-white p-7 shadow-lg">
 @if($invitation)
  <h1 class="text-2xl font-semibold text-ink">Create your admin account</h1>
  <p class="mt-1 text-sm text-slate-500">Invited as <strong class="break-all text-ink">{{ $invitation->email }}</strong></p>
  @if($errors->any())<ul role="alert" class="mt-4 rounded-lg border border-red-200 bg-red-50 p-3 text-sm text-red-800">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>@endif
  <form method="post" action="{{ route('invitation.accept',$token) }}" class="mt-6 grid gap-4">
   @csrf
   @foreach([['name','Your name','text','name'],['password','Password (at least 12 characters)','password','new-password'],['password_confirmation','Confirm password','password','new-password']] as [$field,$label,$type,$complete])
    <label class="grid gap-1.5 text-sm font-medium text-ink">{{ $label }}<input type="{{ $type }}" name="{{ $field }}" value="{{ $type==='text' ? old($field) : '' }}" required autocomplete="{{ $complete }}" class="w-full rounded-lg border border-slate-300 px-4 py-3 text-base font-normal text-slate-900"></label>
   @endforeach
   <button class="cursor-pointer rounded-lg bg-action px-6 py-3 font-medium text-white hover:bg-orange-800">Create account</button>
  </form>
 @else
  <h1 class="text-2xl font-semibold text-ink">This invitation is not valid</h1>
  <p class="mt-2 text-sm leading-6">It may have expired, been used already or been withdrawn. Ask an admin to send a new one.</p>
  <a href="{{ route('login') }}" class="mt-5 inline-block text-sm text-brand underline">Go to sign in</a>
 @endif
 </div>
</main>
</body></html>
