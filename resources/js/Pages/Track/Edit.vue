<script setup>
import { useForm } from '@inertiajs/vue3'
import MusicLayout from '@/Layouts/MusicLayout.vue'

const props = defineProps({
    track: Object,
})

const form = useForm({
    title: props.track.title,
    artist: props.track.artist,
})

function submit() {
    form.put(route('tracks.update', props.track.uuid))
}
</script>

<template>
    <MusicLayout title="Modifier une musique">
        <template #title>
            Modifier « {{ track.title }} »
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

                <button type="submit" :disabled="form.processing"
                    class="bg-pink-600 hover:bg-pink-700 text-white px-5 py-2 rounded-lg disabled:opacity-50">
                    Modifier
                </button>
            </form>
        </template>
    </MusicLayout>
</template>