<script setup>
import { emphasize } from '@/Composables/pageContent';

/**
 * Two-tone script heading used by every storefront section.
 * Either wrap the highlighted word(s) in <em> inside the default slot, or pass
 * admin-edited `text` ("Our *Team* Members", new line = line break).
 */
defineProps({
    text: { type: String, default: null },
    // Class of the line breaks in `text` (e.g. "hidden md:block").
    breakClass: { type: String, default: null },
    subtitle: { type: String, default: null },
    align: { type: String, default: 'center' },
    tag: { type: String, default: 'h2' },
    subtitleClass: { type: String, default: 'xl:mt-[18px]' },
});
</script>

<template>
    <div :class="align === 'center' ? 'text-center' : 'text-left'">
        <component
            :is="tag"
            class="icy-heading font-berkshire text-icy-ink text-[40px] leading-[1.07] md:text-[52px] xl:text-[60px] xl:leading-16"
        >
            <!-- emphasize() escapes the admin's text; only <em> and <br> are produced.
                 font-berkshire: the storefront resets the font on every element. -->
            <span
                v-if="text !== null"
                class="font-berkshire"
                v-html="emphasize(text, { breakClass })"
            />
            <slot v-else />
        </component>
        <p
            v-if="subtitle"
            :class="[
                'text-icy-body mt-4 text-[17px] leading-[26px] md:text-[20px]',
                subtitleClass,
            ]"
        >
            {{ subtitle }}
        </p>
    </div>
</template>

<style scoped>
.icy-heading :deep(em) {
    font-family: var(--font-berkshire);
    font-style: normal;
    color: var(--color-icy-pink);
}
</style>
