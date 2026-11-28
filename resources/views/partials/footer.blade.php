<footer class="site-footer mt-16 bg-lava-900 text-paper on-dark md:mt-24">
  <div class="mx-auto max-w-page px-4 pb-8 pt-14 md:px-6">
    <div class="grid gap-10 md:grid-cols-[1.4fr_repeat(3,1fr)]">
      <div>
        <a href="{{ route('home') }}" class="inline-flex min-h-11 items-center gap-2" aria-label="GrabDrinks home">
          <svg class="size-9" aria-hidden="true"><use href="#logo-mark"/></svg>
          <span class="font-display text-2xl font-semibold">grab<em class="font-medium text-mango-400">drinks</em></span>
        </a>
        <p class="mt-4 max-w-xs text-sm leading-relaxed text-on-dark-soft">Cocktail and mocktail recipes for Bali evenings, with every bottle one tap from a licensed Bali store.</p>
        @if (config("grabdrinks.instagram_url"))
        <a href="{{ config("grabdrinks.instagram_url") }}" class="mt-4 inline-flex min-h-11 items-center gap-2 text-sm font-semibold hover:text-mango-300" rel="noopener" target="_blank"><svg class="size-5" aria-hidden="true"><use href="#i-instagram"/></svg> Instagram</a>
        @endif
      </div>
      <nav aria-labelledby="f-explore">
        <h2 id="f-explore" class="eyebrow font-sans text-mango-300">Explore</h2>
        <ul class="mt-3 text-sm">
          <li><a href="{{ route('recipes.index') }}" class="inline-flex min-h-11 items-center hover:text-mango-300">All cocktails</a></li>
          <li><a href="{{ route('mocktails') }}" class="inline-flex min-h-11 items-center hover:text-mango-300">Mocktails</a></li>
          <li><a href="{{ route('occasions.show','sunset') }}" class="inline-flex min-h-11 items-center hover:text-mango-300">Sunset drinks</a></li>
          <li><a href="{{ route('guides.index') }}" class="inline-flex min-h-11 items-center hover:text-mango-300">Guides</a></li>
        </ul>
      </nav>
      <nav aria-labelledby="f-spirits">
        <h2 id="f-spirits" class="eyebrow font-sans text-mango-300">By spirit</h2>
        <ul class="mt-3 grid grid-cols-2 gap-x-4 text-sm md:grid-cols-1">
          @foreach ($nav['spirits'] as $s)
          <li><a href="{{ $s['url'] }}" class="inline-flex min-h-11 items-center hover:text-mango-300">{{ $s['name'] }}</a></li>
          @endforeach
        </ul>
      </nav>
      <nav aria-labelledby="f-about">
        <h2 id="f-about" class="eyebrow font-sans text-mango-300">grabdrinks</h2>
        <ul class="mt-3 grid grid-cols-2 gap-x-4 text-sm md:grid-cols-1">
          <li><a href="/about" class="inline-flex min-h-11 items-center hover:text-mango-300">About us</a></li>
          <li><a href="/disclosure" class="inline-flex min-h-11 items-center hover:text-mango-300">Affiliate disclosure</a></li>
          <li><a href="/privacy" class="inline-flex min-h-11 items-center hover:text-mango-300">Privacy and cookies</a></li>
          <li><a href="/responsible-drinking" class="inline-flex min-h-11 items-center hover:text-mango-300">Responsible drinking</a></li>
        </ul>
      </nav>
    </div>

    <div class="mt-12 border-t border-white/15 pt-6">
      <p class="max-w-3xl text-sm leading-relaxed text-on-dark-soft"><strong class="font-semibold text-paper">How we make money.</strong> grabdrinks is reader-supported. Buy buttons send you to licensed retailers such as our partner store Go Drinks, and we may earn a commission or share in the sale. It never changes the price you pay. Prices shown are the last prices we checked and can change at the store. <a href="/disclosure" class="underline underline-offset-2 hover:text-mango-300">Read our disclosure</a>.</p>
      <div class="mt-6 flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
        <p class="inline-flex items-center gap-3 font-display text-lg">
          <span class="inline-grid size-10 place-items-center rounded-full border-2 border-mango-400 font-sans text-sm font-bold text-mango-400">21+</span>
          Drink responsibly, 21+. Never drink and ride.
        </p>
        <p class="text-xs text-on-dark-soft">&copy; {{ date('Y') }} grabdrinks.com &middot; Made in Bali &middot; We sell nothing ourselves; all purchases are with licensed retailers.</p>
      </div>
    </div>
  </div>
</footer>
