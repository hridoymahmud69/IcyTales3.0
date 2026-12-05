<script setup>
import NewsletterSection from '@/Components/Frontend/NewsletterSection.vue';
import PageBanner from '@/Components/Frontend/PageBanner.vue';
import ProductCarousel from '@/Components/Frontend/ProductCarousel.vue';
import ReviewCard from '@/Components/Frontend/Reviews/ReviewCard.vue';
import SectionHeading from '@/Components/Frontend/SectionHeading.vue';
import FrontendLayout from '@/Layouts/FrontendLayout.vue';
import { Head } from '@inertiajs/vue3';

defineOptions({ layout: FrontendLayout });

const quote =
    'est rui dolorem ipsum rui do sit amet, consectetur, adipise velit seu non numquam eiusm temora incidunt aut labore siner...';

// The first three reviews are from the design; the rest fill the carousel's second page.
const reviews = [
    {
        id: 1,
        name: 'Kevin Andrew',
        quote: `Quisuam ${quote}`,
        avatar: '/assets/frontend/review/client-1.jpg',
    },
    {
        id: 2,
        name: 'Peri James',
        quote: `Ruisuam ${quote}`,
        avatar: '/assets/frontend/review/client-2.jpg',
    },
    {
        id: 3,
        name: 'Naurth Reough',
        quote: `Nuisuam ${quote}`,
        avatar: '/assets/frontend/review/client-3.jpg',
    },
    {
        id: 4,
        name: 'Sophia Turner',
        quote: `Quisuam ${quote}`,
        avatar: '/assets/frontend/common/avatar-1.png',
    },
    {
        id: 5,
        name: 'Emma Collins',
        quote: `Ruisuam ${quote}`,
        avatar: '/assets/frontend/common/avatar-3.png',
    },
    {
        id: 6,
        name: 'Liam Carter',
        quote: `Nuisuam ${quote}`,
        avatar: '/assets/frontend/common/avatar-5.png',
    },
];
</script>

<template>
    <Head title="Reviews" />
    <PageBanner title="Review" />

    <section class="pt-20 pb-20 xl:pt-[142px] xl:pb-[150px]">
        <div class="mx-auto max-w-[1140px] px-5 sm:px-[15px]">
            <SectionHeading
                subtitle="Read testimonials from those who have enjoyed our artisan gelato."
                subtitle-class="xl:mt-5"
            >
                Hear From Our <em>Gelato</em><br />Enthusiasts
            </SectionHeading>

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
