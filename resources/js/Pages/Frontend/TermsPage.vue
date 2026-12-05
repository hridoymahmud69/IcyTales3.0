<script setup>
import LegalContent from '@/Components/Frontend/LegalContent.vue';
import PageBanner from '@/Components/Frontend/PageBanner.vue';
import FrontendLayout from '@/Layouts/FrontendLayout.vue';
import { Head } from '@inertiajs/vue3';

defineOptions({ layout: FrontendLayout });

const sections = [
    {
        heading: '1. Use of Website:',
        paragraphs: [
            'Your use of our website is subject to these Terms and Conditions. You must be at least 18 years old to use our services.',
        ],
    },
    {
        heading: '2. User Account:',
        paragraphs: [
            'You are responsible for maintaining the confidentiality of your account and password. You agree to provide accurate and complete information when creating an account.',
        ],
    },
    {
        heading: '3. Intellectual Property:',
        paragraphs: [
            'All content on this website, including text, graphics, logos, and images, is the property of IcyTales and protected by copyright laws. You may not reproduce, distribute, or transmit any content without prior written consent.',
        ],
    },
    {
        heading: '4. Payment and Billing:',
        paragraphs: [
            'Payment for our services is required in advance. All fees are non-refundable.',
        ],
    },
    {
        heading: '5. Termination:',
        paragraphs: [
            'We reserve the right to suspend or terminate your account at any time for violation of these Terms and Conditions. You have the right to access, update, or delete your personal information at any time. You can opt out of receiving promotional emails by following the instructions provided in the email. If you have any questions or concerns, please contact us.',
        ],
    },
];
</script>

<template>
    <Head title="Terms & Conditions" />
    <PageBanner title="Terms & Conditions" />
    <LegalContent
        heading="Terms and Conditions:"
        :intro="[
            'Welcome to IcyTales! Before accessing or using our website, please read these Terms and Conditions carefully. By accessing or using any part of the site, you agree to be bound by these Terms and Conditions.',
        ]"
        :sections="sections"
        :outro="[
            'Please review our full Terms and Conditions for more detailed information.',
        ]"
    />
</template>
