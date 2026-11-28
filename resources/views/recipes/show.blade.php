@extends('layouts.app', ['pageview' => ['event' => 'recipe_view', 'params' => $ga]])

@php
  $base = max(1, (int) $meta['servings']);
  $servingOptions = $base === 1 ? [1, 2, 4] : array_values(array_unique([max(1, intdiv($base, 2)), $base, $base * 2]));
  $eyebrow = $recipe->is_mocktail ? 'Mocktail' : ($spirit['name'] ?? 'Cocktail');
@endphp

@section('content')
<article class="recipe px-4 pb-6 pt-4 md:pt-8" x-data="recipePage({{ $base }}, @js($recipe->title.' recipe'))" data-recipe="{{ $recipe->slug }}">
  <div class="mx-auto max-w-measure">

    <x-breadcrumbs :items="$breadcrumbs" />

    {{-- 1. Title --}}
    <header class="mt-4">
      <p class="eyebrow text-ink-muted">{{ $eyebrow }}</p>
      <h1 class="mt-3 font-display text-display-lg font-extrabold">{{ $recipe->title }}</h1>
      <p class="mt-4 text-body-lg text-ink">{{ $recipe->intro ?: $recipe->description }}</p>
    </header>

    {{-- 2. Hero photo, 4:3, clipped to radius-md --}}
    <x-photo :image="$hero" :glass="$recipe->glass" eager sizes="(min-width: 712px) 680px, 100vw"
      class="mt-8 aspect-[4/3] rounded-md [--glass-w:22%]" />

    {{-- 3. RecipeMeta: hairlines above, below and between; Time, Servings, Difficulty, Glass --}}
    <dl class="mt-8 grid grid-cols-2 border-y border-border sm:grid-cols-4">
      @foreach ([['clock', 'Time', $meta['prep'], null], ['users', 'Servings', $meta['servings'], 'servings'], ['gauge', 'Difficulty', $meta['difficulty'], null], ['glass', 'Glass', $meta['glass'] ?: '-', null]] as $i => [$icon, $label, $value, $bind])
        <div @class(['flex items-center gap-3 py-4', 'pl-4 border-l border-border' => $i % 2 === 1, 'sm:pl-4 sm:border-l sm:border-border' => $i === 2, 'border-t border-border sm:border-t-0' => $i >= 2])>
          <svg class="size-6 shrink-0 text-green-500" aria-hidden="true"><use href="#i-{{ $icon }}"/></svg>
          <div class="min-w-0">
            <dt class="text-caption text-ink-muted">{{ $label }}</dt>
            <dd class="truncate font-semibold" @if ($bind) x-text="servings" @endif>{{ $value }}</dd>
          </div>
        </div>
      @endforeach
    </dl>

    <div class="mt-6 flex flex-wrap gap-2">
      <button type="button" class="btn btn-ghost btn-sm" @click="print()"><svg class="size-5" aria-hidden="true"><use href="#i-print"/></svg>Print</button>
      <button type="button" class="btn btn-ghost btn-sm" @click="share()"><svg class="size-5" aria-hidden="true"><use href="#i-share"/></svg><span x-text="shared ? 'Link copied' : 'Share'">Share</span></button>
    </div>

    {{-- 4. IngredientList "Ingredients" --}}
    <section id="ingredients" x-ref="list" class="mt-10" aria-labelledby="ing-title" x-data="{ ticked: {} }">
      <div class="flex flex-wrap items-center justify-between gap-4">
        <h2 id="ing-title" class="font-display text-heading font-bold">Ingredients</h2>
        <div class="flex flex-wrap items-center gap-3">
          <div class="flex items-center gap-1.5" role="radiogroup" aria-label="Servings">
            @foreach ($servingOptions as $opt)
              <button type="button" role="radio" class="pill tabular-nums" :aria-checked="servings === {{ $opt }}" aria-checked="{{ $opt === $base ? 'true' : 'false' }}" @click="servings = {{ $opt }}"
                @keydown.arrow-right.prevent="$el.nextElementSibling?.click(); $el.nextElementSibling?.focus()" @keydown.arrow-left.prevent="$el.previousElementSibling?.click(); $el.previousElementSibling?.focus()">{{ $opt }}</button>
            @endforeach
          </div>
          <div class="flex items-center gap-1.5" role="radiogroup" aria-label="Units">
            <button type="button" role="radio" class="pill" :aria-checked="unit === 'ml'" aria-checked="true" @click="unit = 'ml'">ml</button>
            <button type="button" role="radio" class="pill" :aria-checked="unit === 'oz'" aria-checked="false" @click="unit = 'oz'">oz</button>
          </div>
        </div>
      </div>

      @if ($hasBuyable)
        <p class="affiliate-note mt-4 flex items-start gap-2 text-caption text-ink-muted">
          <svg class="mt-px size-4 shrink-0" aria-hidden="true"><use href="#i-info"/></svg>
          <span>We may earn from links on this page. It never changes your price. <a href="{{ url('/disclosure') }}" class="link">How it works</a></span>
        </p>
      @endif

      <ul class="mt-3 divide-y divide-border border-b border-border" role="list">
        @foreach ($lines as $line)
          <li class="ingredient-line flex items-center gap-4 py-4">
            <button type="button" role="checkbox" class="grid size-6 shrink-0 place-items-center rounded-pill border-2 border-border-strong text-on-primary transition-colors"
              :class="ticked[{{ $line['id'] }}] && 'bg-green-700 border-green-700'" :aria-checked="!!ticked[{{ $line['id'] }}]" aria-checked="false"
              @click="ticked[{{ $line['id'] }}] = !ticked[{{ $line['id'] }}]" aria-label="Got {{ $line['name'] }}">
              <svg class="size-4" x-show="ticked[{{ $line['id'] }}]" x-cloak aria-hidden="true"><use href="#i-check"/></svg>
            </button>
            <div class="min-w-0 flex-1" :class="ticked[{{ $line['id'] }}] && 'opacity-60'">
              <p class="text-body-lg">
                @if ($line['display_amount'])<span class="font-semibold tabular-nums" @if ($line['scalable']) x-text="amt({{ $line['amount'] }}, @js($line['unit']))" @endif>{{ $line['display_amount'] }}</span>@endif
                @if ($line['ingredient_url'])<a href="{{ $line['ingredient_url'] }}" class="hover:underline">{{ $line['name'] }}</a>@else{{ $line['name'] }}@endif
                @if ($line['is_optional'])<span class="text-ink-muted">(optional)</span>@endif
              </p>
              @if ($line['note'])<p class="text-caption text-ink-muted">{{ $line['note'] }}</p>@endif
              @if ($line['buy'])
                <p class="text-caption text-ink-muted">{{ $line['product_name'] }} &middot; {{ $line['buy']['retailer']['name'] }}@if ($line['buy']['price_label']) &middot; from {{ $line['buy']['price_label'] }}@endif</p>
              @endif
            </div>
            @if ($line['buy'])
              <x-buy-chip :buy="$line['buy']" class="shrink-0" />
            @endif
          </li>
        @endforeach
      </ul>

      @if ($buyAll)
        <div class="buy-all mt-6">
          <a href="{{ $buyAll['href'] }}" target="_blank" rel="sponsored nofollow noopener" data-gd-outbound="{{ $buyAll['ga']['retailer'] }}"
             data-ga-event="buy_all_click" data-ga="{{ json_encode($buyAll['ga'] + ['placement' => 'buy_all_button']) }}" class="btn btn-primary btn-lg w-full">
            Buy all ingredients at {{ $buyAll['retailer_name'] }}<svg class="size-5" aria-hidden="true"><use href="#i-external"/></svg>
            <span class="sr-only">(opens in a new tab)</span>
          </a>
          <p class="mt-2 text-center text-caption text-ink-muted">
            {{ $buyAll['matched'] }} of {{ $buyAll['lines'] }} {{ Str::plural('item', $buyAll['lines']) }} in one cart @if ($buyAll['total_label'])&middot; from {{ $buyAll['total_label'] }}@endif
            @if ($buyAll['matched'] < $buyAll['lines'])<br>Pick up the rest at any supermarket.@endif
          </p>
        </div>
      @endif
    </section>

    {{-- 6. RecipeSteps "Method" --}}
    <section class="mt-12" aria-labelledby="steps-title">
      <h2 id="steps-title" class="font-display text-heading font-bold">Method</h2>
      <ol class="mt-6 space-y-6" role="list">
        @foreach ($steps as $i => $step)
          <li class="flex gap-4">
            <span class="grid size-8 shrink-0 place-items-center rounded-pill bg-green-700 font-semibold text-on-primary" aria-hidden="true">{{ $i + 1 }}</span>
            <p class="pt-0.5 text-body-lg"><span class="sr-only">Step {{ $i + 1 }}: </span>{{ $step }}</p>
          </li>
        @endforeach
      </ol>
      @foreach ($tips as $tip)
        <div class="mt-6 rounded-md bg-green-100 p-4">
          <p class="eyebrow text-green-800">Tip</p>
          <p class="mt-1 text-ink">{{ $tip }}</p>
        </div>
      @endforeach
    </section>

    {{-- 7. Notes and variations --}}
    @if ($recipe->garnish || $variations)
      <section class="mt-12" aria-labelledby="notes-title">
        <h2 id="notes-title" class="font-display text-heading font-bold">Notes and variations</h2>
        <div class="mt-4 space-y-3">
          @if ($recipe->garnish)<p><span class="font-semibold">Garnish:</span> {{ $recipe->garnish }}.</p>@endif
          @foreach ($variations as $v)
            <p><span class="font-semibold">@if ($v['url'])<a href="{{ $v['url'] }}" class="link">{{ $v['name'] }}</a>@else{{ $v['name'] }}@endif:</span> {{ $v['text'] }}</p>
          @endforeach
        </div>
      </section>
    @endif

    @if ($faq)
      <section class="mt-12" aria-labelledby="faq-title">
        <h2 id="faq-title" class="font-display text-heading font-bold">Questions</h2>
        <div class="mt-4 divide-y divide-border border-y border-border">
          @foreach ($faq as $f)
            <details class="faq group">
              <summary class="flex min-h-14 items-center justify-between gap-4 py-3 font-semibold">{{ $f['question'] }}<span class="faq-icon grid size-8 shrink-0 place-items-center rounded-pill border border-border transition"><svg class="size-4" aria-hidden="true"><use href="#i-plus"/></svg></span></summary>
              <p class="pb-4 pr-12 text-ink-muted">{{ $f['answer'] }}</p>
            </details>
          @endforeach
        </div>
      </section>
    @endif
  </div>

  {{-- 8. More recipes: a row of 3 RecipeCards --}}
  @if ($related)
    <section class="related mx-auto mt-16 max-w-[1040px]" aria-labelledby="rel-title">
      <div class="flex items-end justify-between gap-4">
        <h2 id="rel-title" class="font-display text-heading font-bold">More recipes</h2>
        @if ($spirit)<a href="{{ $spirit['url'] }}" class="link text-sm font-semibold">All {{ strtolower($spirit['name']) }} cocktails</a>@endif
      </div>
      <div class="mt-6 grid gap-6 sm:grid-cols-2 md:grid-cols-3">
        @foreach ($related as $r)<x-recipe-card :recipe="$r" />@endforeach
      </div>
    </section>
  @endif

  {{-- Sticky mobile bar: appears once the ingredient list has scrolled out of view --}}
  <div class="sticky-buy-bar fixed inset-x-0 bottom-0 z-30 border-t border-border bg-surface px-4 pb-[max(0.75rem,env(safe-area-inset-bottom))] pt-3 lg:hidden"
       x-show="showBar" x-cloak x-transition.opacity>
    <div class="mx-auto flex max-w-measure items-center gap-3">
      <a href="#ingredients" class="min-w-0 flex-1">
        <span class="block truncate text-caption text-ink-muted">{{ $recipe->title }}</span>
        <span class="block truncate font-semibold">@if ($buyAll){{ $buyAll['matched'] }} {{ Str::plural('item', $buyAll['matched']) }} at {{ $buyAll['retailer_name'] }}@else Back to ingredients @endif</span>
      </a>
      <a href="{{ $stickyBar['href'] }}" class="btn btn-primary shrink-0"
         @if ($stickyBar['is_buy']) target="_blank" rel="sponsored nofollow noopener" data-gd-outbound="{{ $buyAll['ga']['retailer'] }}" data-ga-event="buy_all_click" data-ga="{{ json_encode($stickyBar['ga']) }}" @endif>
        {{ $stickyBar['label'] }}@if ($stickyBar['is_buy'])<svg class="size-5" aria-hidden="true"><use href="#i-external"/></svg><span class="sr-only"> (opens in a new tab)</span>@endif
      </a>
    </div>
  </div>
</article>

<div class="mt-16">@include('partials.newsletter', ['placement' => 'recipe'])</div>
@endsection
