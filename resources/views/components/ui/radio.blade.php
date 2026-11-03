@props(['label' => null, 'name' => null, 'value' => null])
<label class="inline-flex items-center gap-2 text-sm"><input type="radio" name="{{ $name }}" value="{{ $value }}" {{ $attributes->merge(['class' => 'h-4 w-4 accent-soga']) }}><span>{{ $label ?? $slot }}</span></label>
