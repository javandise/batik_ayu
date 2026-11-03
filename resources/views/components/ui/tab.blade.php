@props(['id', 'label'])
<div><button type="button" @click="active='{{ $id }}'" :class="active === '{{ $id }}' ? 'border-soga text-soga' : 'border-transparent text-soga-muted'" class="border-b-2 px-4 py-2 text-sm font-semibold">{{ $label }}</button><div x-cloak x-show="active === '{{ $id }}'" x-transition class="pt-5">{{ $slot }}</div></div>
