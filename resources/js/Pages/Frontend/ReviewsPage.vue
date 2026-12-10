<script setup>
import NewsletterSection from '@/Components/Frontend/NewsletterSection.vue';
import PageBanner from '@/Components/Frontend/PageBanner.vue';
import ProductCarousel from '@/Components/Frontend/ProductCarousel.vue';
import ReviewCard from '@/Components/Frontend/Reviews/ReviewCard.vue';
import SectionHeading from '@/Components/Frontend/SectionHeading.vue';
import FrontendLayout from '@/Layouts/FrontendLayout.vue';
import { Head } from '@inertiajs/vue3';

defineOptions({ layout: FrontendLayout });

defineProps({
    // Page copy (admin > Content > Pages).
    content: { type: Object, required: true },
    // Active testimonials marked "show on Reviews page".
    reviews: { type: Array, required: true },
});
</script>

<template>
    <Head title="Reviews" />
    <PageBanner title="Review" />

    <section class="pt-20 pb-20 xl:pt-[142px] xl:pb-[150px]">
        <div class="mx-auto max-w-[1140px] px-5 sm:px-[15px]">
            <SectionHeading
                :text="content.heading"
                :subtitle="content.subtitle"
                subtitle-class="xl:mt-5"
            />

            <ProductCarousel
                :items="reviews"
                item-class="md:w-1/2 lg:w-1/3"
                dots-class="mt-[54px]"
                class="mt-10 xl:mt-[50px]"
            >
                <template #default="{ item }">
                    <ReviewCard :review="item" />
                </template>
            </ProductCarousel>
        </div>
    </section>

    <NewsletterSection />
</template>
