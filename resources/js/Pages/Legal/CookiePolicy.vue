<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { Link } from '@inertiajs/vue3';

const props = defineProps({
    sessionCookie: { type: String, default: 'laravel_session' },
});

const lastUpdate = '9 dicembre 2026';

const openPreferences = () => window.openCookiePreferences && window.openCookiePreferences();

const technical = [
    { name: props.sessionCookie, purpose: 'Mantiene la sessione di navigazione (necessario al funzionamento del sito)', duration: '2 ore' },
    { name: 'XSRF-TOKEN', purpose: 'Protezione dei moduli da attacchi CSRF (sicurezza)', duration: '2 ore' },
    { name: 'cookie_consent (localStorage)', purpose: 'Memorizza la tua scelta sui cookie', duration: '6 mesi' },
];

const statistics = [
    { name: '_ga, _ga_*', provider: 'Google Ireland Ltd. – Google Analytics 4', purpose: 'Statistiche aggregate sulle visite (pagine viste, durata, provenienza)', duration: 'fino a 2 anni', link: 'https://policies.google.com/privacy?hl=it' },
    { name: '_hjSessionUser_*, _hjSession_*', provider: 'Hotjar Ltd. (Malta)', purpose: 'Analisi dell\'utilizzo delle pagine (mappe di calore, interazioni)', duration: 'da 30 minuti a 1 anno', link: 'https://www.hotjar.com/legal/policies/privacy/' },
];
</script>

<template>
    <AppLayout title="Cookie Policy">
        <div class="bg-white">
            <article class="prose mx-auto max-w-3xl px-6 py-12 lg:px-8">
                <h1>Cookie Policy</h1>
                <p>Ultimo aggiornamento: {{ lastUpdate }}</p>

                <p>
                    I cookie sono piccoli file di testo che i siti visitati salvano sul dispositivo dell'utente. Questa
                    pagina descrive quali cookie e strumenti analoghi utilizza il sito dello Studio Legale Avv. Giuseppe
                    Inglese, ai sensi dell'art. 122 del Codice Privacy e delle Linee guida del Garante del 10 giugno 2021.
                    Per le informazioni generali sul trattamento dei dati consulta la
                    <Link :href="route('privacy')">Privacy Policy</Link>.
                </p>

                <h2>Cookie tecnici (sempre attivi)</h2>
                <p>Sono necessari al funzionamento del sito e non richiedono il consenso.</p>
                <div class="overflow-x-auto">
                    <table>
                        <thead><tr><th>Nome</th><th>Finalità</th><th>Durata</th></tr></thead>
                        <tbody>
                            <tr v-for="c in technical" :key="c.name"><td><code>{{ c.name }}</code></td><td>{{ c.purpose }}</td><td>{{ c.duration }}</td></tr>
                        </tbody>
                    </table>
                </div>

                <h2>Cookie statistici di terze parti (solo con consenso)</h2>
                <p>
                    Vengono installati <strong>solo se clicchi "Accetta"</strong> nel banner. Se rifiuti o chiudi il banner
                    con la X, questi strumenti non vengono caricati.
                </p>
                <div class="overflow-x-auto">
                    <table>
                        <thead><tr><th>Nome</th><th>Fornitore</th><th>Finalità</th><th>Durata</th></tr></thead>
                        <tbody>
                            <tr v-for="c in statistics" :key="c.name">
                                <td><code>{{ c.name }}</code></td>
                                <td><a :href="c.link" target="_blank" rel="noopener">{{ c.provider }}</a></td>
                                <td>{{ c.purpose }}</td>
                                <td>{{ c.duration }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <p>Il sito non utilizza cookie di profilazione o pubblicitari.</p>

                <h2>Contenuti di terze parti</h2>
                <p>
                    La mappa di OpenStreetMap e i caratteri tipografici di Bunny Fonts vengono caricati dai server dei
                    rispettivi fornitori, che ricevono l'indirizzo IP del visitatore ma non installano cookie di profilazione.
                </p>

                <h2>Come gestire le tue preferenze</h2>
                <p>
                    Puoi modificare o revocare il consenso in qualsiasi momento:
                    <button type="button" class="font-semibold underline" @click="openPreferences">apri le preferenze cookie</button>
                    (lo stesso link è presente in fondo a ogni pagina). La scelta viene richiesta di nuovo dopo 6 mesi.
                </p>
                <p>
                    Puoi inoltre cancellare o bloccare i cookie dalle impostazioni del tuo browser, ad esempio
                    <a href="https://support.google.com/chrome/answer/95647?hl=it" target="_blank" rel="noopener">Chrome</a>,
                    <a href="https://support.mozilla.org/it/kb/protezione-antitracciamento-avanzata-firefox-desktop" target="_blank" rel="noopener">Firefox</a>,
                    <a href="https://support.apple.com/it-it/guide/safari/sfri11471/mac" target="_blank" rel="noopener">Safari</a>,
                    <a href="https://support.microsoft.com/it-it/microsoft-edge/eliminare-i-cookie-in-microsoft-edge-63947406-40ac-c3b8-57b9-2a946a29ae09" target="_blank" rel="noopener">Edge</a>.
                    Per Google Analytics è disponibile anche il
                    <a href="https://tools.google.com/dlpage/gaoptout?hl=it" target="_blank" rel="noopener">componente di disattivazione</a>.
                </p>

                <h2>Titolare del trattamento</h2>
                <p>
                    Avv. Giuseppe Inglese – Via alla Porta degli Archi 3, 16121 Genova –
                    <a href="mailto:segreteria@avvocatoinglese.it">segreteria@avvocatoinglese.it</a>
                </p>
            </article>
        </div>
    </AppLayout>
</template>
