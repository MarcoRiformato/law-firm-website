<template>
<AppLayout title="Contatti">
<div class="relative isolate bg-white">
    <div class="mx-auto grid max-w-7xl grid-cols-1 lg:grid-cols-2">
    <div class="relative px-6 pb-20 pt-16 sm:pt-16 lg:static lg:px-8 lg:py-16">
        <div class="mx-auto max-w-xl lg:mx-0 lg:max-w-lg">
        <div class="absolute inset-y-0 left-0 -z-10 w-full overflow-hidden bg-gray-100 ring-1 ring-gray-900/10 lg:w-1/2">
            <svg class="absolute inset-0 h-full w-full stroke-gray-200 [mask-image:radial-gradient(100%_100%_at_top_right,white,transparent)]" aria-hidden="true">
            <defs>
                <pattern id="83fd4e5a-9d52-42fc-97b6-718e5d7ee527" width="200" height="200" x="100%" y="-1" patternUnits="userSpaceOnUse">
                <path d="M130 200V.5M.5 .5H200" fill="none" />
                </pattern>
            </defs>
            <rect width="100%" height="100%" stroke-width="0" fill="white" />
            <svg x="100%" y="-1" class="overflow-visible fill-gray-50">
                <path d="M-470.5 0h201v201h-201Z" stroke-width="0" />
            </svg>
            <rect width="100%" height="100%" stroke-width="0" fill="url(#83fd4e5a-9d52-42fc-97b6-718e5d7ee527)" />
            </svg>
        </div>
        <h2 class="text-3xl font-bold tracking-tight text-gray-900">Contattaci</h2>
        <p class="mt-6 text-lg leading-8 text-gray-600">Il nostro studio crede molto nel rapporto umano con i clienti, per questo ti invitiamo a contattarci per fissare un appuntamento e valutare come possiamo aiutarti al meglio.</p>
        <dl class="mt-10 space-y-4 text-base leading-7 text-gray-600">
            <div class="flex gap-x-4">
            <dt class="flex-none">
                <span class="sr-only">Indirizzo</span>
                <BuildingOffice2Icon class="h-7 w-6 text-gray-400" aria-hidden="true" />
            </dt>
            <dd>Via alla Porta degli Archi 3<br />Genova, GE 16121</dd>
            </div>
            <div class="flex gap-x-4">
            <dt class="flex-none">
                <span class="sr-only">Numero di telefono</span>
                <PhoneIcon class="h-7 w-6 text-gray-400" aria-hidden="true" />
            </dt>
            <dd>010 541259</dd>
            </div>
            <div class="flex gap-x-4">
            <dt class="flex-none">
                <span class="sr-only">Email</span>
                <EnvelopeIcon class="h-7 w-6 text-gray-400" aria-hidden="true" />
            </dt>
            <dd><a class="hover:text-gray-900" href="mailto:segreteria@avvocatoinglese.it">segreteria@avvocatoinglese.it</a></dd>
            </div>
        </dl>
        </div>
    </div>
    <div class="px-6 pb-24 pt-16 sm:pb-32 lg:px-8 lg:py-16">
        <div class="mx-auto max-w-xl lg:mr-0 lg:max-w-lg">
            <ContactForm />
        </div>
    </div>
    </div>
</div>
</AppLayout>
</template>
  
<script setup>
import BuildingOffice2Icon from '@heroicons/vue/24/outline/BuildingOffice2Icon';
import EnvelopeIcon from '@heroicons/vue/24/outline/EnvelopeIcon';
import PhoneIcon from '@heroicons/vue/24/outline/PhoneIcon';import AppLayout from '@/Layouts/AppLayout.vue';
import ContactForm from '@/Components/ContactForm.vue';
</script>