@extends('layouts.app')

@section('content')
<header class="border-b border-border">
  <div class="mx-auto max-w-page px-4 pb-6 pt-3 md:px-6 lg:px-8">
    <x-breadcrumbs :items="$breadcrumbs" />
    <p class="eyebrow mt-4 flex items-center gap-2 text-green-700"><svg class="size-4" aria-hidden="true"><use href="#i-leaf"/></svg>Zero proof</p>
    <h1 class="mt-2 font-display text-display-lg font-extrabold">Mocktails</h1>
    <p class="mt-3 max-w-measure text-body-lg text-ink-muted">{{ $intro }}</p>
  </div>
</header>
<section class="mx-auto max-w-page px-4 pt-6 md:px-6 lg:px-8">
  @include('partials.recipe-grid', ['recipes' => $recipes, 'empty' => 'Mocktails are on the way.'])
</section>
@if ($essentials)
  <section class="mx-auto mt-6 max-w-page px-4 md:px-6 lg:px-8" aria-labelledby="ess-title">
    <p class="eyebrow text-lagoon-700">Stock the fridge</p>
    <h2 id="ess-title" class="mt-2 font-display text-heading font-bold">Mixers worth having</h2>
    <p class="mt-2 text-xs text-ink-soft">We may earn from links on this page. <a href="{{ url('/disclosure') }}" class="link">How it works</a></p>
    <div class="mt-6 grid gap-4 md:grid-cols-2 lg:grid-cols-3">
      @foreach ($essentials as $p)<x-product-card :product="$p" />@endforeach
    </div>
  </section>
@endif
<div class="mt-12">@include('partials.newsletter', ['placement' => 'mocktails'])</div>
@endsection
