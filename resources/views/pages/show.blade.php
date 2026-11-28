@extends('layouts.app')

@section('content')
<article class="mx-auto max-w-prose px-4 pt-3 md:pt-6">
  <x-breadcrumbs :items="$breadcrumbs" />
  <h1 class="mt-4 font-display text-display-lg font-extrabold">{{ $article['title'] }}</h1>
  @if ($article['excerpt'])<p class="mt-3 text-body-lg text-ink-soft">{{ $article['excerpt'] }}</p>@endif
  <div class="mt-8 space-y-6">@include('partials.blocks', ['blocks' => $blocks])</div>
  <p class="mt-10 text-sm text-ink-soft">Last updated {{ $article['updated_at']?->format('j F Y') }}</p>
</article>
@endsection
