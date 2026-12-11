<template>
  <AppLayout title="Studio Legale Giuseppe Inglese | Genova">
  <div class="bg-base-200 overflow-hidden">
    <div class="relative isolate">
  
    <Carousel/>
  
    <div class="container mx-auto px-4 py-6">
      <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        
      <div class="md:col-span-2 space-y-6">
        <div class="flex bg-neutral-content flex-col md:flex-row rounded-lg shadow-lg overflow-hidden py-5" @click="$inertia.visit(route('services.appalti'))">
          <div class="px-4">
            <h3 class="text-lg font-semibold text-primary">Appalti pubblici e privati</h3>
            <p class="mt-2">
              Lo Studio si occupa di contenziosi relativi a procedure di gara e affidamenti di appalti e concessioni davanti ai Tribunali Amministrativi Regionali e al Consiglio di Stato, prestando consulenza a enti pubblici per la predisposizione degli atti gara e lo svolgimento delle procedure, nonché a imprese, società di ingegneria e professionisti per la partecipazione e presentazione di proposte di Partenariato Pubblico Privato, anche mediante Consorzi e Raggruppamenti Temporanei di imprese (RTI/ATI). Inoltre, offre consulenza e assistenza a enti e privati per l'esecuzione di appalti e concessioni, gestione di subappalti e forniture, acquisizione di benefici fiscali (bonus edilizi), procedure concorsuali, riconoscimento delle riserve e risoluzione delle controversie tramite accordi bonari e Collegi Consultivi Tecnici.
            </p>
          </div>
        </div>

        <div class="flex bg-neutral-content flex-col md:flex-row rounded-lg shadow-lg overflow-hidden py-5" @click="$inertia.visit(route('services.difesa'))">
          <div class="px-4">
            <h3 class="text-lg font-semibold text-primary">Assistenza e difesa per enti pubblici, imprese e operatori economici</h3>
            <p class="mt-2">
              Lo Studio è specializzato nei contenziosi legati agli appalti pubblici e privati, offre assistenza completa davanti ai TAR, al Consiglio di Stato, a Tribunali civili, Corti d’Appello e Cassazione, nei giudizi arbitrali anche davanti alle diverse Camere Arbitrali nonché nei procedimenti avviati dall’ANAC, assicurando difesa qualificata ed efficace.
            </p>
          </div>
        </div>

        <div class="flex bg-neutral-content flex-col md:flex-row rounded-lg shadow-lg overflow-hidden" @click="$inertia.visit(route('services.controversie'))">
          <div class="px-4">
            <h3 class="text-lg font-semibold text-primary">Soluzioni stragiudiziali per controversie negli appalti pubblici e Collegio Consultivo Tecnico</h3>
            <p class="mt-2">
              Lo Studio offre un approccio integrato alla risoluzione stragiudiziale delle controversie negli appalti pubblici e assistenza specializzata nelle fasi di affidamento ed esecuzione, compresa l’attività del Collegio Consultivo Tecnico e il tentativo di accordo bonario sulle riserve dell'appaltatore. Ha competenze volte alla prevenzione dei conflitti e alla loro gestione efficace, garantendo il rispetto degli interessi e degli obiettivi dei propri Assistiti.
            </p>
          </div>
        </div>

        <div class="flex bg-neutral-content flex-col md:flex-row rounded-lg shadow-lg overflow-hidden" @click="$inertia.visit(route('services.partenariato'))">
          <div class="px-4">
            <h3 class="text-lg font-semibold text-primary">Partenariato Pubblico-Privato e Project Financing</h3>
            <p class="mt-2">
              Lo Studio ha maturato esperienza nella strutturazione, negoziazione e gestione di procedure di Partenariato Pubblico Privato (PPP) e in particolare di operazioni di project financing e leasing in costruendo. Garantisce assistenza per gli aspetti legali relativi allo sviluppo, al finanziamento, alla realizzazione e alla gestione di progetti di opere pubbliche e di servizi.
            </p>
          </div>
        </div>

        <div class="flex bg-neutral-content flex-col md:flex-row rounded-lg shadow-lg overflow-hidden" @click="$inertia.visit(route('services.altri'))">
          <div class="px-4">
            <h3 class="text-lg font-semibold text-primary">Altri servizi di consulenza</h3>
            <p class="mt-2">
              Lo Studio fornisce consulenza e assistenza in diversi settori del diritto amministrativo, contratti e obbligazioni, responsabilità civile, tutela e recupero del credito, diritti reali, problematiche condominiali e locatizie. Offriamo un supporto completo e personalizzato per affrontare e risolvere le questioni legali più complesse, garantendo un approccio integrato e multidisciplinare per tutelare gli interessi dei nostri Assistiti.
            </p>
          </div>
        </div>
      </div>

        <!-- Form -->
        <div class="bg-neutral-content p-4 rounded-lg shadow-lg self-start">
          <h2 class="text-xl font-bold mb-4 text-info">Se desideri un parere o hai bisogno di assistenza legale, contattaci!</h2>
          <p class="mb-4">Telefona al n. <strong>010 541259</strong> oppure compila il form</p>
          <ContactForm variant="card" />
        </div>
      </div>
    </div>
  
    <!-- Collaborato con -->
    <div class="mx-auto max-w-7xl px-6 sm:mt-8 lg:px-8 py-8">
      <h2 class="text-center text-lg font-semibold leading-8 text-secondary">Abbiamo collaborato con</h2>
      <div class="mx-auto mt-2 grid max-w-lg grid-cols-4 items-center gap-x-8 gap-y-10 sm:max-w-xl sm:grid-cols-6 sm:gap-x-10 lg:mx-0 lg:max-w-none lg:grid-cols-4 bg-white p-4 rounded-md">
        <img class="col-span-2 max-h-20 w-full object-contain lg:col-span-1" src="/logo-unige.webp" alt="Università di Genova" loading="lazy" />
        <img class="col-span-2 max-h-20 w-full object-contain lg:col-span-1" src="/logo-confedilizia.webp" alt="Confedilizia" loading="lazy" />
        <img class="col-span-2 max-h-20 w-full object-contain lg:col-span-1" src="/logo-oage.webp" alt="Ordine degli Architetti, Pianificatori, Paesaggisti e Conservatori di Genova" loading="lazy" />
        <img class="col-span-2 max-h-20 w-full object-contain sm:col-start-2 lg:col-span-1" src="/AAAL.jpg" alt="AAAL" loading="lazy" />
      </div>
    </div>
  
  
  
  </div>
  </div>
  </AppLayout>
  
  </template>
      
  <script setup>
  import AppLayout from '@/Layouts/AppLayout.vue';
  import Carousel from '../Components/Carousel.vue'
  import ContactForm from '@/Components/ContactForm.vue'
  </script>
  <style>
  
  @media (max-width: 1024px) and (min-width: 768px) {
    .hide-image {
      display: none;
    }
  }
  
  
  .quill-content h1 {
    font-size: 38px;
  }
  
  .quill-content h2 {
    font-size: 30px;
  }
  
  .quill-content h3 {
    font-size: 24px;
  }
  
  .quill-content h4 {
    font-size: 18px;
  }
  
  .quill-content a {
    text-decoration: underline;
    color: blue; /* Or any desired color for links */
  }
  
  .quill-content blockquote {
    border-left: 4px solid #ccc;
    padding-left: 15px;
  }
  
  .quill-content .ql-align-center {
    text-align: center;
  }
  
  .quill-content .ql-align-right {
    text-align: right;
  }
  
  .quill-content .ql-align-left {
    text-align: left;
  }
  
  </style>
  