@extends('layouts.app')

@section('content')
<header class="mx-auto max-w-page px-4 pt-3 md:px-6 lg:px-8" @if ($hasQuery) data-ga-search="{{ json_encode(['query' => $q, 'filters' => array_filter($filters)]) }}" @endif>
  <h1 class="font-display text-display-lg font-extrabold">Find a drink</h1>
  <form action="{{ route('search') }}" method="get" class="mt-6" x-data="{ more: {{ ($filters['have'] || $filters['difficulty'] || $filters['max_time']) ? 'true' : 'false' }} }">
    <label for="s-q" class="sr-only">Search</label>
    <div class="flex max-w-2xl items-center gap-2 rounded-chip border border-line bg-white p-1.5 shadow-card focus-within:border-ink">
      <svg class="ml-3 size-5 shrink-0 text-ink-soft" aria-hidden="true"><use href="#i-search"/></svg>
      <input id="s-q" name="q" value="{{ $q }}" type="search" placeholder="Negroni, lime, arak..." class="h-11 min-w-0 flex-1 bg-transparent text-base placeholder:text-ink-soft focus:outline-none">
      <button type="submit" class="btn btn-primary shrink-0">Search</button>
    </div>

    <div class="mt-5 flex flex-wrap items-center gap-2">
      <select name="type" class="filter-chip pr-8" aria-label="Type" onchange="this.form.submit()">
        <option value="">Cocktails and mocktails</option>
        <option value="cocktail" @selected($filters['type'] === 'cocktail')>Cocktails only</option>
        <option value="mocktail" @selected($filters['type'] === 'mocktail')>Mocktails only</option>
      </select>
      <select name="spirit" class="filter-chip pr-8" aria-label="Spirit" onchange="this.form.submit()">
        <option value="">Any spirit</option>
        @foreach ($options['spirits'] as $s)<option value="{{ $s['slug'] }}" @selected($filters['spirit'] === $s['slug'])>{{ $s['name'] }}</option>@endforeach
      </select>
      <button type="button" class="filter-chip" @click="more = !more" :aria-expanded="more"><svg class="size-4" aria-hidden="true"><use href="#i-sliders"/></svg>More filters</button>
    </div>

    <div class="mt-5 rounded-md border border-line bg-sand-50 p-5" x-show="more" x-cloak>
      <div class="grid gap-6 md:grid-cols-3">
        <fieldset>
          <legend class="font-semibold">Time</legend>
          <select name="max_time" class="mt-2 h-11 w-full rounded-sm border border-line bg-white px-3">
            <option value="">Any time</option>
            @foreach ($options['times'] as $t)<option value="{{ $t }}" @selected($filters['max_time'] == $t)>Under {{ $t }} min</option>@endforeach
          </select>
        </fieldset>
        <fieldset>
          <legend class="font-semibold">Difficulty</legend>
          <select name="difficulty" class="mt-2 h-11 w-full rounded-sm border border-line bg-white px-3">
            <option value="">Any</option>
            @foreach ($options['difficulties'] as $d)<option value="{{ $d['value'] }}" @selected($filters['difficulty'] === $d['value'])>{{ $d['label'] }}</option>@endforeach
          </select>
        </fieldset>
        <fieldset>
          <legend class="font-semibold">Match</legend>
          <label class="mt-2 flex min-h-11 items-center gap-2"><input type="radio" name="match" value="all" @checked($filters['match'] === 'all')> Uses all I picked</label>
          <label class="flex min-h-11 items-center gap-2"><input type="radio" name="match" value="only" @checked($filters['match'] === 'only')> Only what I have</label>
        </fieldset>
      </div>
      <fieldset class="mt-6">
        <legend class="font-semibold">Ingredients I have</legend>
        <div class="mt-3 flex flex-wrap gap-2">
          @foreach ($options['ingredients'] as $i)
            <label class="filter-chip cursor-pointer has-[:checked]:border-ink has-[:checked]:bg-ink has-[:checked]:text-paper">
              <input type="checkbox" name="have[]" value="{{ $i['slug'] }}" class="sr-only" @checked(in_array($i['slug'], $filters['have'], true))>{{ $i['name'] }}
            </label>
          @endforeach
        </div>
      </fieldset>
      <button type="submit" class="btn btn-ink mt-6">Show drinks</button>
    </div>
  </form>
</header>

<section class="mx-auto mt-6 max-w-page px-4 md:px-6 lg:px-8" aria-live="polite">
  <p class="mb-6 font-semibold text-ink-soft">{{ $total }} {{ Str::plural('drink', $total) }}{{ $q !== '' ? ' for "'.$q.'"' : '' }}</p>
  @include('partials.recipe-grid', ['recipes' => $results, 'empty' => 'Nothing matches yet. Try fewer filters or another ingredient.'])
</section>
@endsection
