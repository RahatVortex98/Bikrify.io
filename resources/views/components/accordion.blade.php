{{-- items: list of [question, answer]. single: only one panel open at a time. --}}
@props(['items' => [], 'single' => true, 'id' => 'accordion'])
<div {{ $attributes->class('accordion') }}>
 @foreach($items as [$question, $answer])
  <details @if($single) name="{{ $id }}" @endif>
   <summary>{{ $question }}</summary>
   <div class="accordion-body">{{ $answer }}</div>
  </details>
 @endforeach
</div>
