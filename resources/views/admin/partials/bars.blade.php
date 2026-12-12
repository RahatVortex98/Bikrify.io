{{-- Ranked or staged horizontal bars. Expects $title, $note, $data [label, value] and $empty. --}}
@php($max = max(1, ...[0, ...array_column($data, 'value')]))
<section class="rounded-xl border border-slate-200 bg-white p-5">
 <h2 class="font-medium text-ink">{{ $title }}</h2>
 <p class="text-xs text-slate-500">{{ $note }}</p>
 @if(array_sum(array_column($data, 'value')) === 0)
  <p class="mt-4 rounded-lg bg-slate-50 px-4 py-8 text-center text-sm text-slate-500">{{ $empty }}</p>
 @else
  <ul class="mt-4 grid gap-3 text-sm">
   @foreach($data as $row)
    <li>
     <div class="flex justify-between gap-3"><span class="min-w-0 truncate">{{ $row['label'] }}</span><span class="text-slate-600">{{ number_format($row['value']) }}</span></div>
     <div class="mt-1 h-2 rounded-r bg-slate-100"><div class="h-2 rounded-r bg-brand" style="width: {{ round($row['value'] / $max * 100, 2) }}%"></div></div>
    </li>
   @endforeach
  </ul>
 @endif
</section>
