<a href="#main" class="skip-link">Skip to content</a>
<header class="site-header sticky top-0 z-40 border-b border-line bg-paper" x-data="{ menu: false, search: false }" @keydown.escape.window="menu = false; search = false">
  <div class="mx-auto flex h-16 max-w-page items-center gap-2 px-4 md:h-[4.5rem] md:gap-6 md:px-6">
    <button type="button" class="icon-btn -ml-2 lg:hidden" @click="menu = true" :aria-expanded="menu" aria-controls="mobile-nav" aria-label="Open menu">
      <svg class="size-6" aria-hidden="true"><use href="#i-menu"/></svg>
    </button>
    <a href="{{ route('home') }}" class="flex min-h-11 items-center gap-2" aria-label="GrabDrinks home">
      <svg class="size-8 shrink-0" aria-hidden="true"><use href="#logo-mark"/></svg>
      <span class="font-display text-[1.45rem] font-semibold leading-none tracking-tight">grab<em class="font-medium text-sunset-600">drinks</em></span>
    </a>
    <nav class="ml-4 hidden lg:block" aria-label="Main">
      <ul class="flex items-center gap-1 text-[0.9375rem] font-semibold">
        <li><a href="{{ route('recipes.index') }}" @if(request()->routeIs('recipes.*', 'spirits.*')) aria-current="page" @endif class="nav-link inline-flex min-h-11 items-center rounded-chip px-3 hover:bg-sand-100 aria-[current=page]:bg-sand-100 aria-[current=page]:text-sunset-700">Cocktails</a></li>
        <li><a href="{{ route('mocktails') }}" @if(request()->routeIs('mocktails')) aria-current="page" @endif class="nav-link inline-flex min-h-11 items-center rounded-chip px-3 hover:bg-sand-100 aria-[current=page]:bg-sand-100 aria-[current=page]:text-sunset-700">Mocktails</a></li>
        <li><a href="{{ route('occasions.show','sunset') }}" @if(request()->routeIs('occasions.*')) aria-current="page" @endif class="nav-link inline-flex min-h-11 items-center rounded-chip px-3 hover:bg-sand-100 aria-[current=page]:bg-sand-100 aria-[current=page]:text-sunset-700">Occasions</a></li>
        <li><a href="{{ route('search') }}" @if(request()->routeIs('ingredients.*', 'search')) aria-current="page" @endif class="nav-link inline-flex min-h-11 items-center rounded-chip px-3 hover:bg-sand-100 aria-[current=page]:bg-sand-100 aria-[current=page]:text-sunset-700">Ingredients</a></li>
        <li><a href="{{ route('bar.index') }}" @if(request()->routeIs('bar.*')) aria-current="page" @endif class="nav-link inline-flex min-h-11 items-center rounded-chip px-3 hover:bg-sand-100 aria-[current=page]:bg-sand-100 aria-[current=page]:text-sunset-700">Bar basics</a></li>
        <li><a href="{{ route('guides.index') }}" @if(request()->routeIs('guides.*')) aria-current="page" @endif class="nav-link inline-flex min-h-11 items-center rounded-chip px-3 hover:bg-sand-100 aria-[current=page]:bg-sand-100 aria-[current=page]:text-sunset-700">Guides</a></li>
      </ul>
    </nav>
    <form action="{{ route('search') }}" method="get" role="search" class="ml-auto hidden md:block">
      <label for="header-q" class="sr-only">Search recipes and ingredients</label>
      <div class="relative">
        <svg class="pointer-events-none absolute left-3.5 top-1/2 size-5 -translate-y-1/2 text-ink-soft" aria-hidden="true"><use href="#i-search"/></svg>
        <input id="header-q" name="q" type="search" placeholder="Search drinks or ingredients" autocomplete="off" class="h-11 w-60 rounded-chip border border-line bg-sand-50 pl-11 pr-4 text-[0.9375rem] placeholder:text-ink-soft focus:border-ink focus:outline-none focus-visible:outline-3 focus-visible:outline-focus xl:w-72">
      </div>
    </form>
    <button type="button" class="icon-btn -mr-2 ml-auto md:hidden" @click="search = !search; $nextTick(() => search && $refs.mq.focus())" :aria-expanded="search" aria-controls="mobile-search" aria-label="Search">
      <svg class="size-6" aria-hidden="true"><use href="#i-search"/></svg>
    </button>
  </div>

  
  <div id="mobile-search" class="border-t border-line bg-paper px-4 py-3 md:hidden" x-show="search" x-cloak x-transition.opacity>
    <form action="{{ route('search') }}" method="get" role="search">
      <label for="mobile-q" class="sr-only">Search recipes and ingredients</label>
      <div class="relative">
        <svg class="pointer-events-none absolute left-3.5 top-1/2 size-5 -translate-y-1/2 text-ink-soft" aria-hidden="true"><use href="#i-search"/></svg>
        <input id="mobile-q" x-ref="mq" name="q" type="search" placeholder="Try &ldquo;arak&rdquo; or &ldquo;lime&rdquo;" class="h-12 w-full rounded-chip border border-line bg-sand-50 pl-11 pr-4 text-base placeholder:text-ink-soft">
      </div>
    </form>
  </div>

  
  <div x-show="menu" x-cloak class="fixed inset-0 z-50 lg:hidden" role="dialog" aria-modal="true" aria-label="Menu">
    <div class="absolute inset-0 bg-lava-900/50" @click="menu = false" x-show="menu" x-transition.opacity></div>
    <nav id="mobile-nav" class="absolute inset-y-0 left-0 flex w-[min(22rem,88vw)] flex-col bg-paper shadow-lift" aria-label="Mobile"
         x-show="menu" x-transition:enter="transition duration-300 ease-out" x-transition:enter-start="-translate-x-full" x-transition:leave="transition duration-200" x-transition:leave-end="-translate-x-full">
      <div class="flex h-16 items-center justify-between border-b border-line px-4">
        <span class="font-display text-xl font-semibold">grab<em class="font-medium text-sunset-600">drinks</em></span>
        <button type="button" class="icon-btn -mr-2" @click="menu = false" aria-label="Close menu"><svg class="size-6" aria-hidden="true"><use href="#i-close"/></svg></button>
      </div>
      <ul class="flex-1 overflow-y-auto px-2 py-3 font-display text-2xl">
        <li><a href="{{ route('recipes.index') }}" class="flex min-h-14 items-center justify-between rounded-sm px-3 hover:bg-sand-100">Cocktails <svg class="size-5 text-ink-soft" aria-hidden="true"><use href="#i-chevron-right"/></svg></a></li>
        <li><a href="{{ route('mocktails') }}" class="flex min-h-14 items-center justify-between rounded-sm px-3 hover:bg-sand-100">Mocktails <svg class="size-5 text-ink-soft" aria-hidden="true"><use href="#i-chevron-right"/></svg></a></li>
        <li><a href="{{ route('occasions.show','sunset') }}" class="flex min-h-14 items-center justify-between rounded-sm px-3 hover:bg-sand-100">Occasions <svg class="size-5 text-ink-soft" aria-hidden="true"><use href="#i-chevron-right"/></svg></a></li>
        <li><a href="{{ route('search') }}" class="flex min-h-14 items-center justify-between rounded-sm px-3 hover:bg-sand-100">Ingredients <svg class="size-5 text-ink-soft" aria-hidden="true"><use href="#i-chevron-right"/></svg></a></li>
        <li><a href="{{ route('bar.index') }}" class="flex min-h-14 items-center justify-between rounded-sm px-3 hover:bg-sand-100">Bar basics <svg class="size-5 text-ink-soft" aria-hidden="true"><use href="#i-chevron-right"/></svg></a></li>
        <li><a href="{{ route('guides.index') }}" class="flex min-h-14 items-center justify-between rounded-sm px-3 hover:bg-sand-100">Guides <svg class="size-5 text-ink-soft" aria-hidden="true"><use href="#i-chevron-right"/></svg></a></li>
      </ul>
      <p class="border-t border-line px-5 py-4 text-sm text-ink-soft">Drink responsibly, 21+</p>
    </nav>
  </div>
</header>
