<script setup>
import { Head, useForm } from '@inertiajs/vue3';
import AuthPage from '@/Components/Storefront/AuthPage.vue';
import { Button } from '@/Components/ui/button';

const form = useForm({});
</script>

<template>
    <AuthPage title="Verify your email" description="Open the link we emailed you to finish setting up your account.">
        <Head title="Verify your email" />
        <form @submit.prevent="form.post(route('verification.send'))">
            <Button type="submit" class="w-full" :disabled="form.processing">Send another link</Button>
        </form>
    </AuthPage>
</template>
