<script setup>
import { Head, Link } from '@inertiajs/vue3'

defineProps({
    title: String,
})
</script>

<template>
    <Head :title="title" />

    <nav class="bg-gray-900 text-white">
        <div class="max-w-5xl mx-auto px-8 py-4 flex items-center justify-between">
            <Link :href="route('tracks.index')" class="text-xl font-bold"> Music App</Link>

            <div class="flex gap-6">
                <Link
                    :href="route('tracks.index')"
                    :class="route().current('tracks.*') ? 'text-pink-400' : 'hover:text-pink-300'"
                >
                    Musiques
                </Link>
                                    <Link v-if="$page.props.isAdmin" :href="route('tracks.create')" class="hover:text-pink-300">
                    Ajouter
                </Link>

                                <Link
                    v-if="$page.props.auth.user"
                    :href="route('playlists.index')"
                    :class="route().current('playlists.*') ? 'text-pink-400' : 'hover:text-pink-300'"
                >
                    Mes playlists
                </Link>
                <Link
                    v-if="$page.props.auth.user"
                    :href="route('api-keys.index')"
                    :class="route().current('api-keys.*') ? 'text-pink-400' : 'hover:text-pink-300'"
                >
                    Clés API
                </Link>
                
                <Link v-if="$page.props.auth.user" :href="route('dashboard')" class="hover:text-pink-300">
                    Dashboard
                </Link>
                <Link v-else :href="route('login')" class="hover:text-pink-300">
                    Connexion
                </Link>
            </div>
        </div>
    </nav>

    <main class="max-w-5xl mx-auto p-8">
        <h1 class="text-3xl font-bold mb-6">
            <slot name="title" />
        </h1>
        <slot name="content" />
    </main>
</template>