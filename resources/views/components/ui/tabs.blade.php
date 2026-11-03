@props(['active' => '0'])
<div x-data="{ active: '{{ $active }}' }" {{ $attributes }}>{{ $slot }}</div>
