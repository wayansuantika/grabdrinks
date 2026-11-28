@props(['items' => []])
@if (count($items) > 1)
<nav aria-label="Breadcrumb" {{ $attributes->merge(['class' => 'breadcrumbs']) }}>
  <ol class="flex flex-wrap items-center text-sm text-ink-soft">
    @foreach ($items as $i => $c)
      <li class="flex items-center">
        @if ($i > 0)<svg class="mx-1 size-4 text-sand-300" aria-hidden="true"><use href="#i-chevron-right"/></svg>@endif
        @if ($loop->last)
          <span aria-current="page" class="font-semibold text-ink">{{ $c['name'] }}</span>
        @else
          <a href="{{ $c['url'] }}" class="inline-flex min-h-11 items-center hover:text-ink hover:underline">{{ $c['name'] }}</a>
        @endif
      </li>
    @endforeach
  </ol>
</nav>
@endif
