<script setup>
import { usePage } from '@inertiajs/vue3';

const page = usePage();
</script>

<template>
    <p v-if="page.props.flash?.status" role="status" class="bg-muted rounded-md border px-4 py-3 text-sm">
        {{ page.props.flash.status }}
    </p>
    <p
        v-if="page.props.flash?.error"
        role="alert"
        class="border-destructive/50 text-destructive rounded-md border px-4 py-3 text-sm"
    >
        {{ page.props.flash.error }}
    </p>
</template>
