<script setup>
import AppSidebar from '@/Components/Admin/AppSidebar.vue';
import SiteHeader from '@/Components/Admin/SiteHeader.vue';
import StatusMessage from '@/Components/StatusMessage.vue';
import { SidebarInset, SidebarProvider } from '@/Components/ui/sidebar';

/*
 * Use as a persistent layout, so the sidebar survives page changes:
 *   defineOptions({ layout: AdminLayout });
 *   setLayoutProps({ title: 'Page title' });
 */
defineProps({ title: { type: String, default: '' } });
</script>

<template>
    <SidebarProvider>
        <AppSidebar />
        <SidebarInset class="min-w-0">
            <SiteHeader :title="title" />
            <div class="@container/main grid gap-6 p-4 lg:p-6">
                <StatusMessage />
                <slot />
            </div>
        </SidebarInset>
    </SidebarProvider>
</template>
