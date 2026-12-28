<script setup>
import Footer from '@/Components/Storefront/Footer.vue';
import Navbar from '@/Components/Storefront/Navbar.vue';
</script>

<template>
    <div class="flex min-h-screen flex-col">
        <Navbar />
        <main id="content" class="mx-auto w-full max-w-[1202px] flex-1 px-4 py-12 lg:py-20"><slot /></main>
        <Footer />
    </div>
</template>
