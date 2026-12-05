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
import { useSiteLinks } from '@/Composables/useSiteLinks';
import FrontendLayout from '@/Layouts/FrontendLayout.vue';
import { Head, router } from '@inertiajs/vue3';
import { toast } from 'vue-sonner';

defineOptions({ layout: FrontendLayout });

defineProps({
    favorites: { type: Array, required: true },
    bestSellers: { type: Array, required: true },
    categories: { type: Array, required: true },
});

const { href, has } = useSiteLinks();

const addToCart = (product) => {
    // The cart routes arrive with the shop phase; until then just acknowledge the click.
    if (!has('cart.add')) {
        toast(`${product.name} — online ordering is coming soon.`);
        return;
    }
    router.post(
        href('cart.add'),
        { product_id: product.id, quantity: 1 },
        { preserveScroll: true },
    );
};
</script>

<template>
    <Head title="Home" />
    <HeroSection />
    <ReliveSection />
    <ClassicFavorites :products="favorites" @add-to-cart="addToCart" />
    <CategoriesSection :categories="categories" />
    <SummerSpecial />
    <BestSellers :products="bestSellers" @add-to-cart="addToCart" />
    <TestimonialsSection />
    <NewsletterSection />
    <InstagramSection />
</template>
