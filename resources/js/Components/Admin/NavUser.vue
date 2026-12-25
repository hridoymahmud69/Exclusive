<script setup>
import { router, usePage } from '@inertiajs/vue3';
import { EllipsisVertical, LogOut } from '@lucide/vue';
import { computed } from 'vue';
import { Avatar, AvatarFallback } from '@/Components/ui/avatar';
import {
    DropdownMenu,
    DropdownMenuContent,
    DropdownMenuItem,
    DropdownMenuLabel,
    DropdownMenuSeparator,
    DropdownMenuTrigger,
} from '@/Components/ui/dropdown-menu';
import { SidebarMenu, SidebarMenuButton, SidebarMenuItem, useSidebar } from '@/Components/ui/sidebar';

const page = usePage();
const { isMobile } = useSidebar();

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
</template>
