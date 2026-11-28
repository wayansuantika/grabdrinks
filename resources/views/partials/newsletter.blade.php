@php($klaviyo = config('grabdrinks.klaviyo_company_id') && config('grabdrinks.klaviyo_list_id'))
@if ($klaviyo)
<section class="newsletter px-4 md:px-6" aria-labelledby="nl-title">
  <div class="on-dark relative mx-auto max-w-page overflow-hidden rounded-photo bg-sunset-600 px-6 py-10 text-white md:px-12 md:py-14">
    <div class="pointer-events-none absolute -right-24 -top-24 size-80 rounded-full bg-mango-400/15 md:-right-10 md:size-[26rem]" aria-hidden="true"></div>
    <div class="relative grid gap-8 md:grid-cols-[1.1fr_1fr] md:items-end">
      <div>
        <p class="eyebrow text-sunset-50">The Friday Pour</p>
        <h2 id="nl-title" class="mt-3 text-display-md text-white">One new recipe every Friday, <em class="font-normal">timed for sunset.</em></h2>
        <p class="mt-3 max-w-md text-white/90">Seasonal drinks and one bar trick a week. No spam, unsubscribe in one tap.</p>
      </div>
      <form class="w-full" x-data="{ sent: false, error: false, async submit(e) {
              const email = e.target.email.value;
              try {
                const r = await fetch('https://a.klaviyo.com/client/subscriptions/?company_id={{ config('grabdrinks.klaviyo_company_id') }}', {
                  method: 'POST', headers: { 'Content-Type': 'application/json', revision: '2024-10-15' },
                  body: JSON.stringify({ data: { type: 'subscription', attributes: { profile: { data: { type: 'profile', attributes: { email } } }, custom_source: 'grabdrinks {{ $placement ?? 'footer_band' }}' },
                    relationships: { list: { data: { type: 'list', id: '{{ config('grabdrinks.klaviyo_list_id') }}' } } } } }) });
                this.sent = r.ok; this.error = !r.ok; if (r.ok) window.gdTrack && window.gdTrack('newsletter_signup', { placement: '{{ $placement ?? 'footer_band' }}' });
              } catch (err) { this.error = true; }
            } }" @submit.prevent="submit($event)">
        <div x-show="!sent">
          <label for="nl-email" class="mb-2 block text-sm font-semibold">Email address</label>
          <div class="flex flex-col gap-3 sm:flex-row">
            <input id="nl-email" name="email" type="email" required autocomplete="email" placeholder="you@example.com" class="h-12 min-w-0 rounded-chip border-0 bg-white px-5 text-ink placeholder:text-ink-soft sm:flex-1">
            <button type="submit" class="btn btn-ink h-12">Subscribe</button>
          </div>
          <p x-show="error" x-cloak class="mt-2 text-sm font-semibold">Something went wrong. Please try again.</p>
          <p class="mt-3 text-xs text-white/90">By subscribing you confirm you are 21 or older. We will email you once to confirm. See our <a href="{{ url('/privacy') }}" class="underline underline-offset-2">privacy policy</a>.</p>
        </div>
        <p x-show="sent" x-cloak class="flex items-center gap-2 font-semibold" role="status"><svg class="size-5" aria-hidden="true"><use href="#i-check"/></svg> Check your inbox to confirm your subscription.</p>
      </form>
    </div>
  </div>
</section>
@endif
