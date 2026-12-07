<script setup>
import ProductCard from '@/Components/Frontend/ProductCard.vue';
import ProductCarousel from '@/Components/Frontend/ProductCarousel.vue';
import SectionHeading from '@/Components/Frontend/SectionHeading.vue';

defineProps({
    products: { type: Array, required: true },
});

const emit = defineEmits(['add-to-cart']);
</script>

<template>
    <section class="pt-20 pb-20 xl:pt-[142px] xl:pb-[162px]">
        <div class="mx-auto max-w-[1140px] px-5 sm:px-[15px]">
            <SectionHeading
                subtitle="Discover the favorites that keep our customers coming back for more."
            >
                Upto <em>30%</em> Discount
            </SectionHeading>

            <ProductCarousel
                v-if="products.length"
                :items="products"
                class="mt-10 xl:mt-[50px]"
            >
                <template #default="{ item }">
                    <ProductCard
                        :product="item"
                        variant="raised"
                        @add-to-cart="emit('add-to-cart', $event)"
                    />
                </template>
            </ProductCarousel>
            <p v-else class="text-icy-body mt-10 text-center text-[18px]">
                No offers are running right now — check back soon!
            </p>
        </div>
    </section>
</template>
