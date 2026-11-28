@props(['product', 'headline' => null, 'showAll' => false])
<article {{ $attributes->merge(['class' => 'product-card flex gap-4 rounded-card border border-line bg-sand-50 p-4 sm:p-5']) }}>
  <div class="grid size-24 shrink-0 place-items-center overflow-hidden rounded-sm bg-white sm:size-28">
    @if ($product['image'])
      <img src="{{ $product['image']['src'] }}" @if($product['image']['srcset']) srcset="{{ $product['image']['srcset'] }}" sizes="112px" @endif width="112" height="112" alt="{{ $product['name'] }}" loading="lazy" decoding="async" class="size-full object-contain p-1">
    @else
      <svg class="h-3/4 w-auto" viewBox="0 0 120 160" aria-hidden="true" style="--liquid:#E2D3BE;--garnish:#B8431F"><use href="#g-bottle"/></svg>
    @endif
  </div>
  <div class="min-w-0 flex-1">
    @if ($headline)<p class="eyebrow text-sunset-700">{{ $headline }}</p>@endif
    <h3 class="mt-1 font-display text-xl font-semibold leading-snug">
      @if ($product['url'])<a href="{{ $product['url'] }}" class="hover:underline">{{ $product['name'] }}</a>@else{{ $product['name'] }}@endif
    </h3>
    <p class="mt-0.5 text-sm text-ink-soft">{{ collect([$product['size_ml'] ? $product['size_ml'].' ml' : null, $product['abv'] ? rtrim(rtrim(number_format($product['abv'], 1), '0'), '.').'% ABV' : null])->filter()->implode(' · ') }}</p>
    @if ($product['best'])
      <div class="mt-3 flex flex-wrap items-center gap-2">
        <x-buy-chip :buy="$product['best']" :label="'Buy at '.$product['best']['retailer']['name']" />
      </div>
      @if ($showAll && count($product['offers']) > 1)
        <ul class="mt-3 divide-y divide-line rounded-sm border border-line bg-paper text-sm">
          @foreach (array_slice($product['offers'], 1) as $o)
            <li class="flex items-center justify-between gap-3 px-3 py-2"><span class="font-semibold">{{ $o['retailer']['name'] }}</span><x-buy-chip :buy="$o" quiet /></li>
          @endforeach
        </ul>
      @endif
    @else
      <p class="mt-3 text-sm font-semibold text-ink-soft">Currently out of stock online.</p>
    @endif
  </div>
</article>
