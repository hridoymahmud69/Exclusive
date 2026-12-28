<script setup>
import { ShoppingCart } from '@lucide/vue';
import StatusMessage from '@/Components/StatusMessage.vue';
import StorefrontLayout from '@/Layouts/StorefrontLayout.vue';

defineProps({
    title: { type: String, required: true },
    description: { type: String, default: 'Enter your details below' },
});
</script>

<template>
    <StorefrontLayout>
        <div class="grid items-center gap-16 lg:grid-cols-[1fr_371px] xl:gap-32">
            <!-- Stands in for the design's photo until the images arrive. -->
            <div class="bg-muted hidden h-[600px] place-content-center rounded-md lg:grid" aria-hidden="true">
                <ShoppingCart class="text-foreground/15 size-40" stroke-width="1" />
            </div>

            <div class="underlined-form mx-auto grid w-full max-w-[371px] gap-8">
                <div class="grid gap-4">
                    <h1 class="font-heading text-3xl font-semibold tracking-wide">{{ title }}</h1>
                    <p>{{ description }}</p>
                </div>
                <StatusMessage />
                <slot />
            </div>
        </div>
    </StorefrontLayout>
</template>
