<script setup>
import { useForm } from '@inertiajs/vue3'
import MusicLayout from '@/Layouts/MusicLayout.vue'

const form = useForm({
    title: '',
    artist: '',
    display: true,
    image: null,
    music: null,
})

function submit() {
    form.post(route('tracks.store'))
}
</script>

<template>
    <MusicLayout title="Ajouter une musique">
        <template #title>
            Ajouter une musique
        </template>

        <template #content>
            <form @submit.prevent="submit" class="max-w-lg space-y-5">
                <div>
                    <label class="block mb-1 text-sm font-medium">Titre</label>
                    <input v-model="form.title" type="text" required class="w-full rounded-lg border-gray-300" />
                    <p v-if="form.errors.title" class="text-red-600 text-sm mt-1">{{ form.errors.title }}</p>
                </div>

                <div>
                    <label class="block mb-1 text-sm font-medium">Artiste</label>
                    <input v-model="form.artist" type="text" required class="w-full rounded-lg border-gray-300" />
                    <p v-if="form.errors.artist" class="text-red-600 text-sm mt-1">{{ form.errors.artist }}</p>
                </div>

                <div>
                    <label class="block mb-1 text-sm font-medium">Image</label>
                    <input type="file" accept="image/*" required @input="form.image = $event.target.files[0]" />
                    <p v-if="form.errors.image" class="text-red-600 text-sm mt-1">{{ form.errors.image }}</p>
                </div>

                <div>
                    <label class="block mb-1 text-sm font-medium">Fichier audio (mp3 ou wav)</label>
                    <input type="file" accept=".mp3,.wav" required @input="form.music = $event.target.files[0]" />
                    <p v-if="form.errors.music" class="text-red-600 text-sm mt-1">{{ form.errors.music }}</p>
                </div>

                <div class="flex items-center gap-2">
                    <input v-model="form.display" type="checkbox" id="display" class="rounded" />
                    <label for="display" class="text-sm">Afficher la musique</label>
                </div>

                <progress v-if="form.progress" :value="form.progress.percentage" max="100" class="w-full"></progress>

                <button type="submit" :disabled="form.processing"
                    class="bg-pink-600 hover:bg-pink-700 text-white px-5 py-2 rounded-lg disabled:opacity-50">
                    Ajouter
                </button>
            </form>
        </template>
    </MusicLayout>
</template>