@extends('layouts.app')

@section('content')
<div class="mx-auto max-w-page px-4 md:px-6 lg:px-8">
  {{-- Intro + search --}}
  <section class="grid gap-6 border-b border-border py-8 md:grid-cols-12 md:items-end md:py-10" aria-labelledby="hero-title">
    <div class="md:col-span-7">
      <p class="eyebrow text-ink-muted">Drink recipes for Bali</p>
      <h1 id="hero-title" class="mt-2 font-display text-display-lg font-extrabold">Shake it up tonight.</h1>
      <p class="mt-3 max-w-xl text-body-lg text-ink-muted">Easy cocktails and mocktails. Every bottle is one tap from a licensed Bali store.</p>
    </div>
    <form action="{{ route('search') }}" method="get" role="search" class="md:col-span-5">
      <label for="hero-q" class="mb-2 block text-sm font-semibold">What do you have at home?</label>
      <div class="flex gap-2">
        <input id="hero-q" name="q" type="search" placeholder="Gin, arak, lime..." class="h-11 min-w-0 flex-1 rounded-sm border-2 border-border-strong bg-surface px-3 placeholder:text-ink-muted focus:border-green-700 focus:outline-none">
        <button type="submit" class="btn btn-primary">Search</button>
      </div>
    </form>
  </section>

  {{-- Spirits and occasions as one row of chips --}}
  <nav class="scroll-x -mx-4 flex gap-2 overflow-x-auto px-4 py-4 md:mx-0 md:flex-wrap md:px-0" aria-label="Browse">
    @foreach ($spirits as $s)
      <a href="{{ $s['url'] }}" class="filter-chip shrink-0">{{ $s['name'] }} <span class="text-caption font-normal text-ink-muted">{{ $s['count'] }}</span></a>
    @endforeach
    <a href="{{ route('mocktails') }}" class="filter-chip shrink-0">Mocktails</a>
    @foreach ($occasions as $o)
      <a href="{{ $o['url'] }}" class="filter-chip shrink-0">{{ $o['name'] }}</a>
    @endforeach
  </nav>

  <section class="pt-2" aria-labelledby="latest-title">
    <div class="mb-4 flex items-end justify-between">
      <h2 id="latest-title" class="font-display text-heading font-bold">Latest recipes</h2>
      <a href="{{ route('recipes.index') }}" class="link text-sm font-semibold">All recipes</a>
    </div>
    @include('partials.recipe-grid', ['recipes' => $featured])
  </section>

  @if ($mocktails)
    <section class="mt-10" aria-labelledby="mock-title">
      <div class="mb-4 flex items-end justify-between">
        <h2 id="mock-title" class="font-display text-heading font-bold">Mocktails</h2>
        <a href="{{ route('mocktails') }}" class="link text-sm font-semibold">All mocktails</a>
      </div>
      @include('partials.recipe-grid', ['recipes' => $mocktails])
    </section>
  @endif

  @if ($guides)
    <section class="mt-10" aria-labelledby="guides-title">
      <h2 id="guides-title" class="mb-4 font-display text-heading font-bold">Guides</h2>
      <div class="grid gap-3 md:grid-cols-3">
        @foreach ($guides as $g)
          <a href="{{ $g['url'] }}" class="rounded-md border border-border p-4 transition-colors hover:border-green-700">
            <span class="block font-semibold">{{ $g['title'] }}</span>
            @if ($g['excerpt'])<span class="mt-1 block text-caption text-ink-muted">{{ $g['excerpt'] }}</span>@endif
          </a>
        @endforeach
      </div>
    </section>
  @endif
</div>

<div class="mt-12">@include('partials.newsletter', ['placement' => 'home'])</div>
@endsection
