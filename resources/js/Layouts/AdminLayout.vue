<script setup>
import { Link, usePage } from '@inertiajs/vue3';
import { LayoutDashboard, LogOut, ShieldCheck } from '@lucide/vue';
import StatusMessage from '@/Components/StatusMessage.vue';
import { Button } from '@/Components/ui/button';
import { usePermissions } from '@/Composables/usePermissions';

const page = usePage();
const { can } = usePermissions();
</script>

<template>
    <div class="flex min-h-screen flex-col md:flex-row">
        <aside class="bg-muted/40 flex flex-col gap-4 border-b p-4 md:w-60 md:border-r md:border-b-0">
            <p class="font-semibold">Exclusive admin</p>
            <nav aria-label="Admin" class="flex gap-1 md:flex-1 md:flex-col">
                <Button v-if="can('dashboard.view')" as-child variant="ghost" class="justify-start">
                    <Link :href="route('admin.dashboard')"><LayoutDashboard />Dashboard</Link>
                </Button>
                <Button v-if="can('admins.view')" as-child variant="ghost" class="justify-start">
                    <Link :href="route('admin.admins.index')"><ShieldCheck />Administrators</Link>
                </Button>
            </nav>
            <div class="grid gap-2">
                <p class="truncate text-sm">{{ page.props.auth.user?.name }}</p>
                <Button as-child variant="outline">
                    <Link :href="route('admin.logout')" method="post" as="button"><LogOut />Log out</Link>
                </Button>
            </div>
        </aside>
        <main class="grid flex-1 content-start gap-6 p-6"><StatusMessage /><slot /></main>
    </div>
</template>
