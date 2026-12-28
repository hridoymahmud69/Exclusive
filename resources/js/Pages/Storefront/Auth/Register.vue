<script setup>
import { Head, Link, useForm, usePage } from '@inertiajs/vue3';
import StorefrontLayout from '@/Layouts/StorefrontLayout.vue';

const page = usePage();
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
        <div class="grid items-center gap-16 lg:grid-cols-[1fr_371px] xl:gap-32">
            <!-- Stands in for the design's photo until the images arrive. -->
            <div class="bg-muted hidden h-[600px] place-content-center rounded-md lg:grid" aria-hidden="true">
                <span class="font-heading text-foreground/15 text-6xl font-bold tracking-wide">{{ page.props.shop.name }}</span>
            </div>

            <div class="mx-auto grid w-full max-w-[371px] gap-8">
                <div class="grid gap-4">
                    <h1 class="font-heading text-3xl font-semibold tracking-wide">Create an account</h1>
                    <p>Enter your details below</p>
                </div>

                <p v-if="page.props.flash.status" role="status" class="bg-muted rounded-md border px-4 py-3 text-sm">
                    {{ page.props.flash.status }}
                </p>
                <p
                    v-if="page.props.flash.error"
                    role="alert"
                    class="border-destructive/50 text-destructive rounded-md border px-4 py-3 text-sm"
                >
                    {{ page.props.flash.error }}
                </p>

                <form class="grid gap-5" novalidate @submit.prevent="submit">
                    <div class="grid gap-2">
                        <label for="name" class="text-sm leading-none font-medium">Name</label>
                        <input
                            id="name"
                            v-model="form.name"
                            type="text"
                            autocomplete="name"
                            class="focus-visible:border-foreground aria-invalid:border-destructive h-10 w-full border-b border-[#808080] bg-transparent text-base outline-none focus-visible:shadow-[0_1px_0_#000] md:text-sm"
                            :aria-invalid="form.errors.name ? true : undefined"
                            :aria-describedby="form.errors.name ? 'name-error' : undefined"
                            @change="form.validate('name')"
                        />
                        <p v-if="form.errors.name" id="name-error" class="text-destructive text-sm">{{ form.errors.name }}</p>
                    </div>
                    <div class="grid gap-2">
                        <label for="email" class="text-sm leading-none font-medium">Email</label>
                        <input
                            id="email"
                            v-model="form.email"
                            type="email"
                            autocomplete="username"
                            class="focus-visible:border-foreground aria-invalid:border-destructive h-10 w-full border-b border-[#808080] bg-transparent text-base outline-none focus-visible:shadow-[0_1px_0_#000] md:text-sm"
                            :aria-invalid="form.errors.email ? true : undefined"
                            :aria-describedby="form.errors.email ? 'email-error' : undefined"
                            @change="form.validate('email')"
                        />
                        <p v-if="form.errors.email" id="email-error" class="text-destructive text-sm">{{ form.errors.email }}</p>
                    </div>
                    <div class="grid gap-2">
                        <label for="password" class="text-sm leading-none font-medium">Password</label>
                        <input
                            id="password"
                            v-model="form.password"
                            type="password"
                            autocomplete="new-password"
                            class="focus-visible:border-foreground aria-invalid:border-destructive h-10 w-full border-b border-[#808080] bg-transparent text-base outline-none focus-visible:shadow-[0_1px_0_#000] md:text-sm"
                            :aria-invalid="form.errors.password ? true : undefined"
                            :aria-describedby="form.errors.password ? 'password-error' : undefined"
                        />
                        <p v-if="form.errors.password" id="password-error" class="text-destructive text-sm">{{ form.errors.password }}</p>
                    </div>
                    <div class="grid gap-2">
                        <label for="password_confirmation" class="text-sm leading-none font-medium">Confirm password</label>
                        <input
                            id="password_confirmation"
                            v-model="form.password_confirmation"
                            type="password"
                            autocomplete="new-password"
                            class="focus-visible:border-foreground aria-invalid:border-destructive h-10 w-full border-b border-[#808080] bg-transparent text-base outline-none focus-visible:shadow-[0_1px_0_#000] md:text-sm"
                            @change="form.validate('password')"
                        />
                    </div>
                    <button
                        type="submit"
                        class="bg-primary text-primary-foreground focus-visible:ring-ring/50 h-14 rounded-md font-medium transition-colors outline-none hover:bg-(--primary-hover) focus-visible:ring-3 disabled:pointer-events-none disabled:opacity-50"
                        :disabled="form.processing"
                    >
                        Create account
                    </button>
                </form>

                <p class="text-center">
                    Already have an account?
                    <Link :href="route('login')" class="font-medium underline underline-offset-4">Log in</Link>
                </p>
            </div>
        </div>
    </StorefrontLayout>
</template>
