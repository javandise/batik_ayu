@props(['variant' => 'default'])
<span {{ $attributes->merge(['class' => 'label-badge '.($variant === 'gold' ? 'border-emas/40 text-soga' : 'border-soga/15 text-soga-muted')]) }}>{{ $slot }}</span>
