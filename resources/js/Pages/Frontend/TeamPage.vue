<script setup>
import NewsletterSection from '@/Components/Frontend/NewsletterSection.vue';
import PageBanner from '@/Components/Frontend/PageBanner.vue';
import SectionHeading from '@/Components/Frontend/SectionHeading.vue';
import TeamMemberCard from '@/Components/Frontend/TeamMemberCard.vue';
import { teamMembers } from '@/Composables/teamMembers';
import FrontendLayout from '@/Layouts/FrontendLayout.vue';
import { Head } from '@inertiajs/vue3';

defineOptions({ layout: FrontendLayout });
</script>

<template>
    <Head title="Our Team" />
    <PageBanner title="Our Team" current="Team" />

    <section class="pt-20 pb-20 xl:pt-[142px] xl:pb-[150px]">
        <div class="mx-auto max-w-[1140px] px-5 sm:px-[15px]">
            <SectionHeading
                subtitle="Get to know the friendly faces behind your favorite flavors."
            >
                Our <em>Team</em> Members
            </SectionHeading>

            <div
                class="mt-10 grid grid-cols-1 gap-x-[30px] gap-y-14 sm:grid-cols-2 lg:grid-cols-3 xl:mt-[50px] xl:gap-y-[75px]"
            >
                <TeamMemberCard
                    v-for="member in teamMembers"
                    :key="member.id"
                    :member="member"
                />
            </div>
        </div>
    </section>

    <NewsletterSection />
</template>
