@props(['steps' => [], 'current' => 0, 'compact' => false])
@if($compact)
<ol {{ $attributes->merge(['class' => 'flex flex-wrap items-center gap-x-2 gap-y-1']) }}>@foreach($steps as $index => $step)<li class="flex items-center gap-1.5"><span class="h-2.5 w-2.5 shrink-0 rounded-full {{ $index <= $current ? 'bg-emas' : 'bg-parchment-deep' }}"></span><span class="text-xs {{ $index <= $current ? 'font-semibold text-soga' : 'text-soga-muted' }}">{{ is_array($step) ? $step['label'] : $step }}</span></li>@if(!$loop->last)<span class="hidden h-px w-4 bg-soga/20 sm:block"></span>@endif @endforeach</ol>
@else
<ol {{ $attributes->merge(['class' => 'space-y-4']) }}>@foreach($steps as $index => $step)<li class="flex gap-3"><span class="mt-1 h-3 w-3 shrink-0 rounded-full {{ $index <= $current ? 'bg-emas' : 'bg-parchment-deep' }}"></span><div><p class="text-sm font-semibold {{ $index <= $current ? 'text-soga' : 'text-soga-muted' }}">{{ is_array($step) ? $step['label'] : $step }}</p>@if(is_array($step) && !empty($step['time']))<p class="text-xs text-soga-muted">{{ $step['time'] }}</p>@endif</div></li>@endforeach</ol>
@endif
