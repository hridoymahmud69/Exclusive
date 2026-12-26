<script setup>
import { Head, usePage } from '@inertiajs/vue3';
import StorefrontLayout from '@/Layouts/StorefrontLayout.vue';

const page = usePage();
</script>

<template>
    <StorefrontLayout>
        <Head title="Home" />
        <h1 class="text-4xl font-semibold tracking-tight">Welcome to {{ page.props.shop.name }}</h1>
        <p class="text-muted-foreground mt-3">The catalogue will appear here.</p>
    </StorefrontLayout>
</template>
