@if ($paginator->hasPages())
<nav class="pagination-gd flex items-center justify-center gap-1" aria-label="Pagination">
  @if ($paginator->onFirstPage())
    <span class="px-4 text-ink-soft/50" aria-disabled="true">Previous</span>
  @else
    <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="px-4 hover:bg-sand-100">Previous</a>
  @endif
  @foreach ($elements as $element)
    @if (is_string($element))<span class="text-ink-soft">{{ $element }}</span>@endif
    @if (is_array($element))
      @foreach ($element as $page => $url)
        @if ($page == $paginator->currentPage())
          <span aria-current="page" class="bg-ink text-paper">{{ $page }}</span>
        @else
          <a href="{{ $url }}" class="hover:bg-sand-100">{{ $page }}</a>
        @endif
      @endforeach
    @endif
  @endforeach
  @if ($paginator->hasMorePages())
    <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="px-4 hover:bg-sand-100">Next</a>
  @else
    <span class="px-4 text-ink-soft/50" aria-disabled="true">Next</span>
  @endif
</nav>
@endif
