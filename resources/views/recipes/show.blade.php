@extends('layouts.app', ['pageview' => ['event' => 'recipe_view', 'params' => $ga]])

@section('content')
<article class="recipe" x-data="recipePage({{ $meta['servings'] }}, @js($recipe->title.' recipe'))" data-recipe="{{ $recipe->slug }}">

  {{-- 1. Hero --}}
  <header class="recipe-hero mx-auto max-w-page px-4 pt-3 md:px-6 md:pt-6">
    <x-breadcrumbs :items="$breadcrumbs" />

    <div class="mt-2 grid gap-6 lg:mt-4 lg:grid-cols-12 lg:items-end lg:gap-12">
      <div class="relative lg:col-span-7">
        <x-photo :image="$hero" :color="$color" :glass="$recipe->glass" eager sizes="(min-width: 1024px) 58vw, 100vw"
          class="aspect-[4/3] rounded-photo lg:aspect-[5/4] [--glass-w:34%]" />
      </div>
      <div class="lg:col-span-5 lg:pb-2">
        <p class="eyebrow {{ $recipe->is_mocktail ? 'text-lagoon-700' : 'text-sunset-700' }}">
          {{ collect([$recipe->is_mocktail ? 'Mocktail' : ($spirit ? $spirit['name'].' cocktail' : 'Cocktail'), $meta['method']])->filter()->implode(' · ') }}
        </p>
        <h1 class="mt-3 text-display-lg">{{ $recipe->title }}</h1>
        @if ($recipe->seo_hook)<p class="mt-1 font-display text-2xl italic {{ $recipe->is_mocktail ? 'text-lagoon-700' : 'text-sunset-600' }}">{{ $recipe->seo_hook }}.</p>@endif
        <p class="mt-4 text-body-lg text-ink-soft">{{ $recipe->intro ?: $recipe->description }}</p>

        <dl class="mt-6 grid grid-cols-3 divide-x divide-line rounded-card border border-line bg-sand-50 text-center">
          <div class="px-2 py-3.5">
            <dt class="flex items-center justify-center gap-1.5 text-xs font-bold uppercase tracking-wider text-ink-soft"><svg class="size-4" aria-hidden="true"><use href="#i-clock"/></svg>Time</dt>
            <dd class="mt-1 font-display text-xl font-semibold">{{ $meta['prep'] }}</dd>
          </div>
          <div class="px-2 py-3.5">
            <dt class="flex items-center justify-center gap-1.5 text-xs font-bold uppercase tracking-wider text-ink-soft"><svg class="size-4" aria-hidden="true"><use href="#i-gauge"/></svg>Level</dt>
            <dd class="mt-1 font-display text-xl font-semibold">{{ $meta['difficulty'] }}</dd>
          </div>
          <div class="px-2 py-3.5">
            <dt class="flex items-center justify-center gap-1.5 text-xs font-bold uppercase tracking-wider text-ink-soft"><svg class="size-4" aria-hidden="true"><use href="#i-users"/></svg>Serves</dt>
            <dd class="mt-1 font-display text-xl font-semibold" x-text="servings">{{ $meta['servings'] }}</dd>
          </div>
        </dl>

        <div class="mt-4 flex flex-wrap items-center gap-2">
          <a href="#ingredients" class="btn btn-primary">Get the recipe <svg class="size-5 rotate-90" aria-hidden="true"><use href="#i-arrow-right"/></svg></a>
          <button type="button" class="btn btn-outline px-3 sm:px-5" @click="print()"><svg class="size-5" aria-hidden="true"><use href="#i-print"/></svg><span class="sr-only sm:not-sr-only">Print</span></button>
          <button type="button" class="btn btn-outline px-3 sm:px-5" @click="share()"><svg class="size-5" aria-hidden="true"><use href="#i-share"/></svg><span class="sr-only sm:not-sr-only" x-text="shared ? 'Link copied' : 'Share'">Share</span></button>
        </div>
      </div>
    </div>
  </header>

  {{-- 2. Recipe body --}}
  <div class="recipe-body mx-auto mt-10 grid max-w-page gap-10 px-4 md:mt-14 md:px-6 lg:grid-cols-12 lg:gap-12">

    <aside class="lg:col-span-5">
      <section id="ingredients" x-ref="list" class="ingredients-card rounded-card border border-line bg-sand-50 p-4 shadow-card sm:p-6 md:p-7" aria-labelledby="ing-title">
        <div class="flex flex-wrap items-center justify-between gap-3">
          <h2 id="ing-title" class="text-display-sm md:text-[1.875rem]">Ingredients</h2>
          <div class="inline-flex rounded-chip border border-line bg-paper p-1 text-sm font-bold" role="group" aria-label="Units">
            <button type="button" class="min-h-11 rounded-chip px-4" :class="unit === 'ml' ? 'bg-ink text-paper' : 'text-ink-soft'" :aria-pressed="unit === 'ml'" @click="unit = 'ml'">ml</button>
            <button type="button" class="min-h-11 rounded-chip px-4" :class="unit === 'oz' ? 'bg-ink text-paper' : 'text-ink-soft'" :aria-pressed="unit === 'oz'" @click="unit = 'oz'">oz</button>
          </div>
        </div>

        <div class="mt-4 flex items-center justify-between rounded-sm bg-paper px-3 py-2">
          <span id="servings-label" class="flex items-center gap-2 font-semibold"><svg class="size-5 text-ink-soft" aria-hidden="true"><use href="#i-users"/></svg>Servings</span>
          <div class="flex items-center gap-1" role="group" aria-labelledby="servings-label">
            <button type="button" class="icon-btn border border-line bg-white disabled:opacity-40" @click="servings > 1 && servings--" :disabled="servings <= 1" aria-label="Fewer servings"><svg class="size-5" aria-hidden="true"><use href="#i-minus"/></svg></button>
            <output class="w-10 text-center font-display text-2xl font-semibold tabular-nums" aria-live="polite" x-text="servings">{{ $meta['servings'] }}</output>
            <button type="button" class="icon-btn border border-line bg-white disabled:opacity-40" @click="servings < 48 && servings++" :disabled="servings >= 48" aria-label="More servings"><svg class="size-5" aria-hidden="true"><use href="#i-plus"/></svg></button>
          </div>
        </div>

        @if ($hasBuyable)
          <p class="affiliate-note mt-5 flex items-start gap-2 text-xs text-ink-soft">
            <svg class="mt-px size-4 shrink-0" aria-hidden="true"><use href="#i-info"/></svg>
            <span>We may earn from links on this page. It never changes your price. <a href="{{ url('/disclosure') }}" class="link">How it works</a></span>
          </p>
        @endif

        <ul class="mt-2 divide-y divide-line border-y border-line" role="list">
          @foreach ($lines as $line)
            <li class="ingredient-line grid grid-cols-[4.25rem_1fr] gap-x-3 py-4 sm:grid-cols-[5rem_1fr]">
              <span class="font-display text-lg font-semibold tabular-nums leading-7"
                @if ($line['scalable']) x-text="amt({{ $line['amount'] }}, @js($line['unit']))" @endif>{{ $line['display_amount'] }}</span>
              <div class="min-w-0">
                <p class="font-semibold leading-7">
                  @if ($line['ingredient_url'])<a href="{{ $line['ingredient_url'] }}" class="hover:underline">{{ $line['name'] }}</a>@else{{ $line['name'] }}@endif
                  @if ($line['is_optional'])<span class="tag ml-1 bg-sand-200 align-middle text-ink-soft">Optional</span>@endif
                </p>
                @if ($line['note'] || $line['buy'])
                  <p class="text-sm text-ink-soft">{{ collect([$line['note'], $line['buy'] ? $line['product_name'].' · '.$line['buy']['retailer']['name'] : null])->filter()->implode(' · ') }}</p>
                @endif
                @if ($line['buy'])
                  <div class="mt-2.5 flex flex-wrap items-center gap-x-1.5 gap-y-1" x-data="{ open: false }">
                    <x-buy-chip :buy="$line['buy']" />
                    @if (count($line['more_stores']))
                      <button type="button" class="inline-flex min-h-11 items-center gap-1 rounded-chip px-2 text-sm font-semibold text-ink-soft hover:bg-sand-100 hover:text-ink" @click="open = !open" :aria-expanded="open" aria-controls="stores-{{ $line['id'] }}">+{{ count($line['more_stores']) }} {{ Str::plural('store', count($line['more_stores'])) }} <svg class="size-4 transition" :class="open && 'rotate-180'" aria-hidden="true"><use href="#i-chevron-down"/></svg></button>
                      <ul id="stores-{{ $line['id'] }}" class="more-stores mt-1 w-full overflow-hidden rounded-sm border border-line bg-paper" x-show="open" x-cloak>
                        @foreach ($line['more_stores'] as $store)
                          <li class="flex items-center justify-between gap-3 border-t border-line px-3 py-2 first:border-t-0"><span class="text-sm font-semibold">{{ $store['retailer']['name'] }}</span><x-buy-chip :buy="$store" quiet /></li>
                        @endforeach
                      </ul>
                    @endif
                  </div>
                @endif
              </div>
            </li>
          @endforeach
        </ul>

        @if ($buyAll)
          <x-buy-all :buy-all="$buyAll" class="mt-5" />
        @endif

        @if ($meta['glass'])
          <p class="mt-5 border-t border-line pt-4 text-sm text-ink-soft"><span class="font-semibold text-ink">Glass:</span> {{ $meta['glass'] }}@if ($recipe->garnish) <span class="mx-1" aria-hidden="true">&middot;</span><span class="font-semibold text-ink">Garnish:</span> {{ $recipe->garnish }}@endif</p>
        @endif
      </section>
    </aside>

    <div class="lg:col-span-7">
      <section class="steps" aria-labelledby="steps-title">
        <p class="eyebrow text-sunset-700">Method</p>
        <h2 id="steps-title" class="mt-2 text-display-md">How to make {{ Str::startsWith($recipe->title, ['A ', 'The ']) ? $recipe->title : (preg_match('/^[AEIOU]/i', $recipe->title) ? 'an ' : 'a ').$recipe->title }}</h2>
        <ol class="mt-6 space-y-6" role="list">
          @foreach ($steps as $i => $step)
            <li class="grid grid-cols-[3rem_1fr] gap-4 {{ $loop->last ? '' : 'border-b border-line pb-6' }}">
              <span class="font-display text-[2.75rem] font-medium italic leading-none text-sunset-600" aria-hidden="true">{{ $i + 1 }}</span>
              <p class="pt-1.5 text-body-lg">{{ $step }}</p>
            </li>
          @endforeach
        </ol>
      </section>

      @if ($recipe->garnish || $tips)
        <section class="garnish-tips mt-12 grid gap-4 sm:grid-cols-2" aria-labelledby="tips-title">
          <h2 id="tips-title" class="sr-only">Garnish and tips</h2>
          @if ($recipe->garnish)
            <div class="rounded-card bg-sunset-50 p-6">
              <p class="eyebrow text-sunset-700">Garnish</p>
              <p class="mt-3 font-display text-xl leading-snug">{{ $recipe->garnish }}</p>
            </div>
          @endif
          @if ($tips)
            <div class="rounded-card border border-line p-6 {{ $recipe->garnish ? '' : 'sm:col-span-2' }}">
              <p class="eyebrow text-sunset-700">Bartender tips</p>
              <ul class="mt-3 space-y-3 text-[0.9375rem]" role="list">
                @foreach ($tips as $tip)
                  <li class="flex gap-2.5"><svg class="mt-0.5 size-5 shrink-0 text-sunset-600" aria-hidden="true"><use href="#i-check"/></svg>{{ $tip }}</li>
                @endforeach
              </ul>
            </div>
          @endif
        </section>
      @endif
    </div>

    @if ($variations)
      <section class="variations lg:col-span-12" aria-labelledby="var-title">
        <p class="eyebrow text-sunset-700">Variations</p>
        <h2 id="var-title" class="mt-2 text-display-md">Swap one bottle, get a new drink</h2>
        <ul class="mt-6 grid gap-3 sm:grid-cols-2 lg:grid-cols-4" role="list">
          @foreach ($variations as $v)
            <li class="relative rounded-card border border-line bg-sand-50 p-4 {{ $v['url'] ? 'hover:border-ink-soft hover:shadow-card' : '' }}">
              <h3 class="font-display text-lg font-semibold">@if ($v['url'])<a href="{{ $v['url'] }}" class="card-link">{{ $v['name'] }}</a>@else{{ $v['name'] }}@endif</h3>
              <p class="mt-1 text-sm text-ink-soft">{{ $v['text'] }}</p>
            </li>
          @endforeach
        </ul>
      </section>
    @endif
  </div>

  @if ($related)
    <section class="related mx-auto mt-16 max-w-page px-4 md:mt-24 md:px-6" aria-labelledby="rel-title">
      <div class="flex items-end justify-between gap-4 border-b border-line pb-4">
        <div><p class="eyebrow text-sunset-700">If you like this</p><h2 id="rel-title" class="mt-2 text-display-md">Related recipes</h2></div>
        @if ($spirit)
          <a href="{{ $spirit['url'] }}" class="inline-flex min-h-11 shrink-0 items-center gap-1.5 font-semibold text-sunset-700 hover:underline">All {{ strtolower($spirit['name']) }} cocktails <svg class="size-5" aria-hidden="true"><use href="#i-arrow-right"/></svg></a>
        @endif
      </div>
      <div class="mt-8 grid grid-cols-2 gap-x-4 gap-y-10 md:grid-cols-3 md:gap-x-6">
        @foreach ($related as $i => $r)
          <x-recipe-card :recipe="$r" @class(['hidden md:block' => $i === 2]) />
        @endforeach
      </div>
    </section>
  @endif

  @if ($faq)
    <section class="faq-section mx-auto mt-16 max-w-page px-4 md:mt-24 md:px-6" aria-labelledby="faq-title">
      <div class="grid gap-6 lg:grid-cols-12 lg:gap-12">
        <div class="lg:col-span-4"><p class="eyebrow text-sunset-700">Questions</p><h2 id="faq-title" class="mt-2 text-display-md">{{ $recipe->title }} FAQ</h2></div>
        <div class="divide-y divide-line border-y border-line lg:col-span-8">
          @foreach ($faq as $f)
            <details class="faq group py-1" @if($loop->first) open @endif>
              <summary class="flex min-h-14 items-center justify-between gap-4 py-3 font-display text-xl font-medium">{{ $f['question'] }}<span class="faq-icon grid size-9 shrink-0 place-items-center rounded-full border border-line transition"><svg class="size-4" aria-hidden="true"><use href="#i-plus"/></svg></span></summary>
              <div class="prose-gd pb-5 pr-12 text-ink-soft"><p>{{ $f['answer'] }}</p></div>
            </details>
          @endforeach
        </div>
      </div>
    </section>
  @endif

  {{-- Sticky mobile bar: appears once the ingredient list has scrolled above the viewport --}}
  <div class="sticky-buy-bar fixed inset-x-0 bottom-0 z-30 border-t border-line bg-paper px-4 pb-[max(0.75rem,env(safe-area-inset-bottom))] pt-3 shadow-bar lg:hidden"
       x-show="showBar" x-cloak
       x-transition:enter="transition duration-300 ease-out" x-transition:enter-start="translate-y-full" x-transition:leave="transition duration-200" x-transition:leave-end="translate-y-full">
    <div class="mx-auto flex max-w-xl items-center gap-3">
      <a href="#ingredients" class="min-w-0 flex-1 rounded-sm">
        @if ($buyAll)
          <span class="block truncate text-xs font-semibold text-ink-soft">{{ $buyAll['matched'] }} {{ Str::plural('bottle', $buyAll['matched']) }} &middot; {{ $buyAll['retailer_name'] }}</span>
          <span class="block font-display text-lg font-semibold tabular-nums">{{ $buyAll['total_label'] }}</span>
        @else
          <span class="block font-display text-lg font-semibold">{{ $recipe->title }}</span>
        @endif
      </a>
      <a href="{{ $stickyBar['href'] }}" class="btn btn-primary shrink-0"
         @if ($stickyBar['is_buy']) target="_blank" rel="sponsored nofollow noopener" data-ga-event="buy_all_click" data-ga="{{ json_encode($stickyBar['ga']) }}" @endif>
        <svg class="size-5" aria-hidden="true"><use href="#i-bag"/></svg>{{ $stickyBar['label'] }}@if ($stickyBar['is_buy'])<span class="sr-only"> (opens {{ $buyAll['retailer_name'] }} in a new tab)</span>@endif
      </a>
    </div>
  </div>
</article>

<div class="mt-16 md:mt-24">@include('partials.newsletter', ['placement' => 'recipe'])</div>
@endsection
