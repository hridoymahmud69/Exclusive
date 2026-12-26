<script setup>
import { Head, Link, useForm, usePage } from '@inertiajs/vue3';
import FormField from '@/Components/FormField.vue';
import StatusMessage from '@/Components/StatusMessage.vue';
import { Button } from '@/Components/ui/button';
import { Card, CardContent, CardDescription, CardHeader } from '@/Components/ui/card';
import StorefrontLayout from '@/Layouts/StorefrontLayout.vue';

defineProps({ emailVerified: { type: Boolean, required: true } });

const user = usePage().props.auth.user;
const profileUrl = window.route('profile.update');

const profile = useForm({ name: user.name, email: user.email }).withPrecognition('patch', profileUrl);
const password = useForm({ current_password: '', password: '', password_confirmation: '' });
const removal = useForm({ password: '' });

const saveProfile = () => profile.patch(profileUrl, { preserveScroll: true });
// Not onFinish: after a success, Inertia has already made the submitted values the new defaults by then.
const changePassword = () =>
    password.put(window.route('password.update'), {
        onSuccess: () => password.reset(),
        onError: () => password.reset(),
    });
const deleteAccount = () =>
    removal.delete(window.route('profile.destroy'), { preserveScroll: true, onFinish: () => removal.reset() });
</script>

<template>
    <StorefrontLayout>
        <Head title="Profile" />
        <div class="mx-auto grid max-w-2xl gap-6">
            <h1 class="text-2xl font-semibold">Profile</h1>
            <StatusMessage />

            <Card>
                <CardHeader>
                    <h2 class="leading-none font-semibold">Your details</h2>
                    <CardDescription>If you change your email, you will need to verify it again.</CardDescription>
                </CardHeader>
                <CardContent>
                    <form class="grid gap-5" novalidate @submit.prevent="saveProfile">
                        <FormField
                            id="name"
                            v-model="profile.name"
                            label="Name"
                            autocomplete="name"
                            :error="profile.errors.name"
                            @change="profile.validate('name')"
                        />
                        <FormField
                            id="email"
                            v-model="profile.email"
                            label="Email"
                            type="email"
                            autocomplete="username"
                            :error="profile.errors.email"
                            @change="profile.validate('email')"
                        />
                        <p v-if="!emailVerified" class="text-sm">
                            Your email address is not verified.
                            <Link
                                :href="route('verification.send')"
                                method="post"
                                as="button"
                                type="button"
                                class="underline underline-offset-4"
                            >
                                Send a verification link
                            </Link>
                        </p>
                        <Button type="submit" class="justify-self-start" :disabled="profile.processing">Save</Button>
                    </form>
                </CardContent>
            </Card>

            <Card>
                <CardHeader>
                    <h2 class="leading-none font-semibold">Change password</h2>
                    <CardDescription>You will be logged out on your other devices.</CardDescription>
                </CardHeader>
                <CardContent>
                    <form class="grid gap-5" novalidate @submit.prevent="changePassword">
                        <FormField
                            id="current_password"
                            v-model="password.current_password"
                            label="Current password"
                            type="password"
                            autocomplete="current-password"
                            :error="password.errors.current_password"
                        />
                        <FormField
                            id="new_password"
                            v-model="password.password"
                            label="New password"
                            type="password"
                            autocomplete="new-password"
                            :error="password.errors.password"
                        />
                        <FormField
                            id="password_confirmation"
                            v-model="password.password_confirmation"
                            label="Confirm new password"
                            type="password"
                            autocomplete="new-password"
                        />
                        <Button type="submit" class="justify-self-start" :disabled="password.processing">
                            Change password
                        </Button>
                    </form>
                </CardContent>
            </Card>

            <Card>
                <CardHeader>
                    <h2 class="leading-none font-semibold">Delete account</h2>
                    <CardDescription>This permanently deletes your account and cannot be undone.</CardDescription>
                </CardHeader>
                <CardContent>
                    <form class="grid gap-5" novalidate @submit.prevent="deleteAccount">
                        <FormField
                            id="delete_password"
                            v-model="removal.password"
                            label="Enter your password to confirm"
                            type="password"
                            autocomplete="current-password"
                            :error="removal.errors.password"
                        />
                        <Button
                            type="submit"
                            variant="destructive"
                            class="justify-self-start"
                            :disabled="removal.processing"
                        >
                            Delete account
                        </Button>
                    </form>
                </CardContent>
            </Card>
        </div>
    </StorefrontLayout>
</template>
