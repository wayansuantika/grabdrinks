@extends('layouts.app')

@section('content')
@php($cover = $featured[0] ?? null)
<section class="hero relative overflow-hidden" aria-labelledby="hero-title">
  <div class="pointer-events-none absolute inset-x-0 top-0 h-[70%] bg-gradient-to-b from-sand-100 to-paper" aria-hidden="true"></div>
  <div class="relative mx-auto grid max-w-page gap-8 px-4 pb-12 pt-8 md:grid-cols-12 md:items-center md:gap-10 md:px-6 md:pb-20 md:pt-14">
    <div class="md:col-span-6">
      <p class="eyebrow flex items-center gap-2 text-sunset-700"><svg class="size-4" aria-hidden="true"><use href="#i-sun"/></svg>Recipes for Bali evenings</p>
      <h1 id="hero-title" class="mt-4 text-display-xl">Mix something <em class="font-normal text-sunset-600">golden</em> tonight.</h1>
      <p class="mt-5 max-w-lg text-body-lg text-ink-soft">Easy cocktail and mocktail recipes, and every bottle is one tap from a licensed Bali store. Read it in two minutes, have it delivered before sunset.</p>
      <form action="{{ route('search') }}" method="get" role="search" class="mt-7 max-w-lg">
        <label for="hero-q" class="mb-2 block text-sm font-semibold">What do you have in the villa fridge?</label>
        <div class="flex items-center gap-2 rounded-chip border border-line bg-white p-1.5 shadow-card focus-within:border-ink">
          <svg class="ml-3 size-5 shrink-0 text-ink-soft" aria-hidden="true"><use href="#i-search"/></svg>
          <input id="hero-q" name="q" type="search" placeholder="Gin, arak, lime..." class="h-11 min-w-0 flex-1 bg-transparent text-base placeholder:text-ink-soft focus:outline-none">
          <button type="submit" class="btn btn-primary shrink-0">Find drinks</button>
        </div>
      </form>
      <ul class="mt-4 flex flex-wrap gap-2" aria-label="Popular searches">
        <li><a href="{{ route('spirits.show', 'arak') }}" class="filter-chip">Arak</a></li>
        <li><a href="{{ route('spirits.show', 'gin') }}" class="filter-chip">Gin</a></li>
        <li><a href="{{ route('search', ['max_time' => 2]) }}" class="filter-chip">Under 2 minutes</a></li>
        <li><a href="{{ route('occasions.show', 'villa-party') }}" class="filter-chip">Villa party</a></li>
        <li><a href="{{ route('mocktails') }}" class="filter-chip"><svg class="size-4 text-lagoon-700" aria-hidden="true"><use href="#i-leaf"/></svg>Mocktails</a></li>
      </ul>
    </div>
    @if ($cover)
      <article class="cover relative [--glass-x:72%] [--glass-y:34%] [--glass-w:30%] md:col-span-6 md:[--glass-y:30%] md:[--glass-w:36%] lg:col-span-5 lg:col-start-8">
        <div class="relative overflow-hidden rounded-photo shadow-lift">
          <x-photo :image="$cover['image']" :color="$cover['color']" :glass="$cover['glass']" eager class="aspect-[4/3] md:aspect-[4/5]" sizes="(min-width: 768px) 40vw, 100vw" />
          <div class="absolute inset-x-0 bottom-0 z-[4] bg-gradient-to-t from-lava-900/85 via-lava-900/40 to-transparent p-5 pt-16 text-paper md:p-7 md:pt-24">
            <p class="eyebrow text-mango-300">Cover recipe</p>
            <h2 class="mt-2 text-display-sm text-white md:text-[2.25rem] md:leading-tight"><a href="{{ $cover['url'] }}" class="card-link">{{ $cover['title'] }}</a></h2>
            <p class="mt-1.5 max-w-sm text-sm text-paper/90">{{ $cover['description'] }}</p>
          </div>
        </div>
        <div class="absolute -top-4 right-4 z-[5] grid size-20 rotate-6 place-items-center rounded-full bg-mango-400 text-center font-display text-sm font-semibold leading-tight text-ink shadow-card md:-right-4 md:size-24 md:text-base">{{ $cover['prep_minutes'] }} min<br>{{ $cover['difficulty_label'] }}</div>
      </article>
    @endif
  </div>
</section>

@if (count($featured) > 1)
<section class="mx-auto max-w-page px-4 py-10 md:px-6 md:py-16" aria-labelledby="featured-title">
  <div class="flex items-end justify-between gap-4 border-b border-line pb-4">
    <div><p class="eyebrow text-sunset-700">Fresh pours</p><h2 id="featured-title" class="mt-2 text-display-md">Made, tasted, approved</h2></div>
    <a href="{{ route('recipes.index') }}" class="hidden min-h-11 items-center gap-1.5 font-semibold text-sunset-700 hover:underline md:inline-flex">All recipes <svg class="size-5" aria-hidden="true"><use href="#i-arrow-right"/></svg></a>
  </div>
  <div class="mt-8 grid gap-x-6 gap-y-10 sm:grid-cols-2 lg:grid-cols-12">
    <div class="sm:col-span-2 lg:col-span-6"><x-recipe-card :recipe="$featured[1]" size="lg" /></div>
    <div class="grid grid-cols-2 gap-x-4 gap-y-10 sm:col-span-2 sm:gap-x-6 lg:col-span-6">
      @foreach (array_slice($featured, 2, 3) as $r)
        <x-recipe-card :recipe="$r" />
      @endforeach
      @if ($guides)
        <aside class="on-dark flex flex-col justify-between rounded-card bg-lava-900 p-5 text-paper lg:p-6" aria-label="Guide">
          <div><p class="eyebrow text-mango-300">Guide</p><p class="mt-3 font-display text-xl leading-snug lg:text-2xl">{{ $guides[0]['title'] }}</p></div>
          <a href="{{ $guides[0]['url'] }}" class="mt-6 inline-flex min-h-11 items-center gap-2 font-semibold text-mango-300 hover:underline">Read guide <svg class="size-5" aria-hidden="true"><use href="#i-arrow-right"/></svg></a>
        </aside>
      @endif
    </div>
  </div>
  <a href="{{ route('recipes.index') }}" class="btn btn-outline mt-10 w-full md:hidden">See all recipes</a>
</section>
@endif

<section class="bg-sand-100 py-12 md:py-20" aria-labelledby="spirits-title">
  <div class="mx-auto max-w-page px-4 md:px-6">
    <div class="md:flex md:items-end md:justify-between">
      <div><p class="eyebrow text-sunset-700">Start with the bottle</p><h2 id="spirits-title" class="mt-2 text-display-md">Cocktails by spirit</h2></div>
      <p class="mt-3 max-w-sm text-ink-soft md:mt-0">Pick what is already in the cupboard. Every hub links to a featured bottle you can have delivered.</p>
    </div>
    <div class="mt-8 grid grid-cols-2 gap-3 sm:grid-cols-4 md:gap-5">
      @foreach ($spirits as $s)
        @php($st = \App\Support\SpiritStyle::for($s['slug']))
        <a href="{{ $s['url'] }}" class="spirit-tile group relative flex aspect-square flex-col overflow-hidden rounded-card p-4 transition hover:-translate-y-0.5 hover:shadow-lift md:aspect-[4/5] md:p-5" style="background:{{ $st['bg'] }};--liquid:{{ $st['liquid'] }};--garnish:{{ $st['garnish'] }}">
          <span class="relative z-[1] font-display text-2xl font-semibold md:text-[1.75rem]">{{ $s['name'] }}</span>
          <span class="relative z-[1] mt-0.5 text-xs font-bold text-ink-soft">{{ $s['count'] }} {{ Str::plural('recipe', $s['count']) }}</span>
          <span class="relative z-[1] mt-auto hidden max-w-[52%] text-sm leading-snug text-ink-soft md:block">{{ $st['tagline'] }}</span>
          <svg class="absolute -bottom-3 -right-3 h-[70%] w-auto transition duration-500 group-hover:-translate-y-1 group-hover:rotate-[-3deg]" viewBox="0 0 120 160" aria-hidden="true"><use href="#g-{{ $st['glass'] }}"/></svg>
        </a>
      @endforeach
    </div>
  </div>
</section>

@if ($occasions)
<section class="mx-auto max-w-page px-4 py-12 md:px-6 md:py-20" aria-labelledby="occasions-title">
  <p class="eyebrow text-sunset-700">For the moment</p>
  <h2 id="occasions-title" class="mt-2 max-w-xl text-display-md">Drinks for the way Bali actually spends an evening</h2>
  @php($occColors = ['sunset' => '#EA580C', 'villa-party' => '#9F1239', 'brunch' => '#CA8A04', 'date-night' => '#44403C'])
  <div class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-4 lg:gap-5">
    @foreach ($occasions as $o)
      <a href="{{ $o['url'] }}" class="occasion-tile group relative block overflow-hidden rounded-photo [--glass-x:76%] [--glass-w:26%] [--glass-y:30%]">
        <x-photo :color="$occColors[$o['slug']] ?? '#C2410C'" glass="wine" class="aspect-[4/5] transition duration-700 group-hover:scale-[1.03]" />
        <span class="absolute inset-x-0 bottom-0 z-[4] bg-gradient-to-t from-lava-900/85 to-transparent p-5 pt-16 text-white">
          <span class="block font-display text-[1.75rem] leading-tight">{{ $o['name'] }}</span>
          <span class="mt-1 block text-sm text-white/90">{{ $o['intro'] }}</span>
        </span>
      </a>
    @endforeach
  </div>
</section>
@endif

@if ($mocktails)
<section class="on-dark relative overflow-hidden bg-lagoon-900 py-12 text-paper md:py-20" aria-labelledby="mock-title">
  <div class="pointer-events-none absolute -left-32 -top-40 size-[28rem] rounded-full bg-lagoon-500/25" aria-hidden="true"></div>
  <div class="relative mx-auto max-w-page px-4 md:px-6">
    <div class="md:flex md:items-end md:justify-between">
      <div>
        <p class="eyebrow flex items-center gap-2 text-mango-300"><svg class="size-4" aria-hidden="true"><use href="#i-leaf"/></svg>Zero proof</p>
        <h2 id="mock-title" class="mt-2 max-w-lg text-display-md text-white">Mocktails worth <em class="font-normal">staying in</em> for</h2>
      </div>
      <a href="{{ route('mocktails') }}" class="mt-4 inline-flex min-h-11 items-center gap-1.5 font-semibold text-mango-300 hover:underline md:mt-0">All mocktails <svg class="size-5" aria-hidden="true"><use href="#i-arrow-right"/></svg></a>
    </div>
    <div class="mt-8 grid grid-cols-2 gap-x-4 gap-y-10 md:grid-cols-3 md:gap-x-6">
      @foreach ($mocktails as $i => $r)
        <x-recipe-card :recipe="$r" dark @class(['hidden md:block' => $i === 2]) />
      @endforeach
    </div>
  </div>
</section>
@endif

<div class="mt-16 md:mt-24">@include('partials.newsletter', ['placement' => 'home'])</div>
@endsection
