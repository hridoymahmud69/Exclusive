<script setup>
import { Head, setLayoutProps } from '@inertiajs/vue3';
import { computed } from 'vue';
import SignupsChart from '@/Components/SuperAdmin/SignupsChart.vue';
import StatCard from '@/Components/SuperAdmin/StatCard.vue';
import AdminLayout from '@/Layouts/AdminLayout.vue';

defineOptions({ layout: AdminLayout });

const props = defineProps({
    stats: { type: Object, required: true },
    signups: { type: Array, required: true },
});

setLayoutProps({ title: 'Dashboard' });

// Rounded down, so 100% always means everyone.
const verifiedShare = computed(() =>
    props.stats.total > 0 ? Math.floor((props.stats.verified / props.stats.total) * 100) : 0,
);
</script>

<template>
    <div class="grid gap-6">
        <Head title="Dashboard" />
        <div class="grid gap-4 @xl/main:grid-cols-2 @4xl/main:grid-cols-3">
            <StatCard label="Total customers" :value="stats.total" note="All registered customer accounts" />
            <StatCard
                label="New in the last 30 days"
                :value="stats.last_30_days"
                :change="stats.last_30_days - stats.previous_30_days"
                :note="`${stats.previous_30_days.toLocaleString()} in the 30 days before`"
            />
            <StatCard label="Verified email" :value="stats.verified" :note="`${verifiedShare}% of all customers`" />
        </div>
        <SignupsChart :signups="signups" />
    </div>
</template>
