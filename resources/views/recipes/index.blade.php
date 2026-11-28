@extends('layouts.app')

@section('content')
<header class="mx-auto max-w-page px-4 pt-3 md:px-6 lg:px-8">
  <x-breadcrumbs :items="$breadcrumbs" />
  <h1 class="mt-4 font-display text-display-lg font-extrabold">All recipes</h1>
  <p class="mt-3 max-w-xl text-body-lg text-ink-soft">Classics, highballs, Bali arak drinks, party batches and mocktails. Every bottle links to a licensed Bali store.</p>
  <ul class="mt-5 flex flex-wrap gap-2">
    @foreach ($nav['spirits'] ?? [] as $s)<li><a href="{{ $s['url'] }}" class="filter-chip">{{ $s['name'] }}</a></li>@endforeach
  </ul>
</header>
<section class="mx-auto mt-6 max-w-page px-4 md:px-6 lg:px-8">
  @include('partials.recipe-grid', ['recipes' => $recipes])
</section>
@endsection
