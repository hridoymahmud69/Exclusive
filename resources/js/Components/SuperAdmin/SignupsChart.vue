<script setup>
import { CurveType } from '@unovis/ts';
import { VisArea, VisAxis, VisLine, VisXYContainer } from '@unovis/vue';
import { computed, ref } from 'vue';
import { Card, CardAction, CardContent, CardDescription, CardHeader, CardTitle } from '@/Components/ui/card';
import {
    ChartContainer,
    ChartCrosshair,
    ChartTooltip,
    ChartTooltipContent,
    componentToString,
} from '@/Components/ui/chart';
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from '@/Components/ui/select';

const props = defineProps({
    /** One { date: 'YYYY-MM-DD', customers } per day, oldest first. */
    signups: { type: Array, required: true },
});

const config = { customers: { label: 'New customers', color: 'var(--chart-1)' } };

const days = ref('90');

// Without a time, browsers read the date as UTC and can show the day before.
const points = computed(() =>
    props.signups.slice(-Number(days.value)).map((day) => ({ ...day, time: new Date(`${day.date}T00:00:00`) })),
);

const total = computed(() => points.value.reduce((sum, day) => sum + day.customers, 0));

// Keeps a flat or nearly empty chart from filling the whole height.
const yDomain = computed(() => [0, Math.max(4, ...points.value.map((day) => day.customers))]);

const formatDate = (value) => new Date(value).toLocaleDateString('en-US', { month: 'short', day: 'numeric' });
const formatCount = (value) => (Number.isInteger(value) ? value.toLocaleString() : '');

const x = (day) => day.time;
const y = (day) => day.customers;

const tooltip = componentToString(config, ChartTooltipContent, {
    labelFormatter: formatDate,
    class: 'min-w-44',
});

const gradient = `
    <linearGradient id="fillCustomers" x1="0" y1="0" x2="0" y2="1">
        <stop offset="5%" stop-color="var(--chart-1)" stop-opacity="0.35" />
        <stop offset="95%" stop-color="var(--chart-1)" stop-opacity="0.03" />
    </linearGradient>
`;
</script>

<template>
    <Card>
        <CardHeader>
            <CardTitle>New customers per day</CardTitle>
            <CardDescription>{{ total.toLocaleString() }} in the last {{ days }} days</CardDescription>
            <CardAction>
                <Select v-model="days">
                    <SelectTrigger class="w-36" aria-label="Chart period"><SelectValue /></SelectTrigger>
                    <SelectContent>
                        <SelectItem value="90">Last 90 days</SelectItem>
                        <SelectItem value="30">Last 30 days</SelectItem>
                        <SelectItem value="7">Last 7 days</SelectItem>
                    </SelectContent>
                </Select>
            </CardAction>
        </CardHeader>
        <CardContent>
            <ChartContainer :config="config" class="aspect-auto h-64 w-full" cursor aria-hidden="true">
                <VisXYContainer :data="points" :svg-defs="gradient" :y-domain="yDomain">
                    <VisArea :x="x" :y="y" color="url(#fillCustomers)" :curve-type="CurveType.Linear" />
                    <VisLine :x="x" :y="y" color="var(--chart-1)" :line-width="2" :curve-type="CurveType.Linear" />
                    <VisAxis
                        type="x"
                        :x="x"
                        :num-ticks="Math.min(4, points.length)"
                        :tick-format="formatDate"
                        :tick-line="false"
                        :domain-line="false"
                        :grid-line="false"
                    />
                    <VisAxis type="y" :num-ticks="4" :tick-format="formatCount" :tick-line="false" :domain-line="false" />
                    <ChartTooltip />
                    <ChartCrosshair :template="tooltip" color="var(--chart-1)" />
                </VisXYContainer>
            </ChartContainer>
            <!-- The same figures for screen readers, which cannot use the drawing. -->
            <div class="sr-only">
                <table>
                    <caption>New customers per day</caption>
                    <thead>
                        <tr><th scope="col">Date</th><th scope="col">New customers</th></tr>
                    </thead>
                    <tbody>
                        <tr v-for="day in points" :key="day.date">
                            <th scope="row">{{ formatDate(day.time) }}</th>
                            <td>{{ day.customers }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </CardContent>
    </Card>
</template>
