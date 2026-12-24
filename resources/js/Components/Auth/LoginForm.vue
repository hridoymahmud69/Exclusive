<script setup>
import { Link, useForm } from '@inertiajs/vue3';
import { LoaderCircle } from '@lucide/vue';
import FormField from '@/Components/FormField.vue';
import { Button } from '@/Components/ui/button';
import { Checkbox } from '@/Components/ui/checkbox';
import { Label } from '@/Components/ui/label';

const props = defineProps({
    action: { type: String, required: true },
    forgotPasswordUrl: { type: String, required: true },
});

const form = useForm({ email: '', password: '', remember: false }).withPrecognition('post', props.action);

const submit = () => form.post(props.action, { onError: () => form.reset('password') });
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
            label="Password"
            type="password"
            autocomplete="current-password"
            :error="form.errors.password"
        />
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-2">
                <Checkbox id="remember" v-model="form.remember" />
                <Label for="remember">Remember me</Label>
            </div>
            <Link :href="forgotPasswordUrl" class="text-sm underline underline-offset-4">Forgot password?</Link>
        </div>
        <Button type="submit" :disabled="form.processing">
            <LoaderCircle v-if="form.processing" class="animate-spin" />
            Log in
        </Button>
    </form>
</template>
