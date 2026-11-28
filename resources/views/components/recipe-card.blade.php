@props(['recipe', 'size' => null, 'dark' => false])
@php
  $mock = $recipe['is_mocktail'];
  $kcls = $dark ? 'text-mango-300' : ($mock ? 'text-lagoon-700' : 'text-sunset-700');
  $soft = $dark ? 'text-on-dark-soft' : 'text-ink-soft';
  $lg = $size === 'lg';
  $kicker = $mock ? 'Mocktail' : ($recipe['spirit_name'] ?? 'Cocktail');
@endphp
<article {{ $attributes->merge(['class' => 'recipe-card group relative']) }}>
  <div class="relative overflow-hidden rounded-photo">
    @if ($mock)
      <span class="tag absolute left-3 top-3 z-[5] bg-lagoon-700 text-white"><svg class="size-3.5" aria-hidden="true"><use href="#i-leaf"/></svg>0% ABV</span>
    @endif
    <x-photo :image="$recipe['image']" :color="$recipe['color']" :glass="$recipe['glass'] ?? null"
      class="{{ $lg ? 'aspect-[4/3] sm:aspect-[5/6]' : 'aspect-[4/5]' }} transition duration-500 ease-out group-hover:scale-[1.03]" />
  </div>
  <div class="pt-4">
    <p class="eyebrow {{ $kcls }}">{{ $kicker }}</p>
    <h3 class="mt-1.5 {{ $lg ? 'text-display-sm md:text-[2rem] md:leading-tight' : 'text-title' }} font-semibold"><a href="{{ $recipe['url'] }}" class="card-link rounded-sm">{{ $recipe['title'] }}</a></h3>
    <p class="mt-1.5 line-clamp-2 text-[0.9375rem] {{ $soft }}">{{ $recipe['description'] }}</p>
    <p class="mt-3 flex items-center gap-4 text-xs font-semibold {{ $soft }}">
      <span class="inline-flex items-center gap-1.5"><svg class="size-4" aria-hidden="true"><use href="#i-clock"/></svg>{{ $recipe['prep_minutes'] }} min</span>
      <span class="inline-flex items-center gap-1.5"><svg class="size-4" aria-hidden="true"><use href="#i-gauge"/></svg>{{ $recipe['difficulty_label'] }}</span>
    </p>
  </div>
</article>
