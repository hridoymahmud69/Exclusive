<script setup>
import { Head } from '@inertiajs/vue3';
import { computed } from 'vue';

const props = defineProps({ status: { type: Number, required: true } });

const title = computed(
    () =>
        ({
            403: 'You do not have access to this page',
            404: 'Page not found',
            503: 'We will be right back',
        })[props.status] ?? 'Something went wrong',
);
</script>

<template>
    <main class="grid min-h-screen place-content-center gap-3 p-4 text-center">
        <Head :title="title" />
        <p class="text-muted-foreground">{{ status }}</p>
        <h1 class="text-2xl font-semibold">{{ title }}</h1>
        <a href="/" class="underline underline-offset-4">Go to the store</a>
    </main>
</template>
