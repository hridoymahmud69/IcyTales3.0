<script setup>
import BackToTop from '@/Components/Frontend/BackToTop.vue';
import SiteFooter from '@/Components/Frontend/SiteFooter.vue';
import SiteHeader from '@/Components/Frontend/SiteHeader.vue';
import { usePage } from '@inertiajs/vue3';
import { watch } from 'vue';
import { toast, Toaster } from 'vue-sonner';
import 'vue-sonner/style.css';

const page = usePage();

watch(
    () => page.props.flash,
    (flash) => {
        if (flash?.success) toast.success(flash.success);
        if (flash?.error) toast.error(flash.error);
    },
    { immediate: true },
);
</script>

<template>
    <div
        class="icy-site text-icy-ink flex min-h-screen flex-col overflow-x-clip bg-white antialiased"
    >
        <Toaster position="top-right" rich-colors close-button />
        <header>
            <SiteHeader />
        </header>
        <main class="flex-1">
            <slot />
        </main>
        <footer>
            <SiteFooter />
        </footer>
        <BackToTop />
    </div>
</template>
