<script setup>
import LegalContent from '@/Components/Frontend/LegalContent.vue';
import PageBanner from '@/Components/Frontend/PageBanner.vue';
import { paragraphs } from '@/Composables/pageContent';
import FrontendLayout from '@/Layouts/FrontendLayout.vue';
import { Head } from '@inertiajs/vue3';
import { computed } from 'vue';

defineOptions({ layout: FrontendLayout });

const props = defineProps({
    // Page copy (admin > Content > Pages): heading, intro, sections [{ heading, body }], outro.
    content: { type: Object, required: true },
});

const sections = computed(() =>
    (props.content.sections ?? []).map((section) => ({
        heading: section.heading,
        paragraphs: paragraphs(section.body),
    })),
);
</script>

<template>
    <Head title="Terms & Conditions" />
    <PageBanner title="Terms & Conditions" />
    <LegalContent
        :heading="content.heading"
        :intro="paragraphs(content.intro)"
        :sections="sections"
        :outro="paragraphs(content.outro)"
    />
</template>
