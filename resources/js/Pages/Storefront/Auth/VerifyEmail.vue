<script setup>
import { Head, useForm } from '@inertiajs/vue3';
import AuthCard from '@/Components/Auth/AuthCard.vue';
import { Button } from '@/Components/ui/button';
import StorefrontLayout from '@/Layouts/StorefrontLayout.vue';

const form = useForm({});
</script>

<template>
    <StorefrontLayout>
        <Head title="Verify your email" />
        <AuthCard title="Verify your email" description="Open the link we emailed you to finish setting up your account.">
            <form @submit.prevent="form.post(route('verification.send'))">
                <Button type="submit" class="w-full" :disabled="form.processing">Send another link</Button>
            </form>
        </AuthCard>
    </StorefrontLayout>
</template>
