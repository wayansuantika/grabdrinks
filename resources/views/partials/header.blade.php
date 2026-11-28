<a href="#main" class="skip-link">Skip to content</a>
<header class="site-header sticky top-0 z-40 border-b border-border bg-surface" x-data="{ menu: false }" @keydown.escape.window="menu = false">
  <div class="mx-auto flex h-14 max-w-page items-center gap-4 px-4 md:px-6 lg:px-8">
    <button type="button" class="icon-btn -ml-2 shrink-0 lg:hidden" @click="menu = !menu" :aria-expanded="menu" aria-controls="mobile-nav" aria-label="Menu">
      <svg class="size-6" aria-hidden="true"><use href="#i-menu"/></svg>
    </button>
    <a href="{{ route('home') }}" class="flex shrink-0 items-center" aria-label="GRAB DRINKS home"><x-logo :width="120" class="w-[120px]" /></a>
    @php($links = [['Cocktails', route('recipes.index'), ['recipes.*', 'spirits.*']], ['Mocktails', route('mocktails'), ['mocktails']], ['Occasions', route('occasions.show', 'sunset'), ['occasions.*']], ['Bar basics', route('bar.index'), ['bar.*']], ['Guides', route('guides.index'), ['guides.*']]])
    <nav class="hidden lg:block" aria-label="Main">
      <ul class="flex items-center gap-1 text-[0.9375rem] font-medium">
        @foreach ($links as [$label, $url, $pat])
          <li><a href="{{ $url }}" @if (request()->routeIs(...$pat)) aria-current="page" @endif class="inline-flex h-9 items-center rounded-md px-3 text-ink-muted hover:text-ink aria-[current=page]:text-green-700">{{ $label }}</a></li>
        @endforeach
      </ul>
    </nav>
    <form action="{{ route('search') }}" method="get" role="search" class="ml-auto w-full max-w-xs">
      <label for="header-q" class="sr-only">Search recipes and ingredients</label>
      <div class="relative">
        <svg class="pointer-events-none absolute left-3 top-1/2 size-4 -translate-y-1/2 text-ink-muted" aria-hidden="true"><use href="#i-search"/></svg>
        <input id="header-q" name="q" type="search" placeholder="Search drinks" autocomplete="off" class="h-9 w-full rounded-sm border-2 border-border bg-surface pl-9 pr-3 text-[0.9375rem] placeholder:text-ink-muted focus:border-green-700 focus:outline-none">
      </div>
    </form>
  </div>
  <nav id="mobile-nav" class="border-t border-border lg:hidden" x-show="menu" x-cloak aria-label="Mobile">
    <ul class="mx-auto grid max-w-page grid-cols-2 gap-x-4 px-4 py-2 text-[0.9375rem] font-medium sm:grid-cols-5">
      @foreach ($links as [$label, $url])
        <li><a href="{{ $url }}" class="flex min-h-11 items-center hover:text-green-700">{{ $label }}</a></li>
      @endforeach
    </ul>
  </nav>
</header>
