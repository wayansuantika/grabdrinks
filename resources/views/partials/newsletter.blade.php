@php($klaviyo = config('grabdrinks.klaviyo_company_id') && config('grabdrinks.klaviyo_list_id'))
@if ($klaviyo)
<section class="newsletter mx-auto max-w-page px-4 md:px-6 lg:px-8" aria-labelledby="nl-title">
  <div class="relative overflow-hidden rounded-md border border-border bg-green-100 px-5 py-6 md:px-8">
    <div class="relative grid gap-8 md:grid-cols-[1.1fr_1fr] md:items-end">
      <div>
        <p class="eyebrow text-green-800">The Friday Pour</p>
        <h2 id="nl-title" class="mt-3 font-display text-heading font-bold">One new recipe every Friday, timed for sunset.</h2>
        <p class="mt-3 max-w-md text-ink-muted">Seasonal drinks and one bar trick a week. No spam, unsubscribe in one tap.</p>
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
            <input id="nl-email" name="email" type="email" required autocomplete="email" placeholder="you@example.com" class="h-11 min-w-0 rounded-sm border-2 border-border-strong bg-white px-3 text-ink placeholder:text-ink-soft sm:flex-1">
            <button type="submit" class="btn btn-primary">Subscribe</button>
          </div>
          <p x-show="error" x-cloak class="mt-2 text-sm font-semibold">Something went wrong. Please try again.</p>
          <p class="mt-3 text-xs text-ink-muted">By subscribing you confirm you are 21 or older. We will email you once to confirm. See our <a href="{{ url('/privacy') }}" class="underline underline-offset-2">privacy policy</a>.</p>
        </div>
        <p x-show="sent" x-cloak class="flex items-center gap-2 font-semibold" role="status"><svg class="size-5" aria-hidden="true"><use href="#i-check"/></svg> Check your inbox to confirm your subscription.</p>
      </form>
    </div>
  </div>
</section>
@endif
