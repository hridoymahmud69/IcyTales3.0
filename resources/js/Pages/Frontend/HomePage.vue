<script setup>
import BestSellers from '@/Components/Frontend/Home/BestSellers.vue';
import CategoriesSection from '@/Components/Frontend/Home/CategoriesSection.vue';
import ClassicFavorites from '@/Components/Frontend/Home/ClassicFavorites.vue';
import HeroSection from '@/Components/Frontend/Home/HeroSection.vue';
import ReliveSection from '@/Components/Frontend/Home/ReliveSection.vue';
import SummerSpecial from '@/Components/Frontend/Home/SummerSpecial.vue';
import TestimonialsSection from '@/Components/Frontend/Home/TestimonialsSection.vue';
import InstagramSection from '@/Components/Frontend/InstagramSection.vue';
import NewsletterSection from '@/Components/Frontend/NewsletterSection.vue';
import { useCart } from '@/Composables/useCart';
import FrontendLayout from '@/Layouts/FrontendLayout.vue';
import { Head } from '@inertiajs/vue3';

defineOptions({ layout: FrontendLayout });

defineProps({
    favorites: { type: Array, required: true },
    bestSellers: { type: Array, required: true },
    categories: { type: Array, required: true },
    // Promoted coupon for the Summer Special banner; null hides the banner.
    promo: { type: Object, default: null },
    testimonials: { type: Array, default: () => [] },
});

const { addToCart } = useCart();
</script>

<template>
    <Head title="Home" />
    <HeroSection />
    <ReliveSection />
    <ClassicFavorites :products="favorites" @add-to-cart="addToCart" />
    <CategoriesSection :categories="categories" />
    <SummerSpecial v-if="promo" :promo="promo" />
    <BestSellers :products="bestSellers" @add-to-cart="addToCart" />
    <TestimonialsSection
        v-if="testimonials.length"
        :testimonials="testimonials"
    />
    <NewsletterSection />
    <InstagramSection />
</template>
