<script setup>
import { TrendingDown, TrendingUp } from '@lucide/vue';
import { Badge } from '@/Components/ui/badge';
import { Card, CardAction, CardDescription, CardFooter, CardHeader, CardTitle } from '@/Components/ui/card';

defineProps({
    label: { type: String, required: true },
    value: { type: Number, required: true },
    note: { type: String, required: true },
    // Difference from the previous period. No badge is shown when it is 0.
    change: { type: Number, default: 0 },
});
</script>

<template>
    <Card>
        <CardHeader>
            <CardDescription>{{ label }}</CardDescription>
            <CardTitle class="text-3xl">{{ value.toLocaleString() }}</CardTitle>
            <CardAction v-if="change !== 0">
                <Badge variant="outline">
                    <TrendingUp v-if="change > 0" />
                    <TrendingDown v-else />
                    {{ change > 0 ? '+' : '' }}{{ change.toLocaleString() }}
                </Badge>
            </CardAction>
        </CardHeader>
        <CardFooter class="text-muted-foreground text-sm">{{ note }}</CardFooter>
    </Card>
</template>
