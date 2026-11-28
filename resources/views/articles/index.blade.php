@extends('layouts.app')

@section('content')
<header class="mx-auto max-w-page px-4 pt-3 md:px-6 lg:px-8">
  <x-breadcrumbs :items="$breadcrumbs" />
  <h1 class="mt-4 font-display text-display-lg font-extrabold">{{ $label }}</h1>
</header>
<section class="mx-auto mt-6 max-w-page px-4 md:px-6 lg:px-8">
  @if ($articles->count())
    <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
      @foreach ($articles as $a)
        <article class="relative rounded-md border border-line bg-sand-50 p-6 hover:border-ink-soft hover:shadow-card">
          <h2 class="font-display text-2xl font-semibold leading-snug"><a href="{{ $a['url'] }}" class="card-link">{{ $a['title'] }}</a></h2>
          @if ($a['excerpt'])<p class="mt-2 text-ink-soft">{{ $a['excerpt'] }}</p>@endif
          <p class="mt-4 inline-flex items-center gap-1.5 font-semibold text-sunset-700">Read <svg class="size-5" aria-hidden="true"><use href="#i-arrow-right"/></svg></p>
        </article>
      @endforeach
    </div>
    <div class="mt-12">{{ $articles->links('vendor.pagination.gd') }}</div>
  @else
    <p class="text-ink-soft">New articles are on the way.</p>
  @endif
</section>
@endsection
