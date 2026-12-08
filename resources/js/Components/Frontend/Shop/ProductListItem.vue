<script setup>
import PillButton from '@/Components/Frontend/PillButton.vue';
import { money } from '@/Composables/money';
import { useSiteLinks } from '@/Composables/useSiteLinks';
import { Link } from '@inertiajs/vue3';
import { Star } from 'lucide-vue-next';

/**
 * Horizontal product row for the shop's list view (no Figma frame: it reuses
 * the grid card's styles side by side).
 */
defineProps({
    product: { type: Object, required: true },
});

const emit = defineEmits(['add-to-cart']);

const { href } = useSiteLinks();
</script>

<template>
    <article
        class="flex flex-col gap-6 rounded-[20px] bg-white p-[11px] shadow-[inset_0_2px_73px_2px_rgba(0,0,0,0.05)] sm:flex-row sm:items-center"
    >
        <Link
            :href="href('shop.show', product.slug)"
            class="flex h-[220px] shrink-0 items-center justify-center rounded-[10px] sm:w-[230px]"
            :style="{ backgroundColor: product.card_color ?? '#FFEEEE' }"
            tabindex="-1"
            aria-hidden="true"
        >
            <img
                :src="product.image"
                :alt="product.name"
                class="max-h-[180px] w-auto object-contain"
                loading="lazy"
            />
        </Link>
        <div
            class="flex flex-1 flex-col gap-3 px-3 pb-3 sm:py-3 sm:pr-6 sm:pl-0"
        >
            <div class="flex items-center gap-[3px]">
                <Star
                    class="fill-icy-star text-icy-star size-[13px]"
                    :stroke-width="0"
                />
                <span class="text-icy-ink text-[14px] leading-4 font-semibold">
                    {{ Number(product.rating).toFixed(1) }}/5
                </span>
            </div>
            <h3 class="text-icy-ink text-[22px] leading-7 font-bold">
                <Link
                    :href="href('shop.show', product.slug)"
                    class="hover:text-icy-pink transition-colors"
                    >{{ product.name }}</Link
                >
            </h3>
            <p class="text-icy-body text-[16px] leading-6">
                {{ product.short_description }}
            </p>
            <div class="mt-1 flex flex-wrap items-center justify-between gap-4">
                <span
                    class="text-icy-pink text-[22px] leading-[22px] font-bold"
                >
                    {{ money(product.price) }}
                </span>
                <PillButton
                    size="sm"
                    color="purple"
                    @click="emit('add-to-cart', product)"
                >
                    Add to Cart
                </PillButton>
            </div>
        </div>
    </article>
</template>
