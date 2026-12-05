<script setup>
import ProductCard from '@/Components/Frontend/ProductCard.vue';
import ProductCarousel from '@/Components/Frontend/ProductCarousel.vue';
import SectionHeading from '@/Components/Frontend/SectionHeading.vue';

defineProps({ products: { type: Array, required: true } });
defineEmits(['add-to-cart']);
</script>

<template>
    <section class="bg-white pt-20 pb-20 xl:pt-[142px] xl:pb-[162px]">
        <div class="mx-auto max-w-[1140px] px-5 sm:px-[15px]">
            <SectionHeading
                subtitle="Discover the favorites that keep our customers coming back for more."
            >
                Our <em>Best</em> Sellers
            </SectionHeading>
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
