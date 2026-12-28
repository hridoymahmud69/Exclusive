<script setup>
import { Head } from '@inertiajs/vue3';
import ForgotPasswordForm from '@/Components/Auth/ForgotPasswordForm.vue';
import AuthPage from '@/Components/Storefront/AuthPage.vue';
</script>

<template>
    <AuthPage title="Forgot password" description="We will email you a link to set a new one.">
        <Head title="Forgot password" />
        <ForgotPasswordForm :action="route('password.email')" :login-url="route('login')" />
    </AuthPage>
</template>
