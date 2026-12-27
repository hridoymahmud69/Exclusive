<script setup>
import { Head } from '@inertiajs/vue3';
import AuthCard from '@/Components/Auth/AuthCard.vue';
import LoginForm from '@/Components/Auth/LoginForm.vue';
import AdminGuestLayout from '@/Layouts/AdminGuestLayout.vue';
</script>

<template>
    <AdminGuestLayout>
        <Head title="Administrator login" />
        <AuthCard title="Administrator login">
            <LoginForm :action="route('admin.login.store')" :forgot-password-url="route('admin.password.request')" />
        </AuthCard>
    </AdminGuestLayout>
</template>
