@props(['name' => 'circle', 'size' => 20])
<span style="width: {{ (int) $size }}px; height: {{ (int) $size }}px;" {{ $attributes->merge(['class' => 'inline-flex items-center justify-center leading-none']) }} aria-hidden="true">{{ $slot ?: match($name) { 'close' => '×', 'check' => '✓', 'chevron-down' => '⌄', 'arrow-right' => '→', default => '•' } }}</span>
