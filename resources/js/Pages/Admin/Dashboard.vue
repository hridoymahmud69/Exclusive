<script setup>
import { Head, setLayoutProps } from '@inertiajs/vue3';
import SectionCards from '@/Components/Admin/SectionCards.vue';
import SignupsChart from '@/Components/Admin/SignupsChart.vue';
import AdminLayout from '@/Layouts/AdminLayout.vue';

defineOptions({ layout: AdminLayout });

defineProps({
    stats: { type: Object, required: true },
    signups: { type: Array, required: true },
});

setLayoutProps({ title: 'Dashboard' });
</script>

<template>
    <div class="grid gap-6">
        <Head title="Dashboard" />
        <SectionCards :stats="stats" />
        <SignupsChart :signups="signups" />
    </div>
</template>
