@props(['href' => null, 'variant' => 'primary', 'type' => 'button'])
@php($classes = $variant === 'secondary' ? 'btn-secondary' : ($variant === 'ghost' ? 'inline-flex items-center justify-center gap-2 rounded px-4 py-2 font-semibold text-soga hover:bg-parchment' : 'btn-primary'))
@if($href)<a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>{{ $slot }}</a>@else<button type="{{ $type }}" {{ $attributes->merge(['class' => $classes]) }}>{{ $slot }}</button>@endif
