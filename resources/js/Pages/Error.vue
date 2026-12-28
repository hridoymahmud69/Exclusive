<script setup>
import { Head, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
import { Button } from '@/Components/ui/button';
import StorefrontLayout from '@/Layouts/StorefrontLayout.vue';

const props = defineProps({ status: { type: Number, required: true } });

const isAdmin = /^\/admin([/?#]|$)/.test(usePage().url);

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
    <main v-if="isAdmin" class="grid min-h-screen place-content-center gap-3 p-4 text-center">
        <Head :title="title" />
        <p class="text-muted-foreground">{{ status }}</p>
        <h1 class="text-2xl font-semibold">{{ title }}</h1>
        <a href="/" class="underline underline-offset-4">Go to the store</a>
    </main>

    <StorefrontLayout v-else>
        <Head :title="title" />
        <div class="grid justify-items-center gap-8 py-12 text-center lg:py-20">
            <p class="font-heading text-primary text-6xl font-semibold tracking-wider lg:text-8xl">{{ status }}</p>
            <h1 class="font-heading text-3xl font-semibold tracking-wide lg:text-5xl">{{ title }}</h1>
            <Button as-child class="h-14 px-12 text-base"><a href="/">Back to home page</a></Button>
        </div>
    </StorefrontLayout>
</template>
