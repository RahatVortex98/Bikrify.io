<section id="demo" class="section bg-brand">
 <div class="wrap grid gap-10 md:grid-cols-2">
  <div class="text-white">
   <h2 class="text-3xl font-semibold leading-tight md:text-4xl">See it with your own products.</h2>
   <p class="mt-4 max-w-md text-blue-100">Book a free 5-minute demo. We reply within one business day, no pressure and no confusing tech talk.</p>
  </div>
  <form method="post" action="{{ route('demo') }}" class="grid gap-4 rounded-card bg-white p-6" data-once>
   @csrf
   @if(session('ok'))<p role="status" class="rounded-lg border border-green-300 bg-green-50 p-3 text-sm text-green-900">{{ session('ok') }}</p>@endif
   @if($errors->any())<p role="alert" class="rounded-lg border border-red-300 bg-red-50 p-3 text-sm text-red-800">Please check the highlighted fields and send again.</p>@endif
   <input type="text" name="website" class="hidden" tabindex="-1" autocomplete="off" aria-hidden="true">
   @foreach([['name','Your name','text',true,'name',80],['phone','Phone or WhatsApp','tel',true,'tel',20],['email','Email (optional)','email',false,'email',255],['business','Business name (optional)','text',false,'organization',120]] as [$f,$l,$t,$req,$auto,$max])
    <label class="grid gap-1 text-sm font-medium text-brand">{{ $l }}
     <input type="{{ $t }}" name="{{ $f }}" value="{{ old($f) }}" @required($req) autocomplete="{{ $auto }}" maxlength="{{ $max }}" class="field" @error($f) aria-invalid="true" aria-describedby="{{ $f }}-error" @enderror>
     @error($f)<span id="{{ $f }}-error" class="text-xs font-normal text-red-700">{{ $message }}</span>@enderror
    </label>
   @endforeach
   <label class="grid gap-1 text-sm font-medium text-brand">What do you need?
    <select name="service" class="field">
     @foreach($services as $n)<option @selected(old('service',$s->title??'')==$n->title)>{{ $n->title }}</option>@endforeach
     <option>Not sure yet</option>
    </select>
   </label>
   <button type="submit" class="btn btn-primary">Book my free demo</button>
  </form>
 </div>
</section>
