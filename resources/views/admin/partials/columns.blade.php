{{-- One-series column chart. Expects $title, $note, $data [label, long, value] and $unit. --}}
@php
 $max = max(1, ...array_column($data, 'value'));
 $peak = array_search(max(array_column($data, 'value')), array_column($data, 'value'));
@endphp
<section class="rounded-xl border border-slate-200 bg-white p-5">
 <h2 class="font-medium text-ink">{{ $title }}</h2>
 <p class="text-xs text-slate-500">{{ $note }}</p>
 @if(array_sum(array_column($data, 'value')) === 0)
  <p class="mt-4 flex h-48 items-center justify-center rounded-lg bg-slate-50 px-4 text-center text-sm text-slate-500">Nothing recorded in the last 6 months.</p>
 @else
  <ol class="mt-4 flex h-48 items-end gap-2 border-b border-slate-200 pt-6">
   @foreach($data as $i => $row)
    <li tabindex="0" class="group relative flex h-full min-w-0 flex-1 items-end justify-center" aria-label="{{ $row['long'] }}: {{ number_format($row['value']) }} {{ $unit }}">
     <div class="relative w-6 rounded-t bg-brand group-hover:bg-ink group-focus:bg-ink" style="height: {{ round($row['value'] / $max * 100, 2) }}%">
      @if($row['value'] && ($i === $peak || $loop->last))
       <span class="absolute bottom-full left-1/2 -translate-x-1/2 pb-1 text-xs text-slate-600 group-hover:invisible group-focus:invisible">{{ number_format($row['value']) }}</span>
      @endif
      <span aria-hidden="true" class="pointer-events-none hidden absolute bottom-full left-1/2 z-10 mb-1 {{ $i === 0 ? 'translate-x-0' : ($loop->last ? '-translate-x-[80%]' : '-translate-x-1/2') }} whitespace-nowrap rounded-md bg-ink px-2 py-1 text-xs text-white group-hover:block group-focus:block">{{ $row['long'] }}: {{ number_format($row['value']) }} {{ $unit }}</span>
     </div>
    </li>
   @endforeach
  </ol>
  <div class="mt-1 flex gap-2 text-xs text-slate-500" aria-hidden="true">@foreach($data as $row)<span class="flex-1 text-center">{{ $row['label'] }}</span>@endforeach</div>
 @endif
</section>
