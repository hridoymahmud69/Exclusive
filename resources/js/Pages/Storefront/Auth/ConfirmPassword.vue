<script setup>
import { Head, useForm } from '@inertiajs/vue3';
import AuthCard from '@/Components/Auth/AuthCard.vue';
import FormField from '@/Components/FormField.vue';
import { Button } from '@/Components/ui/button';
import StorefrontLayout from '@/Layouts/StorefrontLayout.vue';

const form = useForm({ password: '' });

const submit = () => form.post(window.route('password.confirm.store'), { onFinish: () => form.reset() });
</script>

<template>
    <StorefrontLayout>
        <Head title="Confirm password" />
        <AuthCard title="Confirm your password" description="Please enter your password again before continuing.">
            <form class="grid gap-5" novalidate @submit.prevent="submit">
                <FormField
                    id="password"
                    v-model="form.password"
                    label="Password"
                    type="password"
                    autocomplete="current-password"
                    :error="form.errors.password"
                />
                <Button type="submit" :disabled="form.processing">Confirm</Button>
            </form>
        </AuthCard>
    </StorefrontLayout>
</template>
