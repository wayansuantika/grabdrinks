{{-- Shown until confirmed; remembered 30 days via the gd_age cookie. Content stays in the DOM for crawlers. --}}
<div id="age-gate" class="age-gate fixed inset-0 z-[60] place-items-end bg-lava-900/80 p-0 sm:place-items-center sm:p-6"
     role="dialog" aria-modal="true" aria-labelledby="age-title" aria-describedby="age-desc">
  <div class="w-full max-w-md overflow-hidden rounded-t-photo bg-paper shadow-lift sm:rounded-photo">
    <div class="ph h-36 sm:h-40" style="--ph-sky:#F7C873;--ph-sky2:#DD5B2E;--ph-sea:#6B2A3A;--ph-sea2:#2A1C17" aria-hidden="true"></div>
    <div class="is-adult px-6 pb-7 pt-6 sm:px-8">
      <p class="eyebrow text-sunset-600">Welcome to grabdrinks</p>
      <h2 id="age-title" class="mt-2 text-display-sm sm:text-[1.875rem]">Are you 21 or older?</h2>
      <p id="age-desc" class="mt-2 text-ink-soft">Our recipes and shop links are for adults of legal drinking age in Indonesia. We will remember your answer on this device for 30 days.</p>
      <div class="mt-6 grid gap-3">
        <button type="button" class="btn btn-primary btn-lg w-full" data-age-yes autofocus>Yes, I am 21 or older</button>
        <button type="button" class="btn btn-outline btn-lg w-full" data-age-no>No, I am under 21</button>
      </div>
      <p class="mt-4 text-xs text-ink-soft">By entering you agree to our <a href="{{ url('/privacy') }}" class="link">privacy policy</a>. Please drink responsibly.</p>
    </div>
    <div class="is-underage px-6 pb-8 pt-6 sm:px-8" role="alert">
      <h2 class="text-display-sm">Come back when you are 21.</h2>
      <p class="mt-2 text-ink-soft">Thanks for being honest. grabdrinks is for adults only. Our responsible drinking page explains why.</p>
      <a href="{{ url('/responsible-drinking') }}" class="btn btn-ink mt-6 w-full">Read about responsible drinking</a>
    </div>
  </div>
</div>
