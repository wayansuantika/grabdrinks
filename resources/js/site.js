// Age gate, cookie consent and analytics. Server HTML never contains a Google tag:
// GA4 is injected only after the visitor accepts analytics cookies.
const cfg = () => window.GD || {};

export function getCookie(name) {
    const m = document.cookie.match(new RegExp('(?:^|; )' + name + '=([^;]*)'));
    return m ? decodeURIComponent(m[1]) : null;
}

function setCookie(name, value, days) {
    const secure = location.protocol === 'https:' ? '; Secure' : '';
    document.cookie = `${name}=${encodeURIComponent(value)}; Max-Age=${days * 86400}; Path=/; SameSite=Lax${secure}`;
}

export function loadGa() {
    const id = cfg().ga4;
    if (!id || window.gdGaLoaded) return;
    window.dataLayer = window.dataLayer || [];
    window.gtag = function () { window.dataLayer.push(arguments); };
    window.gtag('js', new Date());
    window.gtag('config', id, { anonymize_ip: true });
    const s = document.createElement('script');
    s.async = true;
    s.src = 'https://www.googletagmanager.com/gtag/js?id=' + encodeURIComponent(id);
    document.head.appendChild(s);
    window.gdGaLoaded = true;
}

export function track(name, params = {}) {
    if (!window.gdGaLoaded || !window.gtag) return; // nothing is queued before consent
    window.gtag('event', name, { ...params, transport_type: 'beacon' });
}

function setInert(on) {
    document.querySelectorAll('body > header, body > main, body > footer, .skip-link, .cookie-banner').forEach((el) => {
        if (on) el.setAttribute('inert', ''); else el.removeAttribute('inert');
    });
}

export function initSite() {
    const root = document.documentElement;
    if (root.classList.contains('age-pending')) {
        setInert(true);
        document.querySelector('[data-age-yes]')?.focus();
    }

    document.addEventListener('click', (e) => {
        const yes = e.target.closest('[data-age-yes]');
        if (yes) {
            setCookie(cfg().ageCookie || 'gd_age', '1', cfg().ageDays || 30);
            root.classList.remove('age-pending');
            setInert(false);
            return;
        }
        const no = e.target.closest('[data-age-no]');
        if (no) {
            no.closest('.age-gate')?.classList.add('underage');
            return;
        }
        const consent = e.target.closest('[data-consent]');
        if (consent) {
            const v = consent.dataset.consent === 'granted' ? 'granted' : 'denied';
            setCookie(cfg().consentCookie || 'gd_consent', v, cfg().consentDays || 180);
            root.classList.remove('consent-pending');
            if (v === 'granted') loadGa();
            return;
        }
        const ev = e.target.closest('[data-ga-event]');
        if (ev) {
            let params = {};
            try { params = JSON.parse(ev.dataset.ga || '{}'); } catch (err) { /* ignore */ }
            track(ev.dataset.gaEvent, params);
            if (ev.classList.contains('buy-chip')) {
                ev.classList.add('is-opened');
                setTimeout(() => ev.classList.remove('is-opened'), 2500);
            }
        }
    });

    if (getCookie(cfg().consentCookie || 'gd_consent') === 'granted') loadGa();

    window.addEventListener('load', () => {
        const main = document.querySelector('[data-ga-pageview]');
        if (main) {
            try { track(main.dataset.gaPageview, JSON.parse(main.dataset.ga || '{}')); } catch (err) { /* ignore */ }
        }
        const search = document.querySelector('[data-ga-search]');
        if (search) {
            try { track('search', JSON.parse(search.dataset.gaSearch)); } catch (err) { /* ignore */ }
        }
    });
}
