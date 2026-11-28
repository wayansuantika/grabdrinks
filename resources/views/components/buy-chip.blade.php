@props(['buy', 'quiet' => false, 'primary' => false, 'label' => 'Buy'])
{{-- BuyButton: outline, control-sm, radius-md, trailing external-link icon. Store and price sit as text beside it, not inside. --}}
<a {{ $attributes->merge(['class' => 'buy-chip'.($primary ? ' buy-chip--primary' : '').($quiet ? ' buy-chip--quiet' : '')]) }} href="{{ $buy['href'] }}" target="_blank" rel="sponsored nofollow noopener"
   data-gd-outbound="{{ $buy['retailer']['slug'] }}" data-ga-event="buy_click" data-ga="{{ json_encode($buy['ga']) }}">
  <span>{{ $label }}</span><svg class="size-4" aria-hidden="true"><use href="#i-external"/></svg>
  <span class="sr-only"> {{ $buy['product']['name'] }} at {{ $buy['retailer']['name'] }} (opens in a new tab)</span>
</a>
