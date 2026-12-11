<script setup>
import { ref, onMounted } from 'vue';

/*
 * Self-hosted cookie consent banner.
 *
 * - Technical cookies (session, CSRF) need no consent.
 * - Statistics tools (Google Analytics 4, Hotjar) are injected ONLY after the
 *   visitor clicks "Accetta". Rejecting (or closing with the X) loads nothing.
 * - The choice is stored in localStorage for 6 months, then asked again
 *   (Garante Privacy, "Linee guida cookie e altri strumenti di tracciamento", 10/06/2021).
 * - The footer link "Preferenze cookie" reopens the banner (window.openCookiePreferences).
 */

const STORAGE_KEY = 'cookie_consent';
const CONSENT_VERSION = 1;
const MAX_AGE_MS = 180 * 24 * 60 * 60 * 1000;

const visible = ref(false);

function readConsent() {
    try {
        const raw = window.localStorage.getItem(STORAGE_KEY);
        if (!raw) return null;
        const data = JSON.parse(raw);
        if (data.v !== CONSENT_VERSION || Date.now() - data.ts > MAX_AGE_MS) return null;
        return data;
    } catch (e) {
        return null;
    }
}

function saveConsent(statistics) {
    try {
        window.localStorage.setItem(STORAGE_KEY, JSON.stringify({ v: CONSENT_VERSION, ts: Date.now(), statistics }));
    } catch (e) {
        // storage unavailable: the banner will simply be shown again next visit
    }
}

let statsLoaded = false;

function loadStatistics() {
    if (statsLoaded) return;
    statsLoaded = true;
    const cfg = window.siteConsentConfig || {};

    if (cfg.gaId) {
        const s = document.createElement('script');
        s.async = true;
        s.src = `https://www.googletagmanager.com/gtag/js?id=${encodeURIComponent(cfg.gaId)}`;
        document.head.appendChild(s);
        window.dataLayer = window.dataLayer || [];
        window.gtag = function () { window.dataLayer.push(arguments); };
        window.gtag('js', new Date());
        window.gtag('config', cfg.gaId);
    }

    if (cfg.hotjarId) {
        (function (h, o, t, j, a, r) {
            h.hj = h.hj || function () { (h.hj.q = h.hj.q || []).push(arguments); };
            h._hjSettings = { hjid: Number(cfg.hotjarId), hjsv: 6 };
            a = o.getElementsByTagName('head')[0];
            r = o.createElement('script'); r.async = 1;
            r.src = t + h._hjSettings.hjid + j + h._hjSettings.hjsv;
            a.appendChild(r);
        })(window, document, 'https://static.hotjar.com/c/hotjar-', '.js?sv=');
    }
}

function deleteStatisticsCookies() {
    const domain = window.location.hostname;
    const parts = domain.split('.');
    const baseDomain = parts.length > 1 ? '.' + parts.slice(-2).join('.') : domain;
    document.cookie.split(';').forEach((c) => {
        const name = c.split('=')[0].trim();
        if (/^(_ga|_gid|_gat|_hj)/.test(name)) {
            [domain, baseDomain, ''].forEach((d) => {
                document.cookie = `${name}=; expires=Thu, 01 Jan 1970 00:00:00 GMT; path=/${d ? '; domain=' + d : ''}`;
            });
        }
    });
}

function accept() {
    saveConsent(true);
    visible.value = false;
    loadStatistics();
}

function reject() {
    const previous = readConsent();
    saveConsent(false);
    visible.value = false;
    if (previous && previous.statistics) {
        // Consent withdrawn: remove cookies and reload so the scripts are gone.
        deleteStatisticsCookies();
        window.location.reload();
    }
}

onMounted(() => {
    window.openCookiePreferences = () => { visible.value = true; };
    const consent = readConsent();
    if (!consent) {
        visible.value = true;
    } else if (consent.statistics) {
        loadStatistics();
    }
});
</script>

<template>
    <div
        v-if="visible"
        class="fixed inset-x-0 bottom-0 z-[100] p-3 sm:p-4"
        role="dialog"
        aria-live="polite"
        aria-label="Informativa sui cookie"
    >
        <div class="relative mx-auto max-w-3xl rounded-lg border border-gray-200 bg-white p-4 pr-10 text-sm text-gray-800 shadow-2xl sm:p-5 sm:pr-12">
            <button
                type="button"
                class="absolute right-2 top-2 rounded p-1 text-gray-500 hover:text-gray-800"
                aria-label="Chiudi e rifiuta i cookie non tecnici"
                @click="reject"
            >✕</button>
            <p class="mb-3">
                Questo sito utilizza cookie tecnici necessari al funzionamento e, solo con il tuo consenso,
                cookie statistici di terze parti (Google Analytics, Hotjar) per capire come viene usato il sito.
                Puoi accettare o rifiutare; chiudendo il banner con la X rifiuti i cookie non tecnici.
                Puoi cambiare idea in qualsiasi momento dal link "Preferenze cookie" in fondo alla pagina.
                Maggiori informazioni nella <a :href="route('cookies')" class="underline">Cookie Policy</a>.
            </p>
            <div class="flex flex-col gap-2 sm:flex-row sm:justify-end">
                <button type="button" class="rounded border border-gray-800 px-4 py-2 font-semibold text-gray-900 hover:bg-gray-100" @click="reject">
                    Rifiuta
                </button>
                <button type="button" class="rounded border border-gray-800 bg-gray-900 px-4 py-2 font-semibold text-white hover:bg-gray-700" @click="accept">
                    Accetta
                </button>
            </div>
        </div>
    </div>
</template>
