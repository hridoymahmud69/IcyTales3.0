<script setup>
import FaqSection from '@/Components/Frontend/Faq/FaqSection.vue';
import LimitedOfferSection from '@/Components/Frontend/Faq/LimitedOfferSection.vue';
import NewsletterSection from '@/Components/Frontend/NewsletterSection.vue';
import PageBanner from '@/Components/Frontend/PageBanner.vue';
import FrontendLayout from '@/Layouts/FrontendLayout.vue';
import { Head } from '@inertiajs/vue3';

defineOptions({ layout: FrontendLayout });

defineProps({
    // Coupon from Site settings > Store; null hides the offer section.
    offer: { type: Object, default: null },
});
</script>

<template>
    <Head title="FAQ" />
    <PageBanner title="Faq's" />
    <FaqSection />
    <LimitedOfferSection v-if="offer" :offer="offer" />
    <NewsletterSection />
</template>
