<script setup>
import PageBanner from '@/Components/Frontend/PageBanner.vue';
import ProductDetails from '@/Components/Frontend/Product/ProductDetails.vue';
import ProductGallery from '@/Components/Frontend/Product/ProductGallery.vue';
import ProductTabs from '@/Components/Frontend/Product/ProductTabs.vue';
import ProductCard from '@/Components/Frontend/ProductCard.vue';
import ProductCarousel from '@/Components/Frontend/ProductCarousel.vue';
import SectionHeading from '@/Components/Frontend/SectionHeading.vue';
import { useCart } from '@/Composables/useCart';
import FrontendLayout from '@/Layouts/FrontendLayout.vue';
import { Head } from '@inertiajs/vue3';

defineOptions({ layout: FrontendLayout });

defineProps({
    product: { type: Object, required: true },
    related: { type: Array, required: true },
    reviews: { type: Object, required: true },
});

const { addToCart } = useCart();
</script>

<template>
    <Head :title="product.name" />
    <PageBanner
        title="Product Detail"
        :crumbs="[
            { label: 'Home', route: 'home' },
            { label: 'Shop', route: 'shop.index' },
        ]"
    />

    <section class="pt-20 xl:pt-[125px]">
        <div class="mx-auto max-w-[1140px] px-5 sm:px-[15px]">
            <div
                class="grid gap-12 lg:grid-cols-[minmax(0,600px)_minmax(0,1fr)] lg:gap-[65px]"
            >
                <ProductGallery
                    :images="product.gallery"
                    :name="product.name"
                    :background="product.card_color ?? '#FFF8F2'"
                />
                <ProductDetails :product="product" class="lg:pt-2" />
            </div>

            <ProductTabs
                :product="product"
                :reviews="reviews"
                class="mt-16 xl:mt-[70px]"
            />
        </div>
    </section>

    <section
        v-if="related.length"
        class="pt-20 pb-20 xl:pt-[100px] xl:pb-[150px]"
    >
        <div class="mx-auto max-w-[1140px] px-5 sm:px-[15px]">
            <SectionHeading
                subtitle="Choose from some of related products"
                subtitle-class="xl:mt-5"
            >
                Related <em>Products</em>
            </SectionHeading>
            <ProductCarousel :items="related" class="mt-10 xl:mt-[50px]">
                <template #default="{ item }">
                    <ProductCard
                        :product="item"
                        variant="raised"
                        @add-to-cart="addToCart"
                    />
                </template>
            </ProductCarousel>
        </div>
    </section>
</template>
