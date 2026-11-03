@props(['items' => []])
<div {{ $attributes->merge(['class' => 'flex flex-wrap gap-2']) }}>@foreach($items as $item)<x-ui.badge variant="gold">{{ $item }}</x-ui.badge>@endforeach{{ $slot }}</div>
