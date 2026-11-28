@if (count($recipes))
  <div class="grid grid-cols-2 gap-x-4 gap-y-10 md:grid-cols-3 md:gap-x-6 lg:grid-cols-4">
    @foreach ($recipes as $r)
      <x-recipe-card :recipe="$r" />
    @endforeach
  </div>
  @if ($recipes instanceof \Illuminate\Contracts\Pagination\Paginator)
    <div class="mt-12">{{ $recipes->links('vendor.pagination.gd') }}</div>
  @endif
@else
  <p class="rounded-card border border-dashed border-line p-8 text-center text-ink-soft">{{ $empty ?? 'No recipes here yet. New ones arrive every week.' }}</p>
@endif
