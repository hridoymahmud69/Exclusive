<script setup>
import { Head, usePage } from '@inertiajs/vue3';
import StatusMessage from '@/Components/StatusMessage.vue';
import StorefrontLayout from '@/Layouts/StorefrontLayout.vue';

const page = usePage();
</script>

<template>
    <StorefrontLayout>
        <Head title="Account" />
        <div class="grid gap-4">
            <StatusMessage />
            <h1 class="text-2xl font-semibold">Hello, {{ page.props.auth.user?.name }}</h1>
            <p class="text-muted-foreground">{{ page.props.auth.user?.email }}</p>
        </div>
    </StorefrontLayout>
</template>
