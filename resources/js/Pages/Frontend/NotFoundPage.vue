<script setup>
import PillButton from '@/Components/Frontend/PillButton.vue';
import { useSiteLinks } from '@/Composables/useSiteLinks';
import { Head } from '@inertiajs/vue3';
import { ArrowLeft } from 'lucide-vue-next';

/**
 * Storefront 404 (Figma "404", 1:3988): a full-screen page with no header or
 * footer, like the design. Rendered by the exception handler in bootstrap/app.php.
 */
defineProps({
    // Page copy (admin > Content > Pages).
    content: { type: Object, required: true },
});

const { href } = useSiteLinks();
</script>

<template>
    <Head title="Page Not Found" />

    <main
        class="icy-site text-icy-ink bg-icy-wash-reverse flex min-h-screen items-center justify-center bg-white px-5 py-20 text-center antialiased sm:px-[15px]"
    >
        <div class="flex max-w-[740px] flex-col items-center">
            <p
                class="font-berkshire text-[100px] leading-none sm:text-[140px] sm:leading-[140px]"
                aria-hidden="true"
            >
                404
            </p>
            <h1
                class="mt-8 text-[28px] leading-9 font-medium sm:mt-10 sm:text-[36px] sm:leading-10"
            >
                {{ content.heading }}
            </h1>
            <p
                class="text-icy-body mt-5 max-w-[646px] text-[18px] leading-7 sm:text-[20px]"
            >
                {{ content.text }}
            </p>
            <PillButton
                :href="href('home')"
                :arrow="false"
                weight="bold"
                class="mt-[30px] h-[58px] gap-[26px] px-[36px]"
            >
                <ArrowLeft class="size-3.5 shrink-0" :stroke-width="3" />
                Back to Home
            </PillButton>
        </div>
    </main>
</template>
