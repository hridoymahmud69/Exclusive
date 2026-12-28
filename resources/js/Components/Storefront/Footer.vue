<script setup>
import { Link, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';

const page = usePage();

// The error page for an unknown URL gets no shared data at all, so read it with `?.` in this file.
const shopName = computed(() => page.props.shop?.name ?? import.meta.env.VITE_APP_NAME ?? 'Exclusive');
const user = computed(() => page.props.auth?.user);
</script>

<template>
    <footer class="bg-black text-[#fafafa]">
        <div class="mx-auto grid max-w-[1202px] gap-10 px-4 py-16 sm:grid-cols-3">
            <p class="font-heading text-2xl font-bold tracking-wide">{{ shopName }}</p>
            <nav aria-label="Account links" class="grid content-start gap-4">
                <h2 class="text-xl font-medium">Account</h2>
                <Link :href="route('account')" class="justify-self-start hover:underline">My Account</Link>
                <Link v-if="!user" :href="route('login')" class="justify-self-start hover:underline">
                    Login / Register
                </Link>
            </nav>
            <nav aria-label="Quick links" class="grid content-start gap-4">
                <h2 class="text-xl font-medium">Quick Link</h2>
                <Link :href="route('home')" class="justify-self-start hover:underline">Home</Link>
            </nav>
        </div>
        <p class="border-t border-white/15 px-4 py-5 text-center text-sm text-white/70">
            &copy; {{ new Date().getFullYear() }} {{ shopName }}. All rights reserved.
        </p>
    </footer>
</template>
