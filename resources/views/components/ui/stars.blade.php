@props(['rating' => 5, 'max' => 5])
<div {{ $attributes->merge(['class' => 'inline-flex gap-0.5 text-emas']) }} aria-label="Rating {{ $rating }} dari {{ $max }}">@for($i = 1; $i <= $max; $i++)<span>{{ $i <= $rating ? '★' : '☆' }}</span>@endfor</div>
