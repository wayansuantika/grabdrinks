@if (count($recipes))
  <div class="grid grid-cols-2 gap-3 sm:grid-cols-3 md:gap-4 lg:grid-cols-4 xl:grid-cols-5 2xl:grid-cols-6">
    @foreach ($recipes as $r)
      <x-recipe-card :recipe="$r" />
    @endforeach
  </div>
  @if ($recipes instanceof \Illuminate\Contracts\Pagination\Paginator)
    <div class="mt-8">{{ $recipes->links('vendor.pagination.gd') }}</div>
  @endif
@else
  <p class="rounded-md border border-dashed border-border p-6 text-center text-ink-muted">{{ $empty ?? 'No recipes here yet.' }}</p>
@endif
