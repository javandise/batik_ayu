@props(['label' => null, 'name' => null, 'options' => []])
<label class="block space-y-2"><span class="text-sm font-semibold text-soga">{{ $label ?? $name }}</span><select name="{{ $name }}" {{ $attributes->merge(['class' => 'input-heritage']) }}>{{ $slot }}@foreach($options as $value => $text)<option value="{{ $value }}">{{ $text }}</option>@endforeach</select></label>
