@extends('layouts.app')

@section('content')
<header class="mx-auto max-w-page px-4 pt-3 md:px-6 lg:px-8">
  <x-breadcrumbs :items="$breadcrumbs" />
  <p class="eyebrow mt-4 text-sunset-700">{{ $ingredient['type_label'] }}</p>
  <h1 class="mt-3 max-w-3xl font-display text-display-lg font-extrabold">What can I make with {{ $heading }}?</h1>
  @if ($ingredient['description'])<p class="mt-4 max-w-2xl text-body-lg text-ink-soft">{{ $ingredient['description'] }}</p>@endif
</header>

@if ($products)
<section class="mx-auto mt-6 max-w-page px-4 md:px-6 lg:px-8" aria-labelledby="buy-title">
  <div class="flex flex-wrap items-end justify-between gap-3">
    <div><p class="eyebrow text-sunset-700">Where to buy in Bali</p><h2 id="buy-title" class="mt-2 font-display text-heading font-bold">Bottles and prices</h2></div>
    <p class="text-xs text-ink-soft">We may earn from links on this page. <a href="{{ url('/disclosure') }}" class="link">How it works</a></p>
  </div>
  <div class="mt-6 space-y-6">
    @foreach ($products as $p)
      <article class="overflow-hidden rounded-md border border-line bg-sand-50">
        <div class="flex items-center gap-4 p-4 sm:p-5">
          <div class="grid size-20 shrink-0 place-items-center overflow-hidden rounded-sm bg-white">
            @if ($p['image'])<img src="{{ $p['image']['src'] }}" width="80" height="80" alt="" loading="lazy" decoding="async" class="size-full object-contain p-1">@endif
          </div>
          <div class="min-w-0">
            <h3 class="font-display text-xl font-semibold leading-snug">{{ $p['name'] }}</h3>
            <p class="text-sm text-ink-soft">{{ collect([$p['size_ml'] ? $p['size_ml'].' ml' : null, $p['abv'] ? rtrim(rtrim(number_format($p['abv'], 1), '0'), '.').'% ABV' : null])->filter()->implode(' · ') }}</p>
          </div>
        </div>
        <table class="w-full border-t border-line text-left max-sm:block">
          <caption class="sr-only">{{ $p['name'] }} prices in Bali, cheapest first</caption>
          <thead class="bg-sand-100 text-xs font-bold uppercase tracking-wider text-ink-soft max-sm:sr-only">
            <tr><th scope="col" class="py-3 pl-5">Store</th><th scope="col" class="py-3">Stock</th><th scope="col" class="py-3 text-right">Price</th><th scope="col" class="py-3 pr-5"><span class="sr-only">Buy</span></th></tr>
          </thead>
          <tbody class="divide-y divide-line bg-white max-sm:block">
            @foreach ($p['offers'] as $i => $o)
              <tr class="max-sm:grid max-sm:grid-cols-[1fr_auto] max-sm:items-center max-sm:gap-x-3 max-sm:gap-y-2 max-sm:p-4">
                <th scope="row" class="py-4 pl-5 font-semibold max-sm:p-0">{{ $o['retailer']['name'] }} @if ($i === 0 && count($p['offers']) > 1)<span class="tag ml-1 bg-success-100 align-middle text-success-700">Best price</span>@endif</th>
                <td class="py-4 text-sm max-sm:col-start-1 max-sm:row-start-2 max-sm:p-0"><span class="inline-flex items-center gap-1.5 font-semibold text-success-700"><svg class="size-4" aria-hidden="true"><use href="#i-check"/></svg>In stock</span></td>
                <td class="py-4 text-right font-display text-lg font-semibold tabular-nums max-sm:col-start-2 max-sm:row-start-1 max-sm:p-0">{{ $o['price_label'] ?? '' }}</td>
                <td class="py-4 pl-3 pr-5 text-right max-sm:col-start-2 max-sm:row-start-2 max-sm:p-0"><x-buy-chip :buy="$o" :quiet="$i > 0" /></td>
              </tr>
            @endforeach
            @foreach ($p['out_of_stock_retailers'] as $name)
              <tr class="text-ink-soft max-sm:flex max-sm:justify-between max-sm:p-4"><th scope="row" class="py-4 pl-5 font-semibold max-sm:p-0">{{ $name }}</th><td class="py-4 text-sm max-sm:p-0" colspan="3">Out of stock</td></tr>
            @endforeach
            @if (! $p['offers'] && ! $p['out_of_stock_retailers'])
              <tr><td class="px-5 py-4 text-sm text-ink-soft" colspan="4">No store stocks this bottle online yet.</td></tr>
            @endif
          </tbody>
        </table>
      </article>
    @endforeach
  </div>
</section>
@elseif (! $ingredient['is_buyable'])
  <p class="mx-auto mt-8 max-w-page px-4 text-ink-soft md:px-6">Pick this up fresh at any market or supermarket.</p>
@endif

<section class="mx-auto mt-6 max-w-page px-4 md:px-6 lg:px-8" aria-labelledby="make-title">
  <div class="border-b border-line pb-4"><p class="eyebrow text-sunset-700">Recipes</p><h2 id="make-title" class="mt-2 font-display text-heading font-bold">Drinks made with {{ strtolower($ingredient['name']) }}</h2></div>
  <div class="mt-8">@include('partials.recipe-grid', ['recipes' => $recipes, 'empty' => 'No recipes use this yet.'])</div>
</section>

@if ($substitutes)
  <section class="mx-auto mt-12 max-w-page px-4 md:px-6 lg:px-8">
    <h2 class="eyebrow text-sunset-700">Good substitutes</h2>
    <ul class="mt-3 flex flex-wrap gap-2">@foreach ($substitutes as $s)<li><a href="{{ $s['url'] }}" class="filter-chip">{{ $s['name'] }}</a></li>@endforeach</ul>
  </section>
@endif
<div class="mt-12">@include('partials.newsletter', ['placement' => 'ingredient'])</div>
@endsection
