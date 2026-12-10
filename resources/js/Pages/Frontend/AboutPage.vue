<script setup>
import JourneySection from '@/Components/Frontend/About/JourneySection.vue';
import MissionSection from '@/Components/Frontend/About/MissionSection.vue';
import StatisticsSection from '@/Components/Frontend/About/StatisticsSection.vue';
import TeamSection from '@/Components/Frontend/About/TeamSection.vue';
import NewsletterSection from '@/Components/Frontend/NewsletterSection.vue';
import PageBanner from '@/Components/Frontend/PageBanner.vue';
import FrontendLayout from '@/Layouts/FrontendLayout.vue';
import { Head } from '@inertiajs/vue3';

defineOptions({ layout: FrontendLayout });

defineProps({
    // Active team members for the carousel (admin > Content > Team).
    team: { type: Array, required: true },
    // Page copy (admin > Content > Pages > About Us); sections read it with usePageContent().
    content: { type: Object, required: true },
});
</script>

<template>
    <Head title="About Us" />
    <PageBanner title="About Us" />
    <JourneySection />
    <MissionSection />
    <StatisticsSection v-if="content.stats?.length" />
    <TeamSection v-if="team.length" :team="team" />
    <NewsletterSection />
</template>
