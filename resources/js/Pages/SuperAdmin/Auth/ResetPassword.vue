<script setup>
import { Head } from '@inertiajs/vue3';
import AuthCard from '@/Components/Auth/AuthCard.vue';
import ResetPasswordForm from '@/Components/Auth/ResetPasswordForm.vue';
import AdminGuestLayout from '@/Layouts/AdminGuestLayout.vue';

defineProps({
    token: { type: String, required: true },
    email: { type: String, required: true },
});
</script>

<template>
    <AdminGuestLayout>
        <Head title="Set password" />
        <AuthCard title="Set your password">
            <ResetPasswordForm :action="route('admin.password.store')" :token="token" :email="email" />
        </AuthCard>
    </AdminGuestLayout>
</template>
