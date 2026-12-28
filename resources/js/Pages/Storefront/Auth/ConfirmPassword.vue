<script setup>
import { Head, useForm } from '@inertiajs/vue3';
import FormField from '@/Components/FormField.vue';
import AuthPage from '@/Components/Storefront/AuthPage.vue';
import { Button } from '@/Components/ui/button';

const form = useForm({ password: '' });

const submit = () => form.post(window.route('password.confirm.store'), { onFinish: () => form.reset() });
</script>

<template>
    <AuthPage title="Confirm your password" description="Please enter your password again before continuing.">
        <Head title="Confirm password" />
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
    </AuthPage>
</template>
