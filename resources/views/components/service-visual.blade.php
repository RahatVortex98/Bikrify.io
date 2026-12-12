{{-- A small picture of the job each service does. All figures are sample data. --}}
@props(['slug'])
@if(str_contains($slug, 'order-management'))
 <figure class="slip">
  <figcaption class="slip-title">One order, start to finish <span class="chip">Sample</span></figcaption>
  <p class="text-sm">Order #1042, 2 items, cash on delivery</p>
  <ol class="track mt-5">
   @foreach([['New','From a Messenger chat',true],['Confirmed','Address and total checked',true],['Packed','Ready for the courier',true],['Dispatched','On the way',false],['Delivered','Cash collected',false]] as [$stage,$note,$done])
    <li @class(['done' => $done]) style="--delay:{{ 150 + $loop->index * 110 }}ms"><span class="font-medium text-brand">{{ $stage }}</span><span class="block text-xs text-slate-600">{{ $note }}</span></li>
   @endforeach
  </ol>
 </figure>
@elseif(str_contains($slug, 'pos-'))
 <figure class="slip">
  <figcaption class="slip-title">Counter receipt <span class="chip">Sample</span></figcaption>
  <table class="w-full text-sm tabular-nums">
   <thead class="sr-only"><tr><th>Item</th><th>Amount in taka</th></tr></thead>
   <tbody>
    @foreach([['Cotton shirt, M × 2','1,300'],['Leather belt × 1','450'],['Socks × 3','270']] as [$item,$amount])
     <tr class="hero-row border-b border-dashed border-slate-300" style="--delay:{{ 150 + $loop->index * 110 }}ms"><td class="py-2.5">{{ $item }}</td><td class="py-2.5 text-right">{{ $amount }}</td></tr>
    @endforeach
    <tr class="text-base font-semibold text-brand"><td class="pt-4">Total</td><td class="pt-4 text-right">2,020</td></tr>
   </tbody>
  </table>
  <p class="mt-5 rounded-lg bg-mist px-4 py-3 text-sm">Stock updated: shirt 18 left, belt 7 left, socks 42 left.</p>
 </figure>
@elseif(str_contains($slug, 'erp'))
 <figure class="slip">
  <figcaption class="slip-title">A purchase request <span class="chip">Sample</span></figcaption>
  <p class="text-sm">40 cartons of packaging for the warehouse</p>
  <ol class="track mt-5">
   @foreach([['Requested','Warehouse team',true],['Reviewed','Manager checks stock',true],['Approved','Purchase order raised',true],['Received','Stock and accounts update',false]] as [$stage,$note,$done])
    <li @class(['done' => $done]) style="--delay:{{ 150 + $loop->index * 110 }}ms"><span class="font-medium text-brand">{{ $stage }}</span><span class="block text-xs text-slate-600">{{ $note }}</span></li>
   @endforeach
  </ol>
 </figure>
@endif
