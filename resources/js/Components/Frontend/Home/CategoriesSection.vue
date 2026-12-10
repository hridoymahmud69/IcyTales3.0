<script setup>
import CategoryCard from '@/Components/Frontend/CategoryCard.vue';
import SectionHeading from '@/Components/Frontend/SectionHeading.vue';
import { usePageContent } from '@/Composables/pageContent';
import { useSiteLinks } from '@/Composables/useSiteLinks';

const content = usePageContent();

defineProps({ categories: { type: Array, required: true } });

const { href, has } = useSiteLinks();
// Opens the shop filtered to the category (the shop reads categories[]=slug).
const categoryHref = (category) =>
    has('shop.index')
        ? `${href('shop.index')}?${new URLSearchParams([['categories[]', category.slug]])}`
        : '#';
</script>

<template>
    <section class="bg-white pt-20 pb-20 xl:pt-[142px] xl:pb-[150px]">
        <div class="mx-auto max-w-[1520px] px-5 sm:px-[15px]">
            <SectionHeading
                :text="content.categories_heading"
                :subtitle="content.categories_subtitle"
                subtitle-class="xl:mt-6"
            />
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
