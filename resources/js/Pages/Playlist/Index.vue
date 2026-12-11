<script setup>
import { Link } from '@inertiajs/vue3'
import MusicLayout from '@/Layouts/MusicLayout.vue'

defineProps({
    playlists: Array,
})
</script>

<template>
    <MusicLayout title="Mes playlists">
        <template #title>
            Mes playlists
        </template>

        <template #content>
            <Link
                :href="route('playlists.create')"
                class="inline-block mb-6 bg-pink-600 hover:bg-pink-700 text-white px-4 py-2 rounded-lg"
            >
                Créer une playlist
            </Link>

            <p v-if="playlists.length === 0" class="text-gray-500">
                Tu n'as pas encore de playlist.
            </p>

            <div
                v-for="playlist in playlists"
                :key="playlist.uuid"
                class="flex items-center justify-between bg-white rounded-lg shadow p-4 mb-3"
            >
                <div>
                    <p class="font-semibold">{{ playlist.title }}</p>
                    <p class="text-sm text-gray-500">{{ playlist.tracks_count }} musique(s)</p>
                </div>

                <div class="flex gap-2">
                    <Link
                        :href="route('playlists.edit', playlist.uuid)"
                        class="bg-green-500 hover:bg-green-700 text-white text-sm px-3 py-1 rounded"
                    >
                        Modifier
                    </Link>
                    <Link
                        :href="route('playlists.destroy', playlist.uuid)"
                        method="delete"
                        as="button"
                        preserve-scroll
                        class="bg-red-500 hover:bg-red-700 text-white text-sm px-3 py-1 rounded"
                    >
                        Supprimer
                    </Link>
                </div>
            </div>
        </template>
    </MusicLayout>
</template>