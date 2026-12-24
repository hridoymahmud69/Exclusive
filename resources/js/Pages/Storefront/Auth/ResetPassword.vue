<script setup>
import { Head } from '@inertiajs/vue3';
import AuthCard from '@/Components/Auth/AuthCard.vue';
import ResetPasswordForm from '@/Components/Auth/ResetPasswordForm.vue';
import StorefrontLayout from '@/Layouts/StorefrontLayout.vue';

defineProps({
    token: { type: String, required: true },
    email: { type: String, required: true },
});
</script>

<template>
    <StorefrontLayout>
        <Head title="Set password" />
        <AuthCard title="Set your password">
            <ResetPasswordForm :action="route('password.store')" :token="token" :email="email" />
        </AuthCard>
    </StorefrontLayout>
</template>
