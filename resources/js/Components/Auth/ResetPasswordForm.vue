<script setup>
import { useForm } from '@inertiajs/vue3';
import FormField from '@/Components/FormField.vue';
import { Button } from '@/Components/ui/button';

const props = defineProps({
    action: { type: String, required: true },
    token: { type: String, required: true },
    email: { type: String, required: true },
});

const form = useForm({
    token: props.token,
    email: props.email,
    password: '',
    password_confirmation: '',
}).withPrecognition('post', props.action);

const submit = () => form.post(props.action, { onError: () => form.reset('password', 'password_confirmation') });
</script>

<template>
    <form class="grid gap-5" novalidate @submit.prevent="submit">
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
            label="New password"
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
        <Button type="submit" :disabled="form.processing">Set password</Button>
    </form>
</template>
