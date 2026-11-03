@props(['label' => null, 'name' => null, 'type' => 'text'])
<label class="block space-y-2"><span class="text-sm font-semibold text-soga">{{ $label ?? $name }}</span><input type="{{ $type }}" name="{{ $name }}" {{ $attributes->merge(['class' => 'input-heritage']) }}></label>
