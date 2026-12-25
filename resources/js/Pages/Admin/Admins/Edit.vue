<script setup>
import { Head, setLayoutProps, useForm } from '@inertiajs/vue3';
import FormField from '@/Components/FormField.vue';
import SelectField from '@/Components/SelectField.vue';
import { Button } from '@/Components/ui/button';
import { Checkbox } from '@/Components/ui/checkbox';
import { Label } from '@/Components/ui/label';
import AdminLayout from '@/Layouts/AdminLayout.vue';

const props = defineProps({
    admin: { type: Object, required: true },
    roles: { type: Array, required: true },
});

const action = window.route('admin.admins.update', props.admin.id);
const form = useForm({
    name: props.admin.name,
    role: props.admin.role ?? '',
    is_active: props.admin.is_active,
}).withPrecognition('put', action);

defineOptions({ layout: AdminLayout });
setLayoutProps({ title: `Edit ${props.admin.name}` });
</script>

<template>
    <div class="grid gap-6">
        <Head :title="`Edit ${admin.name}`" />
        <p class="text-muted-foreground">{{ admin.email }}</p>
        <form class="grid max-w-md gap-5" novalidate @submit.prevent="form.put(action)">
            <FormField id="name" v-model="form.name" label="Name" :error="form.errors.name" @change="form.validate('name')" />
            <SelectField
                id="role"
                v-model="form.role"
                label="Role"
                :options="roles"
                :error="form.errors.role"
                @change="form.validate('role')"
            />
            <div class="flex items-center gap-2">
                <Checkbox id="is_active" v-model="form.is_active" />
                <Label for="is_active">Can log in</Label>
            </div>
            <Button type="submit" :disabled="form.processing">Save changes</Button>
        </form>
    </div>
</template>
