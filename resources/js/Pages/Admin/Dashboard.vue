<script setup>
import { Head } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';
</script>

<template>
    <AdminLayout>
        <Head title="Dashboard" />
        <h1 class="text-2xl font-semibold">Dashboard</h1>
        <p class="text-muted-foreground">Store figures will appear here once there are orders.</p>
    </AdminLayout>
</template>
