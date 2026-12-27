<script setup>
import { Head, setLayoutProps, useForm } from '@inertiajs/vue3';
import FormField from '@/Components/FormField.vue';
import SelectField from '@/Components/SelectField.vue';
import { Button } from '@/Components/ui/button';
import AdminLayout from '@/Layouts/AdminLayout.vue';

defineProps({ roles: { type: Array, required: true } });

const action = window.route('admin.admins.store');
const form = useForm({ name: '', email: '', role: '' }).withPrecognition('post', action);

defineOptions({ layout: AdminLayout });
setLayoutProps({ title: 'Add administrator' });
</script>

<template>
    <div class="grid gap-6">
        <Head title="Add administrator" />
        <p class="text-muted-foreground">They will be emailed a link to set their own password.</p>
        <form class="grid max-w-md gap-5" novalidate @submit.prevent="form.post(action)">
            <FormField id="name" v-model="form.name" label="Name" :error="form.errors.name" @change="form.validate('name')" />
            <FormField
                id="email"
                v-model="form.email"
                label="Email"
                type="email"
                :error="form.errors.email"
                @change="form.validate('email')"
            />
            <SelectField
                id="role"
                v-model="form.role"
                label="Role"
                :options="roles"
                :error="form.errors.role"
                @change="form.validate('role')"
            />
            <Button type="submit" :disabled="form.processing">Add administrator</Button>
        </form>
    </div>
</template>
