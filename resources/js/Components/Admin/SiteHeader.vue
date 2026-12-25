<script setup>
import { Separator } from '@/Components/ui/separator';
import { SidebarTrigger } from '@/Components/ui/sidebar';

defineProps({ title: { type: String, required: true } });
</script>

<template>
    <header class="flex h-12 shrink-0 items-center gap-2 border-b px-4 lg:px-6">
        <SidebarTrigger class="-ml-1" />
        <Separator orientation="vertical" class="mx-2 data-[orientation=vertical]:h-4" />
        <h1 class="truncate text-base font-medium">{{ title }}</h1>
    </header>
</template>
