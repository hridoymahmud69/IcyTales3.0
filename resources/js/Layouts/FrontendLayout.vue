<template>
    <div class="main-layout-wrapper">
        <Toaster
            position="top-right"
            closeButton="true"
            closeButtonPosition="top-left"
            richColors
        />
        <header>
            <MainNavbar />
        </header>
        <main>
            <slot />
        </main>
        <footer>
            <Footer />
        </footer>
    </div>
</template>

<script setup>
import Footer from '@/Components/LandingComponents/Footer.vue';
import MainNavbar from '@/Components/MainNavbar.vue';
import { Toaster } from 'vue-sonner';
import 'vue-sonner/style.css';
</script>

<style>
html,
body {
    height: 100%;
    margin: 0;
}

/* Main layout wrapper */
.main-layout-wrapper {
    min-height: 100vh;
    display: flex;
    flex-direction: column;
}

/* Your main content area (the part with hero, advantages, FAQ, etc.) */
main {
    flex: 1;
}
</style>
