<script setup>
import { Link, usePage } from '@inertiajs/vue3';
import { Button } from '@/Components/ui/button';

const page = usePage();
</script>

<template>
    <div class="flex min-h-screen flex-col">
        <header class="border-b">
            <nav aria-label="Main" class="mx-auto flex h-16 max-w-6xl items-center justify-between px-4">
                <Link :href="route('home')" class="text-lg font-semibold">{{ page.props.shop.name }}</Link>
                <div v-if="page.props.auth.user" class="flex items-center gap-2">
                    <Button as-child variant="ghost"><Link :href="route('account')">Account</Link></Button>
                    <Button as-child variant="ghost"><Link :href="route('profile.edit')">Profile</Link></Button>
                    <Button as-child variant="outline">
                        <Link :href="route('logout')" method="post" as="button">Log out</Link>
                    </Button>
                </div>
                <div v-else class="flex items-center gap-2">
                    <Button as-child variant="ghost"><Link :href="route('login')">Log in</Link></Button>
                    <Button as-child><Link :href="route('register')">Create account</Link></Button>
                </div>
            </nav>
        </header>
        <main class="mx-auto w-full max-w-6xl flex-1 px-4 py-12"><slot /></main>
    </div>
</template>
