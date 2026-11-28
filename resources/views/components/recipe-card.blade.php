@props(['recipe', 'size' => null, 'dark' => false])
{{-- RecipeCard: one link, hairline border (green-700 on hover), radius-md, image clipped by the card, no shadow, no Buy buttons. --}}
<article {{ $attributes->merge(['class' => 'recipe-card group relative flex flex-col overflow-hidden rounded-md border border-border bg-surface transition-colors hover:border-green-700']) }}>
  <div class="relative">
    @if ($recipe['is_mocktail'])<span class="badge badge-brand absolute left-2 top-2 z-[5]">0% ABV</span>@endif
    <x-photo :image="$recipe['image']" :glass="$recipe['glass'] ?? null" class="aspect-[4/3] [--glass-w:22%]" />
  </div>
  <div class="flex flex-1 flex-col gap-1 p-3 text-ink">
    <p class="truncate text-[0.6875rem] font-medium uppercase tracking-[0.2em] text-ink-muted">{{ $recipe['is_mocktail'] ? 'Mocktail' : ($recipe['spirit_name'] ?? 'Cocktail') }}</p>
    <h3 class="text-base font-semibold leading-snug"><a href="{{ $recipe['url'] }}" class="card-link">{{ $recipe['title'] }}</a></h3>
    <p class="mt-auto flex flex-wrap items-center gap-x-3 pt-1 text-caption text-ink-muted">
      <span class="inline-flex items-center gap-1"><svg class="size-3.5 text-green-500" aria-hidden="true"><use href="#i-clock"/></svg>{{ $recipe['prep_minutes'] }} min</span>
      <span>{{ $recipe['difficulty_label'] }}</span>
      @isset($recipe['ingredient_count'])<span>{{ $recipe['ingredient_count'] }} ingr.</span>@endisset
    </p>
  </div>
</article>
