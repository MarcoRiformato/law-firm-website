<template>
<AppLayout title="Crea nuovo articolo">
<AdminContainer>
<div class="min-h-full">
<h1 class="text-4xl p-4">Crea nuovo articolo</h1>
<form class="px-8 bg-base-200 pb-8" @submit.prevent="submit" enctype="multipart/form-data">
<div class="space-y-12">
    <div class="border-b border-white/10 pb-12">

    <div class="mt-10 grid grid-cols-1 gap-x-6 gap-y-8 sm:grid-cols-6">
        <!-- Title & Image Upload -->
            <div class="sm:col-span-3">
                <label for="title" class="block font-medium leading-6">Titolo</label>
                <div class="mt-2">
                    <input v-model="form.title" type="text" placeholder="Scrivi il titolo" class=" input input-bordered input-primary  max-w-xs" />
                </div>
                <p v-if="form.errors.title" class="mt-1 text-sm text-red-600">{{ form.errors.title }}</p>
            </div>
            <div class="sm:col-span-3">
                <label for="cover-photo" class="block font-medium leading-6">Immagine</label>
                <div class="text-center mt-2">
                    <input @change="handleFileChange" type="file" accept="image/*" class="file-input file-input-bordered file-input-primary  max-w-xs" />
                <p v-if="form.errors.media_file" class="mt-1 text-sm text-red-600">{{ form.errors.media_file }}</p>
                    <img v-if="imagePreview" :src="imagePreview" alt="Uploaded Preview" class="mt-4 w-full h-auto" />
                </div>
            </div>

        <!-- Meta Description -->
        <div class="col-span-full">
            <label for="meta_description" class="block font-medium leading-6">Descrizione meta</label>
            <div class="mt-2">
                <textarea v-model="form.meta_description" rows="3" class="block w-full textarea textarea-primary"></textarea>
            </div>
        </div>

        <!-- Slug -->
        <div class="col-span-full">
            <label for="slug" class="block font-medium leading-6">Slug</label>
            <div class="mt-2">
                <input v-model="form.slug" type="text" placeholder="Facoltativo: generato dal titolo" class="input input-bordered input-primary w-full max-w-xs" />
            </div>
        </div>

        <!-- Body -->
        <div class="col-span-full">
            <label for="body" class="block font-medium leading-6">Articolo</label>
            <div class="mt-2 bg-white/5 rounded-md">
                <QuillEditor toolbar="full" v-model:content="form.body" contentType="html" theme="snow" />
            </div>
        </div>

        <!-- Status & Category -->
        <div class="sm:col-span-3">
            <label for="status" class="block font-medium leading-6">Stato</label>
            <div class="mt-2">
                <select v-model="form.status" class="input input-bordered input-primary w-full max-w-xs">
                    <option value="draft">In elaborazione</option>
                    <option value="published">Pubblicato</option>
                </select>
            </div>
        </div>

        <div class="sm:col-span-3">
            <label for="category_id" class="block font-medium leading-6">Categoria</label>
            <div class="mt-2">
                <select v-model="form.category_id" class="input input-bordered input-primary w-full max-w-xs">
                    <option :value="null" disabled>Seleziona una categoria</option>
                    <option v-for="category in categories" :key="category.id" :value="category.id">{{ category.name }}</option>
                </select>
            </div>
            <p v-if="!categories.length" class="mt-1 text-sm">Nessuna categoria: <a :href="route('admin.categories.create')" class="underline">creane una</a> prima di salvare l'articolo.</p>
                <p v-if="form.errors.category_id" class="mt-1 text-sm text-red-600">{{ form.errors.category_id }}</p>
        </div>

    </div>
    </div>

</div>

<div class="mt-6 flex items-center justify-between gap-x-6">
    <button @click="$inertia.visit(route('admin.articles.index'))" type="button" class="btn btn-secondary">Annulla</button>
    <button @click="submit" type="button" :disabled="form.processing" class="btn btn-primary">Salva</button>
</div>
</form>
</div>
</AdminContainer>
</AppLayout>
</template>
<script setup>
import { useForm } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import AdminContainer from '@/Pages/Admin/AdminContainer.vue';
import { ref } from 'vue';

defineProps({
    categories: { type: Array, default: () => [] },
});

const imagePreview = ref(null);
const handleFileChange = (event) => {
  form.media_file = event.target.files[0];
  imagePreview.value = form.media_file ? URL.createObjectURL(form.media_file) : null;
};


let form = useForm({
    title: '',
    meta_description: '',
    slug: '',
    body: '',
    status: 'draft',
    category_id: null,
    media_file: null
})

const submit = () => {
    form.post(route('articles.store'), {
        forceFormData: true,
        onSuccess: () => form.reset(),
    });
};


</script>
