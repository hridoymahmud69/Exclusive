<script setup>
import { Link } from '@inertiajs/vue3';
import { LayoutDashboard, ShieldCheck, Store } from '@lucide/vue';
import { computed } from 'vue';
import NavMain from '@/Components/Admin/NavMain.vue';
import NavUser from '@/Components/Admin/NavUser.vue';
import {
    Sidebar,
    SidebarContent,
    SidebarFooter,
    SidebarHeader,
    SidebarMenu,
    SidebarMenuButton,
    SidebarMenuItem,
    SidebarRail,
    useSidebar,
} from '@/Components/ui/sidebar';
import { usePermissions } from '@/Composables/usePermissions';

const { can } = usePermissions();
const { setOpenMobile } = useSidebar();

// `pages` is the start of the Inertia page names that belong to a link, used to highlight it.
const links = [
    {
        title: 'Dashboard',
        route: 'admin.dashboard',
        pages: 'Admin/Dashboard',
        permission: 'dashboard.view',
        icon: LayoutDashboard,
    },
    {
        title: 'Administrators',
        route: 'admin.admins.index',
        pages: 'Admin/Admins/',
        permission: 'admins.view',
        icon: ShieldCheck,
    },
];

const visibleLinks = computed(() => links.filter((link) => can(link.permission)));
</script>

<template>
    <Sidebar collapsible="icon" variant="inset">
        <SidebarHeader>
            <SidebarMenu>
                <SidebarMenuItem>
                    <SidebarMenuButton as-child tooltip="Exclusive admin">
                        <Link :href="route('admin.dashboard')" @click="setOpenMobile(false)">
                            <Store />
                            <span class="text-base font-semibold">Exclusive admin</span>
                        </Link>
                    </SidebarMenuButton>
                </SidebarMenuItem>
            </SidebarMenu>
        </SidebarHeader>
        <SidebarContent>
            <NavMain :links="visibleLinks" />
        </SidebarContent>
        <SidebarFooter>
            <NavUser />
        </SidebarFooter>
        <SidebarRail />
    </Sidebar>
</template>
