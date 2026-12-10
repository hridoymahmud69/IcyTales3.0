<script setup>
import { useSiteLinks } from '@/Composables/useSiteLinks';
import { useWishlist } from '@/Composables/useWishlist';
import { Link } from '@inertiajs/vue3';
import { Heart, Star } from 'lucide-vue-next';
import { computed } from 'vue';

const props = defineProps({
    product: { type: Object, required: true },
    // "flat" sits on a gradient (Classic Favorites); "raised" adds the soft inset shadow (Best Sellers).
    variant: { type: String, default: 'flat' },
});

const emit = defineEmits(['add-to-cart']);

const wishlist = useWishlist();
const wished = computed(() => wishlist.has(props.product));

const price = (value) => `$${Number(value).toFixed(2)}`;

const { href } = useSiteLinks();
const productUrl = computed(() =>
    props.product.slug ? href('shop.show', props.product.slug) : null,
);
</script>

<template>
    <article
        class="relative flex h-full flex-col rounded-[20px] bg-white p-[11px]"
        :class="
            variant === 'raised'
                ? 'shadow-[inset_0_2px_73px_2px_rgba(0,0,0,0.05)]'
                : ''
        "
    >
        <div
            class="relative flex h-[244px] items-center justify-center overflow-hidden rounded-[10px]"
            :style="{ backgroundColor: product.card_color ?? '#FFEEEE' }"
        >
            <component
                :is="productUrl ? Link : 'div'"
                :href="productUrl ?? undefined"
                class="flex size-full items-center justify-center"
                :tabindex="productUrl ? -1 : undefined"
                :aria-hidden="productUrl ? 'true' : undefined"
            >
                <img
                    :src="product.image"
                    :alt="product.name"
                    class="max-h-[200px] w-auto max-w-[200px] object-contain"
                    loading="lazy"
                />
            </component>
            <button
                type="button"
                class="text-icy-ink hover:text-icy-pink absolute top-2.5 left-2.5 flex size-10 cursor-pointer items-center justify-center rounded-full bg-white transition-colors"
                :aria-label="
                    wished ? 'Remove from wishlist' : 'Add to wishlist'
                "
                :aria-pressed="wished"
                @click="wishlist.toggle(product)"
            >
                <Heart
                    class="size-[18px]"
                    :class="wished ? 'fill-icy-pink text-icy-pink' : ''"
                    :stroke-width="2"
                />
            </button>
            <!-- Corner ribbon on discounted products (Special Offers) -->
            <span
                v-if="product.discount_percent"
                class="bg-icy-pink absolute top-[12px] -right-[22px] flex h-6 w-[97px] rotate-42 items-center justify-center text-[12px] leading-3 font-bold text-white"
            >
                {{ product.discount_percent }}% OFF
            </span>
        </div>

        <div
            class="flex flex-1 flex-col pr-2 pb-[7px] pl-3"
            :class="variant === 'raised' ? 'pt-6' : 'pt-5'"
        >
            <div class="flex items-start justify-between">
                <h3
                    class="text-icy-ink w-[160px] shrink-0 text-[20px] leading-6 font-bold"
                >
                    <Link
                        v-if="productUrl"
                        :href="productUrl"
                        class="hover:text-icy-pink transition-colors"
                    >
                        {{ product.name }}
                    </Link>
                    <template v-else>{{ product.name }}</template>
                </h3>
                <div class="mt-[5px] flex shrink-0 items-center gap-[3px]">
                    <Star
                        class="fill-icy-star text-icy-star size-[13px]"
                        :stroke-width="0"
                    />
                    <span
                        class="text-icy-ink text-[14px] leading-4 font-semibold"
                    >
                        {{ Number(product.rating).toFixed(1) }}/5
                    </span>
                </div>
            </div>
            <p class="text-icy-body mt-2.5 text-[16px] leading-6">
                {{ product.short_description }}
            </p>
            <div class="mt-auto flex items-center justify-between pt-2">
                <p class="flex items-baseline gap-[5px]">
                    <del
                        v-if="product.compare_at_price"
                        class="text-[18px] leading-[18px] text-[#a5a5a5]"
                    >
                        <span class="sr-only">Was </span
                        >{{ price(product.compare_at_price) }}
                    </del>
                    <span
                        class="text-icy-pink text-[22px] leading-[22px] font-bold"
                    >
                        <span v-if="product.compare_at_price" class="sr-only"
                            >Now </span
                        >{{ price(product.price) }}
                    </span>
                </p>
                <button
                    type="button"
                    class="bg-icy-purple hover:bg-icy-purple-hover flex size-[46px] cursor-pointer items-center justify-center rounded-full transition-colors"
                    :aria-label="`Add ${product.name} to cart`"
                    @click="emit('add-to-cart', product)"
                >
                    <img
                        src="/assets/frontend/common/cart-white.png"
                        alt=""
                        width="24"
                        height="22"
                        class="mt-[1.6px]"
                    />
                </button>
            </div>
        </div>
    </article>
</template>
