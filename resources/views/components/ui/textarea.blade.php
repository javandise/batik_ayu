@props(['label' => null, 'name' => null])
<label class="block space-y-2"><span class="text-sm font-semibold text-soga">{{ $label ?? $name }}</span><textarea name="{{ $name }}" {{ $attributes->merge(['class' => 'input-heritage']) }}>{{ $slot }}</textarea></label>
