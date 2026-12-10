<script setup>
import { splitShopName, useSite } from '@/Composables/useSite';
import { useSiteLinks } from '@/Composables/useSiteLinks';
import { Link } from '@inertiajs/vue3';
import { computed } from 'vue';

const props = defineProps({
    variant: { type: String, default: 'header' }, // header | footer
});

const { href } = useSiteLinks();
const { general, shopName } = useSite();

// A logo uploaded in Site settings replaces the cone mark and wordmark.
const customLogo = computed(() =>
    props.variant === 'footer'
        ? general.value.footer_logo || general.value.logo
        : general.value.logo,
);

const nameParts = computed(() => splitShopName(shopName.value));
</script>

<template>
    <Link
        :href="href('home')"
        class="flex shrink-0 items-center"
        :aria-label="`${shopName} home`"
    >
        <img
            v-if="customLogo"
            :src="customLogo"
            :alt="shopName"
            class="block h-auto max-w-[240px]"
            :class="variant === 'footer' ? 'max-h-[75px]' : 'max-h-[70px]'"
        />
        <template v-else>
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
            >
                <span class="font-berkshire text-icy-pink">{{
                    nameParts[0]
                }}</span>
                <span
                    v-if="nameParts[1]"
                    class="font-berkshire"
                    :class="
                        variant === 'footer'
                            ? 'text-white'
                            : 'text-icy-purple-light'
                    "
                    >{{ nameParts[1] }}</span
                >
            </span>
        </template>
    </Link>
</template>
