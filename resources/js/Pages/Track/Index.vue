<script setup>
import { ref, computed, onUnmounted } from 'vue'
import MusicLayout from '@/Layouts/MusicLayout.vue'
import Track from '@/Components/Track.vue'

const props = defineProps({
    tracks: Array,
})

// Recherche
const search = ref('')

const filteredTracks = computed(() =>
    props.tracks.filter(t =>
        t.title.toLowerCase().includes(search.value.toLowerCase()) ||
        t.artist.toLowerCase().includes(search.value.toLowerCase())
    )
)

// Lecture audio
let audio = null
const currentTrack = ref(null)

function play(track) {
    if (audio) {
        audio.pause()
    }

    // Si on reclique sur la même musique : on l'arrête
    if (currentTrack.value && currentTrack.value.id === track.id) {
        currentTrack.value = null
        audio = null
        return
    }

    audio = new Audio(track.music)
    audio.play()
    currentTrack.value = track
}

// Quand on quitte la page : on coupe la musique
onUnmounted(() => {
    if (audio) {
        audio.pause()
    }
})
</script>

<template>
    <MusicLayout title="Musiques">
        <template #title>
            Musiques
        </template>

        <template #content>
            <input
                v-model="search"
                type="text"
                placeholder="Rechercher un titre ou un artiste..."
                class="w-full mb-6 rounded-lg border-gray-300"
            />

            <p v-if="currentTrack" class="mb-4 text-pink-600 font-medium">
                ▶ En cours : {{ currentTrack.title }} — {{ currentTrack.artist }}
            </p>

            <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                <Track
                    v-for="track in filteredTracks"
                    :key="track.id"
                    :track="track"
                    @play="play"
                />
            </div>
        </template>
    </MusicLayout>
</template>