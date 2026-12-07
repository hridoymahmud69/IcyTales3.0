<script setup>
import FaqSection from '@/Components/Frontend/Faq/FaqSection.vue';
import LimitedOfferSection from '@/Components/Frontend/Faq/LimitedOfferSection.vue';
import NewsletterSection from '@/Components/Frontend/NewsletterSection.vue';
import PageBanner from '@/Components/Frontend/PageBanner.vue';
import FrontendLayout from '@/Layouts/FrontendLayout.vue';
import { Head } from '@inertiajs/vue3';

defineOptions({ layout: FrontendLayout });
</script>

<template>
    <Head title="FAQ" />
    <PageBanner title="Faq's" />
    <FaqSection />
    <LimitedOfferSection />
    <NewsletterSection />
</template>
