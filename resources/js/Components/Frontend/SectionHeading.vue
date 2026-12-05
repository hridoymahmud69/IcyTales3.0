<script setup>
/**
 * Two-tone script heading used by every storefront section.
 * Wrap the highlighted word(s) in <em> inside the default slot.
 */
defineProps({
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
            <slot />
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
