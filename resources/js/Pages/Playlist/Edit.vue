<script setup>
import { useForm } from '@inertiajs/vue3'
import MusicLayout from '@/Layouts/MusicLayout.vue'

const props = defineProps({
    playlist: Object,
    tracks: Array,
})

const form = useForm({
    title: props.playlist.title,
    tracks: props.playlist.tracks.map(track => track.uuid),
})

function submit() {
    form.put(route('playlists.update', props.playlist.uuid))
}
</script>

<template>
    <MusicLayout title="Modifier la playlist">
        <template #title>
            Modifier « {{ playlist.title }} »
        </template>

        <template #content>
            <form @submit.prevent="submit" class="max-w-lg space-y-5">
                <div>
                    <label class="block mb-1 text-sm font-medium">Titre</label>
                    <input v-model="form.title" type="text" required class="w-full rounded-lg border-gray-300" />
                    <p v-if="form.errors.title" class="text-red-600 text-sm mt-1">{{ form.errors.title }}</p>
                </div>

                <div>
                    <p class="mb-2 text-sm font-medium">Musiques</p>
                    <label v-for="track in tracks" :key="track.uuid" class="flex items-center gap-2 mb-1">
                        <input v-model="form.tracks" type="checkbox" :value="track.uuid" class="rounded" />
                        {{ track.title }} <span class="text-gray-400 text-sm">— {{ track.artist }}</span>
                    </label>
                    <p v-if="form.errors.tracks" class="text-red-600 text-sm mt-1">{{ form.errors.tracks }}</p>
                </div>

                <button type="submit" :disabled="form.processing"
                    class="bg-pink-600 hover:bg-pink-700 text-white px-5 py-2 rounded-lg disabled:opacity-50">
                    Modifier la playlist
                </button>
            </form>
        </template>
    </MusicLayout>
</template>