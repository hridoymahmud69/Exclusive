<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
import AuthCard from '@/Components/Auth/AuthCard.vue';
import FormField from '@/Components/FormField.vue';
import { Button } from '@/Components/ui/button';
import StorefrontLayout from '@/Layouts/StorefrontLayout.vue';

const action = window.route('register.store');

const form = useForm({
    name: '',
    email: '',
    password: '',
    password_confirmation: '',
}).withPrecognition('post', action);

const submit = () => form.post(action, { onError: () => form.reset('password', 'password_confirmation') });
</script>

<template>
    <StorefrontLayout>
        <Head title="Create account" />
        <AuthCard title="Create account">
            <form class="grid gap-5" novalidate @submit.prevent="submit">
                <FormField
                    id="name"
                    v-model="form.name"
                    label="Name"
                    autocomplete="name"
                    :error="form.errors.name"
                    @change="form.validate('name')"
                />
                <FormField
                    id="email"
                    v-model="form.email"
                    label="Email"
                    type="email"
                    autocomplete="username"
                    :error="form.errors.email"
                    @change="form.validate('email')"
                />
                <FormField
                    id="password"
                    v-model="form.password"
                    label="Password"
                    type="password"
                    autocomplete="new-password"
                    :error="form.errors.password"
                />
                <FormField
                    id="password_confirmation"
                    v-model="form.password_confirmation"
                    label="Confirm password"
                    type="password"
                    autocomplete="new-password"
                    @change="form.validate('password')"
                />
                <Button type="submit" :disabled="form.processing">Create account</Button>
            </form>
            <p class="text-center text-sm">
                Already registered?
                <Link :href="route('login')" class="underline underline-offset-4">Log in</Link>
            </p>
        </AuthCard>
    </StorefrontLayout>
</template>
