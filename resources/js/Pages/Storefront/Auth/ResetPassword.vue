<script setup>
import { Head } from '@inertiajs/vue3';
import ResetPasswordForm from '@/Components/Auth/ResetPasswordForm.vue';
import AuthPage from '@/Components/Storefront/AuthPage.vue';

defineProps({
    token: { type: String, required: true },
    email: { type: String, required: true },
});
</script>

<template>
    <AuthPage title="Set your password" description="Choose a password you do not use anywhere else.">
        <Head title="Set password" />
        <ResetPasswordForm :action="route('password.store')" :token="token" :email="email" />
    </AuthPage>
</template>
