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
    <section
        class="bg-icy-wash-reverse relative overflow-hidden pt-20 pb-20 xl:pt-[142px] xl:pb-[162px]"
    >
        <img
            src="/assets/frontend/home/classic-left.png"
            alt=""
            aria-hidden="true"
            width="283"
            height="437"
            class="pointer-events-none absolute top-[136px] left-0 hidden min-[1500px]:block"
        />
        <img
            src="/assets/frontend/home/classic-right.png"
            alt=""
            aria-hidden="true"
            width="212"
            height="500"
            class="pointer-events-none absolute top-[388px] right-0 hidden min-[1500px]:block"
        />
        <div class="relative mx-auto max-w-[1140px] px-5 sm:px-[15px]">
            <SectionHeading
                :text="content.favorites_heading"
                :subtitle="content.favorites_subtitle"
            />
            <ProductCarousel :items="products" class="mt-10 xl:mt-[50px]">
                <template #default="{ item }">
                    <ProductCard
                        :product="item"
                        @add-to-cart="$emit('add-to-cart', $event)"
                    />
                </template>
            </ProductCarousel>
        </div>
    </section>
</template>
