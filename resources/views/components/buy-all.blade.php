@props(['buyAll', 'placement' => 'buy_all_button', 'servings' => 1])
<div {{ $attributes->merge(['class' => 'buy-all']) }}>
  <a href="{{ $buyAll['href'] }}" target="_blank" rel="sponsored nofollow noopener"
     data-ga-event="buy_all_click" data-ga="{{ json_encode($buyAll['ga'] + ['placement' => $placement]) }}"
     class="btn btn-primary btn-lg w-full justify-between rounded-card pl-5 pr-3 text-left">
    <span class="flex items-center gap-3"><svg class="size-6 shrink-0" aria-hidden="true"><use href="#i-bag"/></svg><span>Buy all ingredients<span class="block text-sm font-semibold text-white/85">{{ $buyAll['matched'] }} {{ Str::plural('bottle', $buyAll['matched']) }}, one {{ $buyAll['retailer_name'] }} cart</span></span></span>
    @if ($buyAll['total_label'])<span class="shrink-0 whitespace-nowrap rounded-chip bg-white/20 px-3 py-1.5 tabular-nums">{{ $buyAll['total_label'] }}</span>@endif
    <span class="sr-only">(opens {{ $buyAll['retailer_name'] }} in a new tab)</span>
  </a>
  @if ($buyAll['matched'] < $buyAll['lines'])
    <p class="mt-3 flex items-start gap-2 text-xs text-ink-soft"><svg class="size-4 shrink-0" aria-hidden="true"><use href="#i-info"/></svg><span>{{ $buyAll['matched'] }} of {{ $buyAll['lines'] }} items available at {{ $buyAll['retailer_name'] }}. Pick up the rest at any supermarket.</span></p>
  @else
    <p class="mt-3 flex items-start gap-2 text-xs text-ink-soft"><svg class="size-4 shrink-0" aria-hidden="true"><use href="#i-truck"/></svg><span>Opens a ready-filled cart at {{ $buyAll['retailer_name'] }}. Prices are the last we checked and may change at checkout.</span></p>
  @endif
</div>
