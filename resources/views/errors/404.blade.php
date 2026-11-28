@extends('layouts.app', ['seo' => ['title' => 'Page not found | GrabDrinks', 'description' => '', 'robots' => 'noindex,follow']])

@section('content')
<section class="mx-auto max-w-prose px-4 py-20 text-center">
  <p class="eyebrow text-sunset-700">404</p>
  <h1 class="mt-3 text-display-lg">This glass is empty.</h1>
  <p class="mt-4 text-body-lg text-ink-soft">We could not find that page. Try a search, or start with a classic.</p>
  <div class="mt-8 flex flex-wrap justify-center gap-3">
    <a href="{{ route('home') }}" class="btn btn-primary">Back home</a>
    <a href="{{ route('search') }}" class="btn btn-outline">Search recipes</a>
  </div>
</section>
@endsection
