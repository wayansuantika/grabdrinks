@props(['buy', 'quiet' => false, 'label' => 'Buy'])
@php($price = $buy['price_idr'] ? 'Rp'.number_format($buy['price_idr'] / 1000, 0, ',', '.').'k' : null)
<a {{ $attributes->merge(['class' => $quiet ? 'buy-chip buy-chip--quiet' : 'buy-chip']) }} href="{{ $buy['href'] }}" target="_blank" rel="sponsored nofollow noopener"
   data-ga-event="buy_click" data-ga="{{ json_encode($buy['ga']) }}">
  @unless ($quiet)<svg class="size-4" aria-hidden="true"><use href="#i-bag"/></svg>@endunless
  <span>{{ $label }}</span>
  @if ($price)<span class="{{ $quiet ? 'tabular-nums' : 'buy-chip__price' }}">{{ $price }}</span>@endif
  <span class="sr-only"> {{ $buy['product']['name'] }} at {{ $buy['retailer']['name'] }}{{ $buy['price_label'] ? ', '.$buy['price_label'] : '' }} (opens {{ $buy['retailer']['name'] }} in a new tab)</span>
</a>
