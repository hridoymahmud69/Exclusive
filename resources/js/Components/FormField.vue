<script setup>
import { Input } from '@/Components/ui/input';
import { Label } from '@/Components/ui/label';

defineOptions({ inheritAttrs: false });

defineProps({
    id: { type: String, required: true },
    label: { type: String, required: true },
    error: { type: String, default: undefined },
});

const model = defineModel({ type: String });
</script>

<template>
    <div class="grid gap-2">
        <Label :for="id">{{ label }}</Label>
        <Input
            :id="id"
            v-model="model"
            v-bind="$attrs"
            :aria-invalid="error ? true : undefined"
            :aria-describedby="error ? `${id}-error` : undefined"
        />
        <p v-if="error" :id="`${id}-error`" class="text-destructive text-sm">{{ error }}</p>
    </div>
</template>
