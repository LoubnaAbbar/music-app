<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import Welcome from '@/Components/Welcome.vue';
import { Link } from '@inertiajs/vue3'
</script>

<template>
    <AppLayout title="Dashboard">
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Dashboard
            </h2>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                    <div class="p-6 flex flex-wrap gap-4">
    <Link :href="route('api-keys.index')" class="bg-pink-600 hover:bg-pink-700 text-white px-4 py-2 rounded-lg">
        🔑 Mes clés API
    </Link>
    <Link :href="route('playlists.index')" class="bg-gray-800 hover:bg-gray-900 text-white px-4 py-2 rounded-lg">
        🎵 Mes playlists
    </Link>
    <Link :href="route('tracks.index')" class="bg-gray-800 hover:bg-gray-900 text-white px-4 py-2 rounded-lg">
        Musiques
    </Link>
</div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
