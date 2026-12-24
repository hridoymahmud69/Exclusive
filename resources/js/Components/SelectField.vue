<script setup>
import { Label } from '@/Components/ui/label';

defineProps({
    id: { type: String, required: true },
    label: { type: String, required: true },
    options: { type: Array, required: true },
    error: { type: String, default: undefined },
});

defineEmits(['change']);

const model = defineModel({ type: String });
</script>

<template>
    <div class="grid gap-2">
        <Label :for="id">{{ label }}</Label>
        <select
            :id="id"
            v-model="model"
            class="border-input focus-visible:border-ring focus-visible:ring-ring/50 h-9 rounded-md border bg-transparent px-3 text-sm shadow-xs outline-none focus-visible:ring-3"
            :aria-invalid="error ? true : undefined"
            :aria-describedby="error ? `${id}-error` : undefined"
            @change="$emit('change', $event)"
        >
            <option value="" disabled>Choose…</option>
            <option v-for="option in options" :key="option" :value="option">{{ option }}</option>
        </select>
        <p v-if="error" :id="`${id}-error`" class="text-destructive text-sm">{{ error }}</p>
    </div>
</template>
