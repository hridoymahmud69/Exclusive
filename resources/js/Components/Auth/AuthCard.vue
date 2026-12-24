<script setup>
import StatusMessage from '@/Components/StatusMessage.vue';
import { Card, CardContent, CardDescription, CardHeader } from '@/Components/ui/card';

defineProps({
    title: { type: String, required: true },
    description: { type: String, default: '' },
});
</script>

<template>
    <Card class="mx-auto w-full max-w-md">
        <CardHeader>
            <h1 class="text-xl leading-none font-semibold">{{ title }}</h1>
            <CardDescription v-if="description">{{ description }}</CardDescription>
        </CardHeader>
        <CardContent class="grid gap-5">
            <StatusMessage />
            <slot />
        </CardContent>
    </Card>
</template>
