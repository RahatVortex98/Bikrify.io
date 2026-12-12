@extends('layouts.app')
@section('title',$t.' | Bikrify')
@section('desc',\Illuminate\Support\Str::limit(strip_tags($b),150,''))
@if($noindex ?? false) @section('robots','noindex, follow') @endif
@section('content')
<div class="wrap section max-w-3xl">
 <x-breadcrumbs :trail="[$t => url()->current()]"/>
 <h1 class="h-display mt-5">{{ $t }}</h1><p class="lede">{{ $b }}</p><a href="{{ route('contact') }}" class="btn btn-primary mt-8">Talk to us</a>
</div>
@endsection
