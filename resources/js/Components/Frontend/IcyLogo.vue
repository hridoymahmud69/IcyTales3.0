<script setup>
import { useSiteLinks } from '@/Composables/useSiteLinks';
import { Link } from '@inertiajs/vue3';

defineProps({
    variant: { type: String, default: 'header' }, // header | footer
});

const { href } = useSiteLinks();
</script>

<template>
    <Link
        :href="href('home')"
        class="flex shrink-0 items-center"
        aria-label="IcyTales home"
    >
        <!-- The Figma logo asset is a sprite; only the cone mark is shown, the wordmark is live text. -->
        <span
            v-if="variant === 'header'"
            class="relative block h-[70px] w-[54px] overflow-hidden"
        >
            <img
                src="/assets/frontend/common/logo.png"
                alt=""
                class="absolute top-0 left-0 h-full w-[342.59%] max-w-none"
            />
        </span>
        <span
            v-else
            class="relative -ml-[17px] block h-[75px] w-[87px] overflow-hidden"
        >
            <img
                src="/assets/frontend/common/logo-footer.png"
                alt=""
                class="absolute top-0 left-[-24.14%] h-[144%] w-[149.43%] max-w-none"
            />
        </span>
        <span
            class="font-berkshire text-[32px] leading-none whitespace-nowrap"
            :class="variant === 'footer' ? 'ml-0' : ''"
        >
            <span class="font-berkshire text-icy-pink">Icy</span>
            <span
                class="font-berkshire"
                :class="
                    variant === 'footer'
                        ? 'text-white'
                        : 'text-icy-purple-light'
                "
                >Tales</span
            >
        </span>
    </Link>
</template>
