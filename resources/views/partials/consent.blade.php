{{-- Shown after the age gate. GA4 loads only after "Accept"; Reject has equal weight. --}}
<div class="cookie-banner fixed inset-x-3 bottom-3 z-50 sm:inset-x-auto sm:bottom-6 sm:left-6 sm:max-w-md" role="region" aria-label="Cookie consent">
  <div class="rounded-card border border-line bg-paper p-5 shadow-lift">
    <p class="font-display text-lg font-semibold">A quick word on cookies</p>
    <p class="mt-1.5 text-sm text-ink-soft">We use analytics cookies to see which recipes you like. They only switch on if you say yes. <a href="{{ url('/privacy') }}" class="link">Privacy policy</a></p>
    <div class="mt-4 grid grid-cols-2 gap-3">
      <button type="button" class="btn btn-outline" data-consent="denied">Reject</button>
      <button type="button" class="btn btn-ink" data-consent="granted">Accept</button>
    </div>
  </div>
</div>
