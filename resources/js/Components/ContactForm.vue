<script setup>
import { computed } from 'vue';
import { useForm, usePage } from '@inertiajs/vue3';

const props = defineProps({
    // 'light' for white backgrounds, 'card' for the homepage card
    variant: { type: String, default: 'light' },
});

const page = usePage();
const success = computed(() => page.props.flash?.success);

const form = useForm({
    name: '',
    surname: '',
    email: '',
    phone: '',
    message: '',
    privacy: false,
    // honeypot: must stay empty, hidden to humans
    website: '',
});

const submit = () => {
    form.post(route('send.email'), {
        preserveScroll: true,
        onSuccess: () => form.reset(),
    });
};

const inputClass = 'block w-full rounded-md border border-gray-400 bg-white px-3 py-2 text-gray-900 shadow-sm placeholder:text-gray-400 focus:border-indigo-600 focus:outline-none focus:ring-1 focus:ring-indigo-600';
</script>

<template>
    <form class="space-y-4" novalidate @submit.prevent="submit">
        <div v-if="success" class="rounded-md bg-green-50 p-3 text-sm text-green-800" role="status">
            {{ success }}
        </div>

        <div class="grid grid-cols-1 gap-4" :class="{ 'sm:grid-cols-2': props.variant === 'light' }">
            <div>
                <label for="cf-name" class="block text-sm font-semibold">Nome *</label>
                <input id="cf-name" v-model="form.name" type="text" autocomplete="given-name" required maxlength="100" :class="inputClass" placeholder="Il tuo nome">
                <p v-if="form.errors.name" class="mt-1 text-sm text-red-600">{{ form.errors.name }}</p>
            </div>
            <div>
                <label for="cf-surname" class="block text-sm font-semibold">Cognome *</label>
                <input id="cf-surname" v-model="form.surname" type="text" autocomplete="family-name" required maxlength="100" :class="inputClass" placeholder="Il tuo cognome">
                <p v-if="form.errors.surname" class="mt-1 text-sm text-red-600">{{ form.errors.surname }}</p>
            </div>
        </div>

        <div>
            <label for="cf-email" class="block text-sm font-semibold">Email *</label>
            <input id="cf-email" v-model="form.email" type="email" autocomplete="email" required maxlength="190" :class="inputClass" placeholder="La tua email">
            <p v-if="form.errors.email" class="mt-1 text-sm text-red-600">{{ form.errors.email }}</p>
        </div>

        <div v-if="props.variant === 'light'">
            <label for="cf-phone" class="block text-sm font-semibold">Telefono</label>
            <input id="cf-phone" v-model="form.phone" type="tel" autocomplete="tel" maxlength="40" :class="inputClass" placeholder="Facoltativo">
            <p v-if="form.errors.phone" class="mt-1 text-sm text-red-600">{{ form.errors.phone }}</p>
        </div>

        <div>
            <label for="cf-message" class="block text-sm font-semibold">Messaggio *</label>
            <textarea id="cf-message" v-model="form.message" rows="4" required maxlength="5000" :class="inputClass" placeholder="Il tuo messaggio" />
            <p v-if="form.errors.message" class="mt-1 text-sm text-red-600">{{ form.errors.message }}</p>
        </div>

        <!-- Honeypot anti-spam: hidden from users and screen readers -->
        <div class="absolute -left-[9999px] h-0 w-0 overflow-hidden" aria-hidden="true">
            <label for="cf-website">Lascia vuoto questo campo</label>
            <input id="cf-website" v-model="form.website" type="text" tabindex="-1" autocomplete="off">
        </div>

        <div>
            <label class="flex items-start gap-2 text-sm">
                <input v-model="form.privacy" type="checkbox" class="mt-1" required>
                <span>
                    Ho letto l'<a :href="route('privacy')" target="_blank" class="underline">informativa privacy</a>
                    e acconsento al trattamento dei miei dati per ricevere una risposta alla mia richiesta. *
                </span>
            </label>
            <p v-if="form.errors.privacy" class="mt-1 text-sm text-red-600">{{ form.errors.privacy }}</p>
        </div>

        <button type="submit" :disabled="form.processing" class="btn-primary w-full rounded px-4 py-2 font-bold text-white disabled:opacity-60">
            {{ form.processing ? 'Invio in corso…' : 'Invia richiesta' }}
        </button>
        <p class="text-xs opacity-70">* campi obbligatori</p>
    </form>
</template>
