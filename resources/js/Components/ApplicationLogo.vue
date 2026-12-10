<script setup>
/**
 * Shop logo for the admin sidebar and the login screens: the cone mark
 * (cropped from the storefront logo sprite, as in Frontend/IcyLogo) plus the
 * two-tone shop name from Site settings. Size it with a text size on the
 * component (default 24px).
 */
import { splitShopName, useSite } from '@/Composables/useSite';
import { computed } from 'vue';

const { shopName } = useSite();
const nameParts = computed(() => splitShopName(shopName.value));
</script>

<template>
    <span
        class="inline-flex items-center gap-1.5 text-2xl leading-none"
        role="img"
        :aria-label="shopName"
    >
        <span
            class="relative block h-[1.6em] w-[1.23em] shrink-0 overflow-hidden"
            aria-hidden="true"
        >
            <img
                src="/assets/frontend/common/logo.png"
                alt=""
                class="absolute top-0 left-0 h-full w-[342.59%] max-w-none"
            />
        </span>
        <span class="whitespace-nowrap" aria-hidden="true">
            <span class="font-berkshire text-icy-pink">{{ nameParts[0] }}</span
            ><span class="font-berkshire text-icy-purple-light">{{
                nameParts[1]
            }}</span>
        </span>
    </span>
</template>
