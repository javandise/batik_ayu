@props(['amount' => 0, 'old' => null])
<div class="flex items-baseline gap-2"><span class="font-semibold text-soga">Rp {{ number_format($amount, 0, ',', '.') }}</span>@if($old)<del class="text-xs text-soga-muted">Rp {{ number_format($old, 0, ',', '.') }}</del>@endif</div>
