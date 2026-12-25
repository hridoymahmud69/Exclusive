<script setup>
import { Link, usePage } from '@inertiajs/vue3';
import {
    SidebarGroup,
    SidebarGroupContent,
    SidebarMenu,
    SidebarMenuButton,
    SidebarMenuItem,
    useSidebar,
} from '@/Components/ui/sidebar';

defineProps({ links: { type: Array, required: true } });

const page = usePage();
const { setOpenMobile } = useSidebar();

const isActive = (link) => page.component.startsWith(link.pages);
</script>

<template>
    <SidebarGroup>
        <SidebarGroupContent>
            <nav aria-label="Admin">
                <SidebarMenu>
                    <SidebarMenuItem v-for="link in links" :key="link.route">
                        <SidebarMenuButton as-child :tooltip="link.title" :is-active="isActive(link)">
                            <!-- The layout stays mounted between pages, so the phone menu has to be closed here. -->
                            <Link
                                :href="route(link.route)"
                                :aria-current="isActive(link) ? 'page' : undefined"
                                @click="setOpenMobile(false)"
                            >
                                <component :is="link.icon" />
                                <span>{{ link.title }}</span>
                            </Link>
                        </SidebarMenuButton>
                    </SidebarMenuItem>
                </SidebarMenu>
            </nav>
        </SidebarGroupContent>
    </SidebarGroup>
</template>
