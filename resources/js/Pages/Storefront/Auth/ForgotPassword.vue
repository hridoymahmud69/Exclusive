<script setup>
import { Head } from '@inertiajs/vue3';
import AuthCard from '@/Components/Auth/AuthCard.vue';
import ForgotPasswordForm from '@/Components/Auth/ForgotPasswordForm.vue';
import StorefrontLayout from '@/Layouts/StorefrontLayout.vue';
</script>

<template>
    <StorefrontLayout>
        <Head title="Forgot password" />
        <AuthCard title="Forgot password" description="We will email you a link to set a new one.">
            <ForgotPasswordForm :action="route('password.email')" :login-url="route('login')" />
        </AuthCard>
    </StorefrontLayout>
</template>
