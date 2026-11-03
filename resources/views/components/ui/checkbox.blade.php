@props(['label' => null, 'name' => null])
<label class="inline-flex items-center gap-2 text-sm"><input type="checkbox" name="{{ $name }}" {{ $attributes->merge(['class' => 'h-4 w-4 accent-soga']) }}><span>{{ $label ?? $slot }}</span></label>
