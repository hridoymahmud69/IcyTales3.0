<script setup>
import NewsletterSection from '@/Components/Frontend/NewsletterSection.vue';
import PageBanner from '@/Components/Frontend/PageBanner.vue';
import SectionHeading from '@/Components/Frontend/SectionHeading.vue';
import TeamMemberCard from '@/Components/Frontend/TeamMemberCard.vue';
import FrontendLayout from '@/Layouts/FrontendLayout.vue';
import { Head } from '@inertiajs/vue3';

defineOptions({ layout: FrontendLayout });

defineProps({
    // Page copy (admin > Content > Pages).
    content: { type: Object, required: true },
    // Active team members (admin > Content > Team).
    team: { type: Array, required: true },
});
</script>

<template>
    <Head title="Our Team" />
    <PageBanner title="Our Team" current="Team" />

    <section class="pt-20 pb-20 xl:pt-[142px] xl:pb-[150px]">
        <div class="mx-auto max-w-[1140px] px-5 sm:px-[15px]">
            <SectionHeading
                :text="content.heading"
                :subtitle="content.subtitle"
            />

            <div
                class="mt-10 grid grid-cols-1 gap-x-[30px] gap-y-14 sm:grid-cols-2 lg:grid-cols-3 xl:mt-[50px] xl:gap-y-[75px]"
            >
                <TeamMemberCard
                    v-for="member in team"
                    :key="member.id"
                    :member="member"
                />
            </div>
        </div>
    </section>

    <NewsletterSection />
</template>
