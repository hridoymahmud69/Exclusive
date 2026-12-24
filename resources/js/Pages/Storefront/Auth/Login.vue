<script setup>
import { Head, Link } from '@inertiajs/vue3';
import AuthCard from '@/Components/Auth/AuthCard.vue';
import LoginForm from '@/Components/Auth/LoginForm.vue';
import StorefrontLayout from '@/Layouts/StorefrontLayout.vue';
</script>

<template>
    <StorefrontLayout>
        <Head title="Log in" />
        <AuthCard title="Log in">
            <LoginForm :action="route('login.store')" :forgot-password-url="route('password.request')" />
            <p class="text-center text-sm">
                New here?
                <Link :href="route('register')" class="underline underline-offset-4">Create an account</Link>
            </p>
        </AuthCard>
    </StorefrontLayout>
</template>
