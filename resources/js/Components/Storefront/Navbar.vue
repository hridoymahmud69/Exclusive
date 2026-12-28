<script setup>
import { Link, router, usePage } from '@inertiajs/vue3';
import { CircleUserRound, Heart, LogOut, Menu, Search, ShoppingCart, User, UserPen } from '@lucide/vue';
import { computed } from 'vue';
import {
    DropdownMenu,
    DropdownMenuContent,
    DropdownMenuItem,
    DropdownMenuSeparator,
    DropdownMenuTrigger,
} from '@/Components/ui/dropdown-menu';
import { Sheet, SheetContent, SheetDescription, SheetTitle, SheetTrigger } from '@/Components/ui/sheet';

const page = usePage();

// The error page for an unknown URL gets no shared data at all, so read it with `?.` in this file.
const shopName = computed(() => page.props.shop?.name ?? import.meta.env.VITE_APP_NAME ?? 'Exclusive');
const user = computed(() => page.props.auth?.user);
const isGuest = computed(() => page.props.auth !== undefined && !user.value);

// `pages` is the Inertia page name that belongs to a link, used to underline it.
const links = computed(() =>
    [
        { title: 'Home', route: 'home', pages: 'Storefront/Home' },
        { title: 'Sign Up', route: 'register', pages: 'Storefront/Auth/Register', guestOnly: true },
    ].filter((link) => !link.guestOnly || isGuest.value),
);
const isActive = (link) => page.component === link.pages;

const logOut = () => router.post(window.route('logout'));
</script>

<template>
    <a
        href="#content"
        class="bg-background sr-only z-50 rounded-md px-4 py-2 focus:not-sr-only focus:absolute focus:top-2 focus:left-2"
    >
        Skip to content
    </a>

    <p class="bg-black px-4 py-3 text-center text-sm text-[#fafafa]">Pay with cash on delivery on every order.</p>

    <header class="border-b">
        <div class="mx-auto flex h-20 max-w-[1202px] items-center gap-4 px-4 lg:gap-8">
            <!-- Phone menu -->
            <Sheet>
                <SheetTrigger class="-ml-2 p-2 md:hidden" aria-label="Menu"><Menu class="size-6" /></SheetTrigger>
                <SheetContent side="left" class="p-6">
                    <SheetTitle class="font-heading text-2xl font-bold tracking-wide">{{ shopName }}</SheetTitle>
                    <SheetDescription class="sr-only">Shop pages</SheetDescription>
                    <nav aria-label="Phone menu" class="grid">
                        <Link
                            v-for="link in links"
                            :key="link.route"
                            :href="route(link.route)"
                            class="border-b py-3"
                            :aria-current="isActive(link) ? 'page' : undefined"
                        >
                            {{ link.title }}
                        </Link>
                    </nav>
                </SheetContent>
            </Sheet>

            <Link :href="route('home')" class="font-heading text-2xl font-bold tracking-wide">{{ shopName }}</Link>

            <nav aria-label="Main" class="mx-auto hidden items-center gap-8 md:flex lg:gap-12">
                <Link
                    v-for="link in links"
                    :key="link.route"
                    :href="route(link.route)"
                    class="border-b border-transparent py-1 hover:border-current aria-[current=page]:border-current"
                    :aria-current="isActive(link) ? 'page' : undefined"
                >
                    {{ link.title }}
                </Link>
            </nav>

            <div class="ml-auto flex items-center gap-1 md:ml-0 md:gap-2">
                <!-- Search arrives with the catalogue; the wishlist and cart with the cart. -->
                <div class="bg-muted text-muted-foreground mr-2 hidden h-10 w-60 items-center rounded-md px-4 lg:flex">
                    <input
                        type="search"
                        disabled
                        aria-label="Search products"
                        placeholder="What are you looking for?"
                        class="placeholder:text-muted-foreground w-full bg-transparent text-xs outline-none"
                    />
                    <Search class="text-foreground size-5" aria-hidden="true" />
                </div>
                <button type="button" disabled class="p-2" aria-label="Wishlist"><Heart class="size-6" /></button>
                <button type="button" disabled class="p-2" aria-label="Cart"><ShoppingCart class="size-6" /></button>

                <DropdownMenu v-if="user">
                    <DropdownMenuTrigger
                        class="bg-primary text-primary-foreground focus-visible:ring-ring/50 ml-1 grid size-9 place-content-center rounded-full outline-none focus-visible:ring-3"
                        aria-label="Your account"
                    >
                        <User class="size-5" />
                    </DropdownMenuTrigger>
                    <DropdownMenuContent align="end" class="w-56 p-2">
                        <DropdownMenuItem as-child class="py-2">
                            <Link :href="route('account')"><CircleUserRound />Account</Link>
                        </DropdownMenuItem>
                        <DropdownMenuItem as-child class="py-2">
                            <Link :href="route('profile.edit')"><UserPen />Profile</Link>
                        </DropdownMenuItem>
                        <DropdownMenuSeparator />
                        <DropdownMenuItem class="py-2" @select="logOut"><LogOut />Log out</DropdownMenuItem>
                    </DropdownMenuContent>
                </DropdownMenu>
                <!-- Without shared data we cannot tell who is visiting. /account sends guests to the login page. -->
                <Link
                    v-else
                    :href="route(isGuest ? 'login' : 'account')"
                    class="p-2"
                    :aria-label="isGuest ? 'Log in' : 'Your account'"
                >
                    <User class="size-6" />
                </Link>
            </div>
        </div>
    </header>
</template>
