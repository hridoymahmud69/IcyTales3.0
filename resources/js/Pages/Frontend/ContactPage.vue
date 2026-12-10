<script setup>
import ContactForm from '@/Components/Frontend/Contact/ContactForm.vue';
import ContactInfo from '@/Components/Frontend/Contact/ContactInfo.vue';
import PageBanner from '@/Components/Frontend/PageBanner.vue';
import SectionHeading from '@/Components/Frontend/SectionHeading.vue';
import { useSite } from '@/Composables/useSite';
import FrontendLayout from '@/Layouts/FrontendLayout.vue';
import { Head } from '@inertiajs/vue3';
import { computed } from 'vue';

defineOptions({ layout: FrontendLayout });

defineProps({
    // Page copy (admin > Content > Pages).
    content: { type: Object, required: true },
});

const { contact, shopName } = useSite();

// Site settings > Contact > Map location; empty hides the map.
const mapSrc = computed(() =>
    contact.value.map_query
        ? `https://maps.google.com/maps?q=${encodeURIComponent(contact.value.map_query)}&z=15&output=embed`
        : null,
);
</script>

<template>
    <Head title="Contact Us" />
    <PageBanner title="Contact Us" />

    <section class="pt-20 pb-20 xl:pt-[140px] xl:pb-[150px]">
        <div class="mx-auto max-w-[1140px] px-5 sm:px-[15px]">
            <SectionHeading
                :text="content.heading"
                :subtitle="content.subtitle"
            />

            <div
                class="mt-12 grid gap-12 lg:grid-cols-[350px_1fr] lg:gap-x-[50px] xl:mt-20 xl:gap-x-[74px]"
            >
                <ContactInfo />
                <ContactForm />
            </div>
        </div>
    </section>

    <iframe
        v-if="mapSrc"
        :src="mapSrc"
        :title="`${shopName} location on Google Maps`"
        class="bg-icy-mist block h-[420px] w-full border-0 xl:h-[684px]"
        loading="lazy"
        referrerpolicy="no-referrer-when-downgrade"
    />
</template>
