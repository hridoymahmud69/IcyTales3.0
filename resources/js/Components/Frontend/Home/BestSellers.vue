<script setup>
import ProductCard from '@/Components/Frontend/ProductCard.vue';
import ProductCarousel from '@/Components/Frontend/ProductCarousel.vue';
import SectionHeading from '@/Components/Frontend/SectionHeading.vue';
import { usePageContent } from '@/Composables/pageContent';

const content = usePageContent();

defineProps({ products: { type: Array, required: true } });
defineEmits(['add-to-cart']);
</script>

<template>
    <section class="bg-white pt-20 pb-20 xl:pt-[142px] xl:pb-[162px]">
        <div class="mx-auto max-w-[1140px] px-5 sm:px-[15px]">
            <SectionHeading
                :text="content.best_sellers_heading"
                :subtitle="content.best_sellers_subtitle"
            />
            <ProductCarousel :items="products" class="mt-10 xl:mt-[50px]">
                <template #default="{ item }">
                    <ProductCard
                        :product="item"
                        variant="raised"
                        @add-to-cart="$emit('add-to-cart', $event)"
                    />
                </template>
            </ProductCarousel>
        </div>
    </section>
</template>
