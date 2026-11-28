@extends('layouts.app')

@section('content')
<header class="on-dark relative overflow-hidden bg-lagoon-900 text-paper">
  <div class="pointer-events-none absolute -left-32 -top-40 size-[28rem] rounded-full bg-lagoon-500/25" aria-hidden="true"></div>
  <div class="relative mx-auto max-w-page px-4 pb-12 pt-3 md:px-6 md:pb-16 md:pt-6 [&_.breadcrumbs_a]:text-on-dark-soft [&_.breadcrumbs_span]:text-paper">
    <x-breadcrumbs :items="$breadcrumbs" />
    <p class="eyebrow mt-4 flex items-center gap-2 text-mango-300"><svg class="size-4" aria-hidden="true"><use href="#i-leaf"/></svg>Zero proof</p>
    <h1 class="mt-3 text-display-lg text-white">Mocktails</h1>
    <p class="mt-4 max-w-xl text-body-lg text-on-dark-soft">{{ $intro }}</p>
  </div>
</header>
<section class="mx-auto max-w-page px-4 pt-10 md:px-6 md:pt-14">
  @include('partials.recipe-grid', ['recipes' => $recipes, 'empty' => 'Mocktails are on the way.'])
</section>
@if ($essentials)
  <section class="mx-auto mt-16 max-w-page px-4 md:px-6" aria-labelledby="ess-title">
    <p class="eyebrow text-lagoon-700">Stock the fridge</p>
    <h2 id="ess-title" class="mt-2 text-display-md">Mixers worth having</h2>
    <p class="mt-2 text-xs text-ink-soft">We may earn from links on this page. <a href="{{ url('/disclosure') }}" class="link">How it works</a></p>
    <div class="mt-6 grid gap-4 md:grid-cols-2 lg:grid-cols-3">
      @foreach ($essentials as $p)<x-product-card :product="$p" />@endforeach
    </div>
  </section>
@endif
<div class="mt-16 md:mt-24">@include('partials.newsletter', ['placement' => 'mocktails'])</div>
@endsection
