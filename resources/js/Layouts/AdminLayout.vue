<script setup>
import { Link, router, usePage } from '@inertiajs/vue3';
import { EllipsisVertical, LayoutDashboard, LogOut, ShieldCheck, Store } from '@lucide/vue';
import { computed } from 'vue';
import StatusMessage from '@/Components/StatusMessage.vue';
import { Avatar, AvatarFallback } from '@/Components/ui/avatar';
import {
    DropdownMenu,
    DropdownMenuContent,
    DropdownMenuItem,
    DropdownMenuLabel,
    DropdownMenuSeparator,
    DropdownMenuTrigger,
} from '@/Components/ui/dropdown-menu';
import { Separator } from '@/Components/ui/separator';
import {
    Sidebar,
    SidebarContent,
    SidebarFooter,
    SidebarGroup,
    SidebarGroupContent,
    SidebarHeader,
    SidebarInset,
    SidebarMenu,
    SidebarMenuButton,
    SidebarMenuItem,
    SidebarProvider,
    SidebarRail,
    SidebarTrigger,
    useSidebar,
} from '@/Components/ui/sidebar';
import { usePermissions } from '@/Composables/usePermissions';

/*
 * Use as a persistent layout, so the sidebar survives page changes:
 *   defineOptions({ layout: AdminLayout });
 *   setLayoutProps({ title: 'Page title' });
 */
defineProps({ title: { type: String, default: '' } });

const page = usePage();
const { can } = usePermissions();

// useSidebar() only works below <SidebarProvider>, so this passes its state to the template.
const SidebarState = (props, { slots }) => slots.default(useSidebar());

// Menu links. `pages` is the start of the Inertia page names that belong to a link, used to highlight it.
const links = [
    {
        title: 'Dashboard',
        route: 'admin.dashboard',
        pages: 'SuperAdmin/Dashboard',
        permission: 'dashboard.view',
        icon: LayoutDashboard,
    },
    {
        title: 'Administrators',
        route: 'admin.admins.index',
        pages: 'SuperAdmin/Admins/',
        permission: 'admins.view',
        icon: ShieldCheck,
    },
];

const visibleLinks = computed(() => links.filter((link) => can(link.permission)));
const isActive = (link) => page.component.startsWith(link.pages);

const user = computed(() => page.props.auth.user);

const initials = computed(() =>
    (user.value?.name ?? '')
        .split(/\s+/)
        .filter(Boolean)
        .slice(0, 2)
        .map((word) => word[0].toUpperCase())
        .join(''),
);

const logOut = () => router.post(window.route('admin.logout'));
</script>

<template>
    <SidebarProvider>
        <SidebarState v-slot="{ isMobile, setOpenMobile }">
            <Sidebar collapsible="icon" variant="inset">
                <!-- Brand. Links close the phone menu themselves, because the layout stays mounted between pages. -->
                <SidebarHeader>
                    <SidebarMenu>
                        <SidebarMenuItem>
                            <SidebarMenuButton as-child :tooltip="`${page.props.shop.name} admin`">
                                <Link :href="route('admin.dashboard')" @click="setOpenMobile(false)">
                                    <Store />
                                    <span class="text-base font-semibold">{{ page.props.shop.name }} admin</span>
                                </Link>
                            </SidebarMenuButton>
                        </SidebarMenuItem>
                    </SidebarMenu>
                </SidebarHeader>

                <!-- Menu links -->
                <SidebarContent>
                    <SidebarGroup>
                        <SidebarGroupContent>
                            <nav aria-label="Admin">
                                <SidebarMenu>
                                    <SidebarMenuItem v-for="link in visibleLinks" :key="link.route">
                                        <SidebarMenuButton as-child :tooltip="link.title" :is-active="isActive(link)">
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
                </SidebarContent>

                <!-- Account menu -->
                <SidebarFooter>
                    <SidebarMenu v-if="user">
                        <SidebarMenuItem>
                            <DropdownMenu>
                                <DropdownMenuTrigger as-child>
                                    <SidebarMenuButton size="lg" aria-label="Your account">
                                        <Avatar class="size-8 rounded-lg">
                                            <AvatarFallback class="rounded-lg">{{ initials }}</AvatarFallback>
                                        </Avatar>
                                        <span class="grid flex-1 text-left text-sm leading-tight">
                                            <span class="truncate font-medium">{{ user.name }}</span>
                                            <span class="text-muted-foreground truncate text-xs">{{ user.email }}</span>
                                        </span>
                                        <EllipsisVertical class="ml-auto size-4" />
                                    </SidebarMenuButton>
                                </DropdownMenuTrigger>
                                <DropdownMenuContent
                                    class="w-(--reka-dropdown-menu-trigger-width) min-w-56 rounded-lg"
                                    :side="isMobile ? 'top' : 'right'"
                                    :side-offset="4"
                                    align="end"
                                >
                                    <DropdownMenuLabel class="grid text-sm leading-tight font-normal">
                                        <span class="truncate font-medium">{{ user.name }}</span>
                                        <span class="text-muted-foreground truncate text-xs">{{ user.email }}</span>
                                    </DropdownMenuLabel>
                                    <DropdownMenuSeparator />
                                    <DropdownMenuItem @select="logOut"><LogOut />Log out</DropdownMenuItem>
                                </DropdownMenuContent>
                            </DropdownMenu>
                        </SidebarMenuItem>
                    </SidebarMenu>
                </SidebarFooter>

                <SidebarRail />
            </Sidebar>
        </SidebarState>

        <!-- Page -->
        <SidebarInset class="min-w-0">
            <header class="flex h-12 shrink-0 items-center gap-2 border-b px-4 lg:px-6">
                <SidebarTrigger class="-ml-1" />
                <Separator orientation="vertical" class="mx-2 data-[orientation=vertical]:h-4" />
                <h1 class="truncate text-base font-medium">{{ title }}</h1>
            </header>
            <div class="@container/main grid gap-6 p-4 lg:p-6">
                <StatusMessage />
                <slot />
            </div>
        </SidebarInset>
    </SidebarProvider>
</template>
