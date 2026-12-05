<script setup>
import LegalContent from '@/Components/Frontend/LegalContent.vue';
import PageBanner from '@/Components/Frontend/PageBanner.vue';
import FrontendLayout from '@/Layouts/FrontendLayout.vue';
import { Head } from '@inertiajs/vue3';

defineOptions({ layout: FrontendLayout });

const sections = [
    {
        heading: '1. Information We Collect:',
        paragraphs: [
            'We collect personal information such as your name, email address, and payment details when you create an account or make a purchase. We also collect usage data such as IP address, browser type, and pages visited.',
        ],
    },
    {
        heading: '2. How We Use Your Information:',
        paragraphs: [
            'We use your personal information to provide and improve our services. Your information may also be used for communication purposes, such as sending newsletters or updates.',
        ],
    },
    {
        heading: '3. Information Sharing:',
        paragraphs: [
            'We do not sell, trade, or otherwise transfer your personal information to third parties without your consent. We may share your information with trusted third-party service providers who assist us in operating our website.',
        ],
    },
    {
        heading: '4. Security:',
        paragraphs: [
            'We implement security measures to protect your personal information against unauthorized access or alteration. However, no method of transmission over the Internet or electronic storage is 100% secure.',
        ],
    },
    {
        heading: '5. Your Choices:',
        paragraphs: [
            'You have the right to access, update, or delete your personal information at any time. You can opt out of receiving promotional emails by following the instructions provided in the email.',
            'By using our website, you consent to the terms of this Privacy Policy. If you have any questions or concerns, please contact us.',
        ],
    },
];
</script>

<template>
    <Head title="Privacy Policy" />
    <PageBanner title="Privacy Policy" />
    <LegalContent
        heading="Privacy Policy:"
        :intro="[
            'Protecting your privacy is important to us. This Privacy Policy outlines how we collect, use, and disclose personal information when you use our website.',
        ]"
        :sections="sections"
    />
</template>
