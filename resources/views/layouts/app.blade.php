@php
    $seo = array_merge(['title' => 'GrabDrinks', 'description' => '', 'canonical' => url()->current(), 'robots' => 'index,follow', 'og_image' => null, 'og_type' => 'website'], $seo ?? []);
@endphp
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $seo['title'] }}</title>
    <meta name="description" content="{{ $seo['description'] }}">
    <meta name="robots" content="{{ $seo['robots'] }}">
    <link rel="canonical" href="{{ $seo['canonical'] }}">
    <meta property="og:site_name" content="GrabDrinks">
    <meta property="og:title" content="{{ $seo['title'] }}">
    <meta property="og:description" content="{{ $seo['description'] }}">
    <meta property="og:type" content="{{ $seo['og_type'] }}">
    <meta property="og:url" content="{{ $seo['canonical'] }}">
    @if ($seo['og_image'])<meta property="og:image" content="{{ $seo['og_image'] }}">@endif
    <meta name="twitter:card" content="summary_large_image">
    <meta name="theme-color" content="#FFFFFF">
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <script>
        window.GD = {!! json_encode(['ga4' => $site['ga4_id'], 'ageCookie' => $site['age_cookie'], 'ageDays' => $site['age_days'], 'consentCookie' => $site['consent_cookie'], 'consentDays' => $site['consent_days']], JSON_HEX_TAG) !!};
        (function (d) {
            var c = d.cookie, r = d.documentElement;
            if (!/(?:^|; )gd_age=1/.test(c)) r.classList.add('age-pending');
            if (!/(?:^|; )gd_consent=(granted|denied)/.test(c)) r.classList.add('consent-pending');
        })(document);
    </script>
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @foreach ($jsonLd ?? [] as $ld)
        <script type="application/ld+json">{!! json_encode($ld, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
    @endforeach
</head>
<body class="min-h-screen">
    @include('partials.sprite')
    @include('partials.header')

    <main id="main" @isset($pageview) data-ga-pageview="{{ $pageview['event'] }}" data-ga="{{ json_encode($pageview['params']) }}" @endisset>
        @yield('content')
    </main>

    @include('partials.footer')
    @include('partials.age-gate')
    @include('partials.consent')
</body>
</html>
