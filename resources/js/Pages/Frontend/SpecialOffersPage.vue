<script setup>
import SummerSpecial from '@/Components/Frontend/Home/SummerSpecial.vue';
import NewsletterSection from '@/Components/Frontend/NewsletterSection.vue';
import CommitmentsSection from '@/Components/Frontend/Offers/CommitmentsSection.vue';
import DiscountSection from '@/Components/Frontend/Offers/DiscountSection.vue';
import PageBanner from '@/Components/Frontend/PageBanner.vue';
import { useCart } from '@/Composables/useCart';
import FrontendLayout from '@/Layouts/FrontendLayout.vue';
import { Head } from '@inertiajs/vue3';

defineOptions({ layout: FrontendLayout });

defineProps({
    offers: { type: Array, required: true },
    // Promoted coupon for the Summer Special banner; null hides the banner.
    promo: { type: Object, default: null },
    // Page copy (admin > Content > Pages > Special Offers); sections read it with usePageContent().
    content: { type: Object, required: true },
});

const { addToCart } = useCart();
</script>

<template>
    <Head title="Special Offers" />
    <PageBanner
        title="Special Offers"
        :crumbs="[{ label: 'Home', route: 'home' }, { label: 'Pages' }]"
    />
    <DiscountSection :products="offers" @add-to-cart="addToCart" />
    <SummerSpecial v-if="promo" :promo="promo" cta-route="shop.index" />
    <CommitmentsSection />
    <NewsletterSection />
</template>
