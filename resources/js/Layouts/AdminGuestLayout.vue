<script setup>
import { usePage } from '@inertiajs/vue3';

const page = usePage();
</script>

<template>
    <main class="bg-muted/40 grid min-h-screen content-center gap-6 p-4">
        <p class="text-center font-semibold">{{ page.props.shop.name }} admin</p>
        <slot />
    </main>
</template>
