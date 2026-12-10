<script setup>
import FaqSection from '@/Components/Frontend/Faq/FaqSection.vue';
import LimitedOfferSection from '@/Components/Frontend/Faq/LimitedOfferSection.vue';
import NewsletterSection from '@/Components/Frontend/NewsletterSection.vue';
import PageBanner from '@/Components/Frontend/PageBanner.vue';
import FrontendLayout from '@/Layouts/FrontendLayout.vue';
import { Head } from '@inertiajs/vue3';

defineOptions({ layout: FrontendLayout });

defineProps({
    faqs: { type: Array, required: true },
    // Page copy (admin > Content > Pages > FAQ); sections read it with usePageContent().
    content: { type: Object, required: true },
    // Coupon from Site settings > Store; null hides the offer section.
    offer: { type: Object, default: null },
});
</script>

<template>
    <Head title="FAQ" />
    <PageBanner title="Faq's" />
    <FaqSection v-if="faqs.length" :faqs="faqs" />
    <LimitedOfferSection v-if="offer" :offer="offer" />
    <NewsletterSection />
</template>
