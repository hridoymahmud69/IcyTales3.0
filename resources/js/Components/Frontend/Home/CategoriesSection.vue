<script setup>
import CategoryCard from '@/Components/Frontend/CategoryCard.vue';
import SectionHeading from '@/Components/Frontend/SectionHeading.vue';
import { useSiteLinks } from '@/Composables/useSiteLinks';

defineProps({ categories: { type: Array, required: true } });

const { href, has } = useSiteLinks();
const categoryHref = (category) =>
    has('shop.index') ? `${href('shop.index')}?category=${category.slug}` : '#';
</script>

<template>
    <section class="bg-white pt-20 pb-20 xl:pt-[142px] xl:pb-[150px]">
        <div class="mx-auto max-w-[1520px] px-5 sm:px-[15px]">
            <SectionHeading
                subtitle="Browse through our different categories to find your favorite ice cream treats."
                subtitle-class="xl:mt-6"
            >
                Explore Our <em>Categories</em>
            </SectionHeading>
            <div
                class="mt-10 grid gap-[30px] sm:grid-cols-2 xl:mt-[52px] xl:grid-cols-4"
            >
                <CategoryCard
                    v-for="category in categories"
                    :key="category.id"
                    :category="category"
                    :href="categoryHref(category)"
                />
            </div>
        </div>
    </section>
</template>
