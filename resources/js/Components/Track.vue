<script setup>
import { Link } from '@inertiajs/vue3'

defineProps({
    track: Object,
})

const emit = defineEmits(['play'])
</script>

<template>
    <div
        @click="emit('play', track)"
        class="bg-white rounded-lg shadow p-3 cursor-pointer hover:scale-105 transition"
    >
        <img :src="track.image" :alt="track.title" class="w-full aspect-square object-cover rounded" />
        <p class="font-semibold mt-2">{{ track.title }}</p>
        <p class="text-sm text-gray-500">{{ track.artist }}</p>

        <div v-if="$page.props.isAdmin" class="flex gap-2 mt-3">
            <Link
                :href="route('tracks.edit', track.uuid)"
                @click.stop
                class="bg-green-500 hover:bg-green-700 text-white text-sm px-3 py-1 rounded"
            >
                Modifier
            </Link>
            <Link
                :href="route('tracks.destroy', track.uuid)"
                method="delete"
                as="button"
                preserve-scroll
                @click.stop
                class="bg-red-500 hover:bg-red-700 text-white text-sm px-3 py-1 rounded"
            >
                Supprimer
            </Link>
        </div>
    </div>
</template>