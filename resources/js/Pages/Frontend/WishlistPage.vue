<script setup>
import PageBanner from '@/Components/Frontend/PageBanner.vue';
import PillButton from '@/Components/Frontend/PillButton.vue';
import ProductCard from '@/Components/Frontend/ProductCard.vue';
import { useSiteLinks } from '@/Composables/useSiteLinks';
import { useWishlist } from '@/Composables/useWishlist';
import FrontendLayout from '@/Layouts/FrontendLayout.vue';
import { Head } from '@inertiajs/vue3';

defineOptions({ layout: FrontendLayout });

defineProps({
    // Saved products still on sale, newest first (session wishlist).
    products: { type: Array, required: true },
});

const { href } = useSiteLinks();
// The card's cart button moves the product: into the cart, off the wishlist.
const { moveToCart } = useWishlist();
</script>

<template>
    <Head title="Wishlist" />
    <PageBanner title="Wishlist" />

    <section class="pt-20 pb-20 xl:pt-[130px] xl:pb-[150px]">
        <div class="mx-auto max-w-[1140px] px-5 sm:px-[15px]">
            <div
                v-if="!products.length"
                class="mx-auto flex max-w-[560px] flex-col items-center text-center"
            >
                <h2
                    class="font-berkshire text-icy-ink text-[40px] leading-tight"
                >
                    Your wishlist is empty
                </h2>
                <p class="text-icy-body mt-4 text-[18px] leading-7">
                    Tap the heart on any treat to save it here for later.
                </p>
                <PillButton :href="href('shop.index')" class="mt-8">
                    Browse the Shop
                </PillButton>
            </div>

            <template v-else>
                <div
                    class="border-icy-line flex flex-wrap items-center justify-between gap-4 border-b pb-7"
                >
                    <h2 class="text-icy-ink text-[18px] leading-6 font-bold">
                        Saved for later
                    </h2>
                    <p class="text-icy-body text-[16px]">
                        {{ products.length }}
                        {{ products.length === 1 ? 'product' : 'products' }}
                        · the cart button moves a product to your cart
                    </p>
                </div>
                <div
                    class="mt-10 grid gap-[30px] sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4"
                >
                    <ProductCard
                        v-for="product in products"
                        :key="product.id"
                        :product="product"
                        variant="raised"
                        @add-to-cart="moveToCart"
                    />
                </div>
            </template>
        </div>
    </section>
</template>
