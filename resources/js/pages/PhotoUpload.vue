<script setup lang="ts">
import { Head, useForm } from '@inertiajs/vue3';
import { store } from '@/actions/App/Http/Controllers/PhotoUploadController';

defineProps<{
    photoUrl: string | null;
}>();

const form = useForm<{ photo: File | null }>({
    photo: null,
});

function submit(): void {
    form.post(store.url(), {
        forceFormData: true,
        preserveScroll: true,
        onSuccess: () => form.reset(),
    });
}
</script>

<template>
    <Head title="Subir foto" />
    <div class="flex min-h-screen items-center justify-center p-6">
        <div class="w-full max-w-md space-y-6">
            <h1 class="text-2xl font-semibold">Subir una foto</h1>

            <form class="space-y-4" @submit.prevent="submit">
                <input
                    type="file"
                    accept=".png,.webp,.jpg,.jpeg,image/png,image/webp,image/jpeg"
                    class="block w-full text-sm file:mr-4 file:cursor-pointer file:rounded-md file:border-0 file:bg-gray-200 file:px-4 file:py-2 file:text-sm file:font-medium file:text-black hover:file:bg-gray-300"
                    @change="form.photo = ($event.target as HTMLInputElement).files?.[0] ?? null"
                />
                <p v-if="form.errors.photo" class="text-sm text-red-600">
                    {{ form.errors.photo }}
                </p>
                <button
                    type="submit"
                    :disabled="!form.photo || form.processing"
                    class="rounded-md bg-black px-4 py-2 text-sm text-white disabled:opacity-50"
                >
                    Subir
                </button>
            </form>

            <div v-if="photoUrl">
                <p class="mb-2 text-sm">Foto subida:</p>
                <img :src="photoUrl" alt="Foto subida" class="rounded-md" />
            </div>
        </div>
    </div>
</template>
