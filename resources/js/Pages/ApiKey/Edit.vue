<script setup>
import { useForm } from '@inertiajs/vue3'
import MusicLayout from '@/Layouts/MusicLayout.vue'

const props = defineProps({
    apiKey: Object,
})

const form = useForm({
    name: props.apiKey.name,
})

function submit() {
    form.put(route('api-keys.update', props.apiKey.uuid))
}
</script>

<template>
    <MusicLayout title="Renommer la clé">
        <template #title>
            Renommer « {{ apiKey.name }} »
        </template>

        <template #content>
            <form @submit.prevent="submit" class="max-w-lg space-y-5">
                <div>
                    <label class="block mb-1 text-sm font-medium">Nom</label>
                    <input v-model="form.name" type="text" required class="w-full rounded-lg border-gray-300" />
                    <p v-if="form.errors.name" class="text-red-600 text-sm mt-1">{{ form.errors.name }}</p>
                </div>

                <button type="submit" :disabled="form.processing"
                    class="bg-pink-600 hover:bg-pink-700 text-white px-5 py-2 rounded-lg disabled:opacity-50">
                    Renommer
                </button>
            </form>
        </template>
    </MusicLayout>
</template>