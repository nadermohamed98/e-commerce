<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import {Head} from '@inertiajs/vue3'

</script>

<template>
    <Head title="Chat Room" />
    <AuthenticatedLayout >
        <template #header>
            <h2
                class="text-xl font-semibold leading-tight text-gray-800"
            >
                Chat Room
            </h2>
        </template>
    </AuthenticatedLayout>
</template>