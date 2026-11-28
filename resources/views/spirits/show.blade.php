@extends('layouts.app')

@section('content')
@php($st = \App\Support\SpiritStyle::for($spirit['slug']))
<header class="hub-hero relative overflow-hidden" style="background:{{ $st['bg'] }}">
  <div class="pointer-events-none absolute -right-40 -top-32 size-[30rem] rounded-full bg-white/40" aria-hidden="true"></div>
  <div class="relative mx-auto max-w-page px-4 pb-10 pt-3 md:px-6 md:pb-14 md:pt-6">
    <x-breadcrumbs :items="$breadcrumbs" />
    <div class="mt-4 grid gap-8 lg:grid-cols-12 lg:items-center lg:gap-12">
      <div class="lg:col-span-7">
        <p class="eyebrow text-ink-soft">Spirit hub &middot; {{ $recipes->total() }} {{ Str::plural('recipe', $recipes->total()) }}</p>
        <h1 class="mt-3 text-display-lg">{{ $spirit['name'] }} cocktails <em class="font-normal text-sunset-700">for hot evenings</em></h1>
        @if ($spirit['intro'])<p class="mt-4 max-w-xl text-body-lg text-ink-soft">{{ $spirit['intro'] }}</p>@endif
      </div>
      @if ($featured && $featured['best'])
        <aside class="featured-bottle lg:col-span-5" aria-labelledby="fb-title">
          <div class="relative flex gap-5 overflow-hidden rounded-card bg-paper p-5 shadow-lift md:p-6">
            <div class="relative grid w-28 shrink-0 place-items-center overflow-hidden rounded-sm bg-white md:w-32" style="--liquid:{{ $st['liquid'] }};--garnish:{{ $st['garnish'] }}">
              @if ($featured['image'])
                <img src="{{ $featured['image']['src'] }}" width="320" height="320" alt="{{ $featured['name'] }} bottle" class="size-full object-contain p-2" loading="lazy" decoding="async">
              @else
                <svg class="mx-auto h-40 w-auto" viewBox="0 0 120 160" aria-hidden="true"><use href="#g-bottle"/></svg>
              @endif
            </div>
            <div class="min-w-0 flex-1">
              <p class="eyebrow text-sunset-700">Featured bottle</p>
              <h2 id="fb-title" class="mt-1.5 font-display text-xl font-semibold leading-snug md:text-2xl">{{ $featured['name'] }}</h2>
              <p class="mt-1 text-sm text-ink-soft">{{ collect([$featured['size_ml'] ? $featured['size_ml'].' ml' : null, $featured['abv'] ? rtrim(rtrim(number_format($featured['abv'], 1), '0'), '.').'% ABV' : null])->filter()->implode(' · ') }}</p>
              <div class="mt-4 flex flex-wrap items-center gap-2"><x-buy-chip :buy="$featured['best']" /></div>
              @if ($featured['url'])<a href="{{ $featured['url'] }}" class="mt-1 inline-flex min-h-11 items-center gap-1 text-sm font-semibold text-sunset-700 hover:underline">What else can I make with it? <svg class="size-4" aria-hidden="true"><use href="#i-chevron-right"/></svg></a>@endif
            </div>
          </div>
          <p class="mt-2 px-1 text-xs text-ink-soft">We may earn from links on this page. <a href="{{ url('/disclosure') }}" class="link">How it works</a></p>
        </aside>
      @endif
    </div>
  </div>
</header>

<section class="mx-auto max-w-page px-4 pt-10 md:px-6 md:pt-14" aria-labelledby="results-title">
  <h2 id="results-title" class="sr-only">{{ $spirit['name'] }} cocktail recipes</h2>
  @include('partials.recipe-grid', ['recipes' => $recipes])
</section>

<section class="mx-auto mt-16 max-w-page px-4 md:px-6" aria-labelledby="other-title">
  <h2 id="other-title" class="eyebrow text-sunset-700">More spirits</h2>
  <ul class="mt-3 flex flex-wrap gap-2">
    @foreach ($otherSpirits as $s)<li><a href="{{ $s['url'] }}" class="filter-chip">{{ $s['name'] }}</a></li>@endforeach
    <li><a href="{{ route('mocktails') }}" class="filter-chip"><svg class="size-4 text-lagoon-700" aria-hidden="true"><use href="#i-leaf"/></svg>Mocktails</a></li>
  </ul>
</section>
<div class="mt-16 md:mt-24">@include('partials.newsletter', ['placement' => 'hub'])</div>
@endsection
