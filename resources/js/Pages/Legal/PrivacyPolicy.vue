<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { Link } from '@inertiajs/vue3';

const lastUpdate = '11 dicembre 2026';
</script>

<template>
    <AppLayout title="Privacy Policy">
        <div class="bg-white">
            <article class="prose mx-auto max-w-3xl px-6 py-12 lg:px-8">
                <h1>Informativa sul trattamento dei dati personali</h1>
                <p><em>ai sensi degli artt. 13 e 14 del Regolamento (UE) 2016/679 ("GDPR") e del D.Lgs. 196/2003 come modificato dal D.Lgs. 101/2018</em></p>
                <p>Ultimo aggiornamento: {{ lastUpdate }}</p>

                <h2>1. Titolare del trattamento</h2>
                <p>
                    Avv. Giuseppe Inglese – Studio Legale<br>
                    Via alla Porta degli Archi 3, 16121 Genova<br>
                    P.IVA 03005360106<br>
                    Tel. +39 010 541259<br>
                    E-mail: <a href="mailto:segreteria@avvocatoinglese.it">segreteria@avvocatoinglese.it</a><br>
                    PEC: <a href="mailto:giuseppe.inglese@ordineavvgenova.it">giuseppe.inglese@ordineavvgenova.it</a>
                </p>
                <p>Il Titolare non ha nominato un Responsabile della protezione dei dati (DPO), non essendo obbligato ai sensi dell'art. 37 GDPR.</p>

                <h2>2. Ambito di applicazione</h2>
                <p>
                    La presente informativa riguarda i dati personali trattati attraverso questo sito web. Il trattamento
                    dei dati dei clienti nell'ambito del mandato professionale è oggetto di una specifica informativa
                    fornita al momento del conferimento dell'incarico.
                </p>

                <h2>3. Tipologie di dati, finalità e basi giuridiche</h2>

                <h3>a) Dati di navigazione</h3>
                <p>
                    I sistemi informatici che fanno funzionare il sito acquisiscono, nel normale esercizio, alcuni dati
                    la cui trasmissione è implicita nell'uso dei protocolli di Internet (es. indirizzo IP, data e ora della
                    richiesta, pagina richiesta, browser e sistema operativo). Sono trattati per garantire il funzionamento
                    e la sicurezza del sito e per accertare eventuali responsabilità in caso di reati informatici.
                    <br><strong>Base giuridica:</strong> legittimo interesse del Titolare (art. 6.1.f GDPR).
                    <br><strong>Conservazione:</strong> i log tecnici sono conservati per il tempo strettamente necessario,
                    di norma non oltre 30 giorni, salvo necessità di accertamento di illeciti.
                </p>

                <h3>b) Dati forniti volontariamente: modulo di contatto, e-mail, telefono</h3>
                <p>
                    Se compili il modulo di contatto o scrivi agli indirizzi indicati sul sito, trattiamo i dati che ci
                    fornisci (nome, cognome, e-mail, eventuale telefono e contenuto del messaggio) esclusivamente per
                    rispondere alla tua richiesta e, se lo desideri, per fissare un appuntamento o valutare il conferimento
                    di un incarico.
                    <br><strong>Base giuridica:</strong> esecuzione di misure precontrattuali adottate su tua richiesta
                    (art. 6.1.b GDPR).
                    <br><strong>Conservazione:</strong> per il tempo necessario a gestire la richiesta e, se non segue alcun
                    incarico, non oltre 12 mesi dall'ultimo contatto; se segue un incarico, secondo quanto indicato
                    nell'informativa per i clienti.
                </p>
                <p>
                    Ti invitiamo a <strong>non inserire nel messaggio dati particolari</strong> (es. dati relativi alla
                    salute) o <strong>dati giudiziari</strong> se non strettamente necessari: potrai fornirli in seguito,
                    nelle sedi opportune. Il conferimento dei dati contrassegnati come obbligatori è necessario per
                    ricevere una risposta.
                </p>

                <h3>c) Cookie e strumenti statistici</h3>
                <p>
                    Il sito utilizza cookie tecnici e, solo previo consenso, uno strumento statistico di terze parti
                    (Google Analytics 4). <strong>Base giuridica:</strong> consenso (art. 6.1.a GDPR e art. 122
                    Codice Privacy), revocabile in ogni momento tramite il link "Preferenze cookie" in fondo a ogni pagina.
                    Per i dettagli consulta la <Link :href="route('cookies')">Cookie Policy</Link>.
                </p>

                <h3>d) Contenuti di terze parti</h3>
                <p>
                    Per mostrare la posizione dello studio il sito incorpora una mappa di
                    <strong>OpenStreetMap</strong> (OpenStreetMap Foundation, Regno Unito) e utilizza i caratteri tipografici di
                    <strong>Bunny Fonts</strong> (BunnyWay d.o.o., Slovenia, UE). Per visualizzarli il browser si collega ai
                    server di questi fornitori, che ricevono l'indirizzo IP del visitatore. Tali servizi non installano
                    cookie di profilazione.
                    <br><strong>Base giuridica:</strong> legittimo interesse del Titolare a fornire un sito funzionale
                    (art. 6.1.f GDPR). Il Regno Unito beneficia di una decisione di adeguatezza della Commissione europea.
                </p>

                <h2>4. Modalità del trattamento e destinatari</h2>
                <p>
                    I dati sono trattati con strumenti elettronici, con misure di sicurezza adeguate, dal Titolare e dal
                    personale dello studio autorizzato e tenuto al segreto professionale. Possono essere trattati, in qualità
                    di Responsabili del trattamento ai sensi dell'art. 28 GDPR, dal fornitore che ospita il sito
                    (<strong>DigitalOcean, LLC</strong>, con server a Francoforte, UE), dal fornitore che gestisce la posta elettronica dello
                    studio e, per i soli dati statistici raccolti con il consenso, da Google Ireland Ltd. I dati non sono
                    diffusi né ceduti a terzi per finalità di marketing.
                </p>

                <h2>5. Trasferimenti extra UE</h2>
                <p>
                    Il sito è ospitato su server di DigitalOcean, LLC situati a Francoforte (Germania, Unione europea).
                    Poiché DigitalOcean, LLC ha sede negli Stati Uniti, e i servizi statistici di Google possono comportare
                    il trasferimento di dati verso gli Stati Uniti, si precisa che DigitalOcean, LLC e Google LLC aderiscono all'EU-U.S. Data
                    Privacy Framework, oggetto della decisione di adeguatezza della Commissione europea del 10 luglio 2023
                    (art. 45 GDPR); il rapporto con DigitalOcean è inoltre regolato da un accordo sul trattamento dei dati
                    (Data Processing Agreement). Gli altri dati sono trattati all'interno dello Spazio Economico Europeo o
                    in Paesi con decisione di adeguatezza.
                </p>

                <h2>6. Diritti dell'interessato</h2>
                <p>
                    Puoi esercitare in qualsiasi momento i diritti previsti dagli artt. 15-22 GDPR: accesso, rettifica,
                    cancellazione, limitazione, portabilità, opposizione al trattamento basato sul legittimo interesse e
                    revoca del consenso (senza pregiudicare la liceità del trattamento effettuato prima della revoca),
                    scrivendo a <a href="mailto:segreteria@avvocatoinglese.it">segreteria@avvocatoinglese.it</a>
                    o alla PEC sopra indicata.
                </p>
                <p>
                    Hai inoltre il diritto di proporre reclamo al Garante per la protezione dei dati personali
                    (<a href="https://www.garanteprivacy.it" target="_blank" rel="noopener">www.garanteprivacy.it</a>).
                </p>

                <h2>7. Processi decisionali automatizzati</h2>
                <p>Non sono adottati processi decisionali automatizzati né attività di profilazione ai sensi dell'art. 22 GDPR.</p>

                <h2>8. Modifiche</h2>
                <p>
                    La presente informativa può essere aggiornata; la data dell'ultima modifica è indicata in alto.
                </p>
            </article>
        </div>
    </AppLayout>
</template>
