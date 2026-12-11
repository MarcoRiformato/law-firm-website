<template>
    <AppLayout title="Indice appalti">
    <div class="text-center pb-12">
    <h1 class="text-3xl py-4">Partenariato Pubblico-Privato e Project Financing</h1>
    <div class="divide-y divide-gray-200 overflow-hidden rounded-lg shadow sm:grid sm:grid-cols-2 sm:gap-px sm:divide-y-0 mx-8 my-4">
    <div
    @click="$inertia.visit(route(action.href))"
    v-for="(action, actionIdx) in servizi" class="bg-base-200 cursor-pointer" :key="action.title" :class="[actionIdx === 0 ? 'rounded-tl-lg rounded-tr-lg sm:rounded-tr-none' : '', actionIdx === 1 ? 'sm:rounded-tr-lg' : '', actionIdx === servizi.length - 2 ? 'sm:rounded-bl-lg' : '', actionIdx === servizi.length - 1 ? 'rounded-bl-lg rounded-br-lg sm:rounded-bl-none' : '', 'group relative p-6 focus-within:ring-2 focus-within:ring-inset focus-within:ring-indigo-500']" 
    
    >
      <div>
        <span :class="[action.iconBackground, action.iconForeground, 'inline-flex rounded-lg p-3 ring-4 ring-white']">
          <component :is="action.icon" class="h-6 w-6" aria-hidden="true" />
        </span>
      </div>
      <div class="mt-8 ">
        <h3 class="text-base font-semibold leading-6" >
            <!-- Extend touch target to entire panel -->
            <span class="absolute inset-0" aria-hidden="true" />
            {{ action.title }}
        </h3>
        <p class="mt-2 text-sm">{{ action.description }}</p>
      </div>
      <span class="pointer-events-none absolute right-6 top-6 group-hover:text-gray-400" aria-hidden="true">
        <svg class="h-6 w-6" fill="currentColor" viewBox="0 0 24 24">
          <path d="M20 4h1a1 1 0 00-1-1v1zm-1 12a1 1 0 102 0h-2zM8 3a1 1 0 000 2V3zM3.293 19.293a1 1 0 101.414 1.414l-1.414-1.414zM19 4v12h2V4h-2zm1-1H8v2h12V3zm-.707.293l-16 16 1.414 1.414 16-16-1.414-1.414z" />
        </svg>
      </span>
    </div>
  </div>
  </div>
    </AppLayout>
  </template>
      
  <script setup>
  import AppLayout from '@/Layouts/AppLayout.vue';
  import BuildingLibraryIcon from '@heroicons/vue/24/outline/BuildingLibraryIcon';
import ChatBubbleLeftRightIcon from '@heroicons/vue/24/outline/ChatBubbleLeftRightIcon';
import HandThumbUpIcon from '@heroicons/vue/24/outline/HandThumbUpIcon';
import MagnifyingGlassIcon from '@heroicons/vue/24/outline/MagnifyingGlassIcon';const navigateToSecondary = () => {
    window.location.href = 'services/secondaryIndex';
  };
  
  const servizi = [
    {
      title: 'Gestione di Contenziosi presso TAR e Consiglio di Stato',
      icon: BuildingLibraryIcon,
      iconForeground: 'text-teal-700',
      iconBackground: 'bg-teal-50',
      href: 'contenziosi_tar',
      description: 'Assistenza nelle controversie concernenti la legittimità degli atti di gara nonché di provvedimenti di ammissione, esclusione e aggiudicazione di appalti e concessioni. '
    },
    {
      title: 'Assistenza Legale in Contenziosi Civili',
      icon: ChatBubbleLeftRightIcon,
      iconForeground: 'text-purple-700',
      iconBackground: 'bg-purple-50',
      href: 'contenziosi_civili',
      description: 'Controversie innanzi a Tribunale, Corte d\'Appello e Cassazione relative all\'esecuzione di appalti pubblici e privati, adempimento, riserve, risoluzione e recesso del contratto, responsabilità per danni e richieste di risarcimento.'
    },
    {
      title: 'Servizi di Arbitrato per Appalti e Lavori Pubblici',
      icon: HandThumbUpIcon,
      iconForeground: 'text-sky-700',
      iconBackground: 'bg-sky-50',
      href: 'arbitrato-appalti',
      description: 'Assistenza in controversie arbitrali nonché svolgimento dell’incarico di Arbitro nei procedimenti gestiti anche dalle Camere Arbitrali di Milano e Roma nonché dalla Camera Arbitrale dei Lavori Pubblici.'
    },
    {
      title: 'Assistenza Legale nei Procedimenti ANAC',
      icon: MagnifyingGlassIcon,
      iconForeground: 'text-yellow-700',
      iconBackground: 'bg-yellow-50',
      href: 'procedimenti_anac',
      description: 'Assistenza nei diversi procedimenti davanti all’Autorità Nazionale Anticorruzione - ANAC.'
    }
  ]
  </script>