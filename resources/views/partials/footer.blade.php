<footer class="site-footer mt-12 border-t border-border bg-surface-alt">
  <div class="mx-auto max-w-page px-4 py-8 md:px-6 lg:px-8">
    <div class="flex flex-col gap-6 md:flex-row md:items-start md:justify-between">
      <div class="max-w-sm">
        <x-logo :width="120" class="w-[120px]" />
        <p class="mt-3 text-caption text-ink-muted">Drink recipes for Bali, with every bottle one tap from a licensed store.</p>
      </div>
      <nav class="grid grid-cols-2 gap-x-10 gap-y-1 text-sm sm:grid-cols-3" aria-label="Footer">
        @foreach ($nav['spirits'] as $s)
          <a href="{{ $s['url'] }}" class="inline-flex min-h-9 items-center text-ink-muted hover:text-green-700">{{ $s['name'] }} cocktails</a>
        @endforeach
        <a href="{{ route('mocktails') }}" class="inline-flex min-h-9 items-center text-ink-muted hover:text-green-700">Mocktails</a>
        <a href="{{ url('/about') }}" class="inline-flex min-h-9 items-center text-ink-muted hover:text-green-700">About</a>
        <a href="{{ url('/disclosure') }}" class="inline-flex min-h-9 items-center text-ink-muted hover:text-green-700">Affiliate disclosure</a>
        <a href="{{ url('/privacy') }}" class="inline-flex min-h-9 items-center text-ink-muted hover:text-green-700">Privacy</a>
        <a href="{{ url('/responsible-drinking') }}" class="inline-flex min-h-9 items-center text-ink-muted hover:text-green-700">Drink responsibly</a>
      </nav>
    </div>
    <div class="mt-6 flex flex-col gap-2 border-t border-border pt-4 text-caption text-ink-muted md:flex-row md:items-center md:justify-between">
      <p><span class="font-semibold text-ink">Drink responsibly, 21+.</span> Buy links go to licensed retailers such as Go Drinks; we may earn from them. <a href="{{ url('/disclosure') }}" class="link">Disclosure</a></p>
      <p>&copy; {{ date('Y') }} grabdrinks.com</p>
    </div>
  </div>
</footer>
