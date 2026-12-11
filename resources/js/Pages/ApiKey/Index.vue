<script setup>
import { ref } from 'vue'
import { Link, useForm } from '@inertiajs/vue3'
import MusicLayout from '@/Layouts/MusicLayout.vue'

defineProps({
    apiKeys: Array,
})

const form = useForm({
    name: '',
})

function submit() {
    form.post(route('api-keys.store'), {
        onSuccess: () => form.reset(),
    })
}

const copied = ref(false)

function copy(key) {
    navigator.clipboard.writeText(key)
    copied.value = true
}

function formatDate(date) {
    return new Date(date).toLocaleDateString('fr-FR')
}
</script>

<template>
    <MusicLayout title="Mes clés API">
        <template #title>
            Mes clés API
        </template>

        <template #content>
            <!-- BONUS : la clé affichée une seule fois -->
            <div v-if="$page.props.newKey" class="mb-6 p-4 rounded-lg bg-yellow-100 border border-yellow-400">
                <p class="font-semibold mb-2">
                    ⚠️ Copie ta clé maintenant, elle ne sera plus jamais affichée :
                </p>
                <div class="flex items-center gap-2">
                    <code class="flex-1 bg-white px-3 py-2 rounded break-all">{{ $page.props.newKey }}</code>
                    <button @click="copy($page.props.newKey)"
                        class="bg-gray-800 text-white text-sm px-3 py-2 rounded">
                        {{ copied ? 'Copiée ✓' : 'Copier' }}
                    </button>
                </div>
            </div>

            <!-- Création -->
            <form @submit.prevent="submit" class="flex gap-2 mb-8 max-w-lg">
                <input v-model="form.name" type="text" required placeholder="Nom de la clé (ex : Mon appli)"
                    class="flex-1 rounded-lg border-gray-300" />
                <button type="submit" :disabled="form.processing"
                    class="bg-pink-600 hover:bg-pink-700 text-white px-4 py-2 rounded-lg disabled:opacity-50">
                    Créer
                </button>
            </form>
            <p v-if="form.errors.name" class="text-red-600 text-sm -mt-6 mb-6">{{ form.errors.name }}</p>

            <!-- Liste -->
            <p v-if="apiKeys.length === 0" class="text-gray-500">
                Tu n'as pas encore de clé API.
            </p>

            <div
                v-for="apiKey in apiKeys"
                :key="apiKey.uuid"
                class="flex items-center justify-between bg-white rounded-lg shadow p-4 mb-3"
            >
                <div>
                    <p class="font-semibold">{{ apiKey.name }}</p>
                    <p class="text-sm text-gray-500">Créée le {{ formatDate(apiKey.created_at) }}</p>
                </div>

                <div class="flex gap-2">
                    <Link
                        :href="route('api-keys.edit', apiKey.uuid)"
                        class="bg-green-500 hover:bg-green-700 text-white text-sm px-3 py-1 rounded"
                    >
                        Renommer
                    </Link>
                    <Link
                        :href="route('api-keys.destroy', apiKey.uuid)"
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