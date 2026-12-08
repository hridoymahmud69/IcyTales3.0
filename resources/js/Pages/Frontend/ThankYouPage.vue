<script setup>
import PillButton from '@/Components/Frontend/PillButton.vue';
import { useSiteLinks } from '@/Composables/useSiteLinks';
import FrontendLayout from '@/Layouts/FrontendLayout.vue';
import { Head } from '@inertiajs/vue3';
import { ArrowLeft, Smile } from 'lucide-vue-next';

defineOptions({ layout: FrontendLayout });

defineProps({
    orderNumber: { type: String, required: true },
});

const { href } = useSiteLinks();
</script>

<template>
    <Head title="Thank You" />

    <section
        class="bg-icy-wash flex min-h-[600px] items-center px-5 py-24 sm:px-[15px] xl:min-h-[934px] xl:py-[200px]"
    >
        <div
            class="mx-auto flex max-w-[760px] flex-col items-center text-center"
        >
            <Smile
                class="text-icy-purple size-[120px] sm:size-[170px]"
                :stroke-width="1"
                aria-hidden="true"
            />
            <h1
                class="font-berkshire text-icy-heading mt-10 text-[64px] leading-none sm:text-[90px] xl:text-[120px]"
            >
                Thank You!
            </h1>
            <p
                class="text-icy-body mt-10 text-[18px] leading-[34px] sm:text-[22px]"
            >
                We're delighted you've decided to treat yourself to our
                delectable ice creams. Your order has been received and is now
                being prepared with care.
            </p>
            <p class="text-icy-ink mt-4 text-[16px]">
                Order number:
                <strong class="text-icy-purple font-bold">{{
                    orderNumber
                }}</strong>
            </p>
            <PillButton
                :href="href('home')"
                :arrow="false"
                weight="semibold"
                class="mt-12"
            >
                <ArrowLeft class="size-3.5 shrink-0" :stroke-width="3" />
                Back to Home
            </PillButton>
        </div>
    </section>
</template>
