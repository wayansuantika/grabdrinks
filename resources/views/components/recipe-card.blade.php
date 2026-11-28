@props(['recipe', 'size' => null, 'dark' => false])
{{-- RecipeCard: one link, hairline border (green-700 on hover), radius-md, image clipped by the card, no shadow, no Buy buttons. --}}
<article {{ $attributes->merge(['class' => 'recipe-card group relative flex flex-col overflow-hidden rounded-md border border-border bg-surface transition-colors hover:border-green-700']) }}>
  <div class="relative">
    @if ($recipe['is_mocktail'])
      <span class="badge badge-brand absolute left-4 top-4 z-[5]">0% ABV</span>
    @endif
    <x-photo :image="$recipe['image']" :glass="$recipe['glass'] ?? null" class="aspect-[4/3]" />
  </div>
  <div class="flex flex-1 flex-col gap-2 p-4 text-ink">
    <p class="eyebrow truncate text-ink-muted">{{ $recipe['is_mocktail'] ? 'Mocktail' : ($recipe['spirit_name'] ?? 'Cocktail') }}</p>
    <h3 class="font-display text-heading font-bold"><a href="{{ $recipe['url'] }}" class="card-link">{{ $recipe['title'] }}</a></h3>
    <p class="line-clamp-2 text-ink-muted">{{ $recipe['description'] }}</p>
    <p class="mt-auto flex flex-wrap items-center gap-x-4 gap-y-1 pt-1 text-caption text-ink-muted">
      <span class="inline-flex items-center gap-1"><svg class="size-4 text-green-500" aria-hidden="true"><use href="#i-clock"/></svg>{{ $recipe['prep_minutes'] }} min</span>
      <span>{{ $recipe['difficulty_label'] }}</span>
      @isset($recipe['ingredient_count'])<span>{{ $recipe['ingredient_count'] }} ingredients</span>@endisset
    </p>
  </div>
</article>
