<script setup>
import { Head } from '@inertiajs/vue3';
import AuthCard from '@/Components/Auth/AuthCard.vue';
import ForgotPasswordForm from '@/Components/Auth/ForgotPasswordForm.vue';
import AdminGuestLayout from '@/Layouts/AdminGuestLayout.vue';
</script>

<template>
    <AdminGuestLayout>
        <Head title="Forgot password" />
        <AuthCard title="Forgot password" description="We will email you a link to set a new one.">
            <ForgotPasswordForm :action="route('admin.password.email')" :login-url="route('admin.login')" />
        </AuthCard>
    </AdminGuestLayout>
</template>
