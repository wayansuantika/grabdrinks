@extends('layouts.app')

@section('content')
<header class="border-b border-border">
  <div class="mx-auto max-w-page px-4 pb-6 pt-3 md:px-6 lg:px-8">
    <x-breadcrumbs :items="$breadcrumbs" />
    <div class="mt-2 grid gap-5 lg:grid-cols-12 lg:items-center lg:gap-8">
      <div class="lg:col-span-7">
        <p class="eyebrow text-sunset-700">Occasion &middot; {{ $recipes->total() }} {{ Str::plural('recipe', $recipes->total()) }}</p>
        <h1 class="mt-2 font-display text-display-lg font-extrabold">{{ $occasion['name'] }} drinks</h1>
        @if ($occasion['intro'])<p class="mt-3 max-w-measure text-body-lg text-ink-soft">{{ $occasion['intro'] }}</p>@endif
      </div>
      @if ($bundle)
        <aside class="lg:col-span-5" aria-labelledby="bundle-title">
          <div class="rounded-md bg-paper p-4 border border-border">
            <p class="eyebrow text-sunset-700">{{ $bundle['title'] }}</p>
            <h2 id="bundle-title" class="mt-1.5 font-display text-2xl font-semibold"><a href="{{ $bundle['recipe']['url'] }}" class="hover:underline">{{ $bundle['recipe']['title'] }}</a></h2>
            @if ($bundle['blurb'])<p class="mt-1 text-sm text-ink-soft">{{ $bundle['blurb'] }}</p>@endif
            @if ($bundle['buy_all'])
              <x-buy-all :buy-all="$bundle['buy_all']" placement="bundle_card" class="mt-4" />
              <p class="mt-2 text-xs text-ink-soft">We may earn from links on this page. <a href="{{ url('/disclosure') }}" class="link">How it works</a></p>
            @endif
          </div>
        </aside>
      @endif
    </div>
  </div>
</header>
<section class="mx-auto max-w-page px-4 pt-6 md:px-6 lg:px-8">
  @include('partials.recipe-grid', ['recipes' => $recipes])
</section>
<div class="mt-12">@include('partials.newsletter', ['placement' => 'occasion'])</div>
@endsection
