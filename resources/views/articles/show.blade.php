@extends('layouts.app')

@section('content')
<article class="mx-auto max-w-prose px-4 pt-3 md:pt-6">
  <x-breadcrumbs :items="$breadcrumbs" />
  <h1 class="mt-4 font-display text-display-lg font-extrabold">{{ $article['title'] }}</h1>
  @if ($article['excerpt'])<p class="mt-4 font-display text-2xl italic text-sunset-600">{{ $article['excerpt'] }}</p>@endif
  @if ($hero)<x-photo :image="$hero" eager class="mt-8 aspect-[16/9] rounded-photo" />@endif
  <div class="mt-8 space-y-8">@include('partials.blocks', ['blocks' => $blocks])</div>
  @if ($related)
    <aside class="mt-14 border-t border-line pt-6">
      <h2 class="eyebrow text-sunset-700">Keep reading</h2>
      <ul class="mt-3 space-y-1">@foreach ($related as $r)<li><a href="{{ $r['url'] }}" class="link inline-flex min-h-11 items-center">{{ $r['title'] }}</a></li>@endforeach</ul>
    </aside>
  @endif
</article>
<div class="mt-12">@include('partials.newsletter', ['placement' => 'article'])</div>
@endsection
