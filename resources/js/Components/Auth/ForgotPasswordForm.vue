<script setup>
import { Link, useForm } from '@inertiajs/vue3';
import FormField from '@/Components/FormField.vue';
import { Button } from '@/Components/ui/button';

const props = defineProps({
    action: { type: String, required: true },
    loginUrl: { type: String, required: true },
});

const form = useForm({ email: '' }).withPrecognition('post', props.action);
</script>

<template>
    <form class="grid gap-5" novalidate @submit.prevent="form.post(action)">
        <FormField
            id="email"
            v-model="form.email"
            label="Email"
            type="email"
            autocomplete="username"
            :error="form.errors.email"
            @change="form.validate('email')"
        />
        <Button type="submit" :disabled="form.processing">Email me a link</Button>
        <Link :href="loginUrl" class="text-center text-sm underline underline-offset-4">Back to login</Link>
    </form>
</template>
