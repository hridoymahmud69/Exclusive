<script setup>
import { TrendingDown, TrendingUp } from '@lucide/vue';
import { computed } from 'vue';
import { Badge } from '@/Components/ui/badge';
import { Card, CardAction, CardDescription, CardFooter, CardHeader, CardTitle } from '@/Components/ui/card';

const props = defineProps({ stats: { type: Object, required: true } });

const change = computed(() => props.stats.last_30_days - props.stats.previous_30_days);

// Rounded down, so 100% always means everyone.
const verifiedShare = computed(() =>
    props.stats.total > 0 ? Math.floor((props.stats.verified / props.stats.total) * 100) : 0,
);
</script>

<template>
    <div class="grid gap-4 @xl/main:grid-cols-2 @4xl/main:grid-cols-3">
        <Card>
            <CardHeader>
                <CardDescription>Total customers</CardDescription>
                <CardTitle class="text-3xl">{{ stats.total.toLocaleString() }}</CardTitle>
            </CardHeader>
            <CardFooter class="text-muted-foreground text-sm">All registered customer accounts</CardFooter>
        </Card>
        <Card>
            <CardHeader>
                <CardDescription>New in the last 30 days</CardDescription>
                <CardTitle class="text-3xl">{{ stats.last_30_days.toLocaleString() }}</CardTitle>
                <CardAction v-if="change !== 0">
                    <Badge variant="outline">
                        <TrendingUp v-if="change > 0" />
                        <TrendingDown v-else />
                        {{ change > 0 ? '+' : '' }}{{ change.toLocaleString() }}
                    </Badge>
                </CardAction>
            </CardHeader>
            <CardFooter class="text-muted-foreground text-sm">
                {{ stats.previous_30_days.toLocaleString() }} in the 30 days before
            </CardFooter>
        </Card>
        <Card>
            <CardHeader>
                <CardDescription>Verified email</CardDescription>
                <CardTitle class="text-3xl">{{ stats.verified.toLocaleString() }}</CardTitle>
            </CardHeader>
            <CardFooter class="text-muted-foreground text-sm">{{ verifiedShare }}% of all customers</CardFooter>
        </Card>
    </div>
</template>
