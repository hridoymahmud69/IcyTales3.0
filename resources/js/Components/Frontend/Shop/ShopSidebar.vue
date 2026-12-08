<script setup>
import { money } from '@/Composables/money';
import { useSiteLinks } from '@/Composables/useSiteLinks';
import { Link } from '@inertiajs/vue3';
import { Check, Search } from 'lucide-vue-next';
import { computed, ref, watch } from 'vue';

const props = defineProps({
    filters: { type: Object, required: true },
    categories: { type: Array, required: true },
    featured: { type: Array, required: true },
    priceBounds: { type: Object, required: true },
});

const emit = defineEmits(['change']);

const { href } = useSiteLinks();

// Search: submitted on Enter / the icon button.
const term = ref(props.filters.q ?? '');
watch(
    () => props.filters.q,
    (q) => (term.value = q ?? ''),
);
const submitSearch = () => emit('change', { q: term.value.trim() || null });

// Categories: multi-select checkboxes, applied immediately.
const toggleCategory = (slug) => {
    const current = props.filters.categories ?? [];
    const next = current.includes(slug)
        ? current.filter((s) => s !== slug)
        : [...current, slug];
    emit('change', { categories: next });
};

// Price: two overlapping range thumbs, applied when a thumb is released.
const low = ref(props.filters.min_price ?? props.priceBounds.min);
const high = ref(props.filters.max_price ?? props.priceBounds.max);
watch(
    () => [props.filters.min_price, props.filters.max_price],
    ([min, max]) => {
        low.value = min ?? props.priceBounds.min;
        high.value = max ?? props.priceBounds.max;
    },
);
const span = computed(() =>
    Math.max(1, props.priceBounds.max - props.priceBounds.min),
);
const pct = (value) => ((value - props.priceBounds.min) / span.value) * 100;

const onLow = (event) => {
    low.value = Math.min(Number(event.target.value), high.value);
    event.target.value = low.value;
};
const onHigh = (event) => {
    high.value = Math.max(Number(event.target.value), low.value);
    event.target.value = high.value;
};
const commitPrice = () =>
    emit('change', {
        min_price: low.value > props.priceBounds.min ? low.value : null,
        max_price: high.value < props.priceBounds.max ? high.value : null,
    });

const thumb =
    'pointer-events-none absolute inset-0 h-full w-full appearance-none bg-transparent [&::-moz-range-thumb]:pointer-events-auto [&::-moz-range-thumb]:size-4 [&::-moz-range-thumb]:cursor-pointer [&::-moz-range-thumb]:rounded-full [&::-moz-range-thumb]:border-2 [&::-moz-range-thumb]:border-white [&::-moz-range-thumb]:bg-icy-pink [&::-webkit-slider-thumb]:pointer-events-auto [&::-webkit-slider-thumb]:size-4 [&::-webkit-slider-thumb]:cursor-pointer [&::-webkit-slider-thumb]:appearance-none [&::-webkit-slider-thumb]:rounded-full [&::-webkit-slider-thumb]:border-2 [&::-webkit-slider-thumb]:border-white [&::-webkit-slider-thumb]:bg-icy-pink [&::-webkit-slider-thumb]:shadow';
</script>

<template>
    <aside class="flex flex-col">
        <form role="search" class="relative" @submit.prevent="submitSearch">
            <label for="shop-search" class="sr-only">Search products</label>
            <input
                id="shop-search"
                v-model="term"
                type="search"
                placeholder="Search"
                class="border-icy-line text-icy-ink placeholder:text-icy-ink focus:border-icy-pink h-11 w-full rounded-full border bg-white pr-11 pl-[13px] text-[15px] transition-colors outline-none"
            />
            <button
                type="submit"
                class="text-icy-body hover:text-icy-pink absolute top-1/2 right-3 flex size-7 -translate-y-1/2 cursor-pointer items-center justify-center transition-colors"
                aria-label="Search"
            >
                <Search class="size-4" :stroke-width="2.5" />
            </button>
        </form>

        <section class="mt-[52px]" aria-labelledby="shop-categories">
            <h2
                id="shop-categories"
                class="font-berkshire text-icy-ink text-[24px] leading-7"
            >
                Categories
            </h2>
            <ul class="mt-[18px] flex flex-col gap-[14px]">
                <li v-for="category in categories" :key="category.id">
                    <label
                        class="text-icy-body hover:text-icy-ink flex cursor-pointer items-center gap-3 text-[15px] leading-5 transition-colors"
                    >
                        <input
                            type="checkbox"
                            class="peer sr-only"
                            :checked="
                                filters.categories.includes(category.slug)
                            "
                            @change="toggleCategory(category.slug)"
                        />
                        <span
                            class="border-icy-line peer-checked:border-icy-pink peer-checked:bg-icy-pink peer-focus-visible:ring-icy-pink/40 flex size-5 shrink-0 items-center justify-center rounded-full border bg-white text-white transition-colors peer-focus-visible:ring-2"
                            aria-hidden="true"
                        >
                            <Check class="size-3" :stroke-width="3.5" />
                        </span>
                        <span
                            >{{ category.name }}({{
                                category.products_count
                            }})</span
                        >
                    </label>
                </li>
            </ul>
        </section>

        <hr class="border-icy-line mt-[38px]" />

        <section class="mt-[38px]" aria-labelledby="shop-price">
            <h2
                id="shop-price"
                class="font-berkshire text-icy-ink text-[24px] leading-7"
            >
                Filter By Price
            </h2>
            <div class="relative mt-7 h-4">
                <div
                    class="bg-icy-line absolute top-1/2 h-1 w-full -translate-y-1/2 rounded-full"
                ></div>
                <div
                    class="bg-icy-pink absolute top-1/2 h-1 -translate-y-1/2 rounded-full"
                    :style="{
                        left: `${pct(low)}%`,
                        right: `${100 - pct(high)}%`,
                    }"
                ></div>
                <input
                    type="range"
                    :min="priceBounds.min"
                    :max="priceBounds.max"
                    step="0.5"
                    :value="low"
                    aria-label="Minimum price"
                    :class="thumb"
                    @input="onLow"
                    @change="commitPrice"
                />
                <input
                    type="range"
                    :min="priceBounds.min"
                    :max="priceBounds.max"
                    step="0.5"
                    :value="high"
                    aria-label="Maximum price"
                    :class="thumb"
                    @input="onHigh"
                    @change="commitPrice"
                />
            </div>
            <p class="text-icy-body mt-4 text-[15px] leading-5">
                Range:
                <span class="text-icy-pink ml-2 text-[14px]"
                    >{{ money(low) }} - {{ money(high) }}</span
                >
            </p>
        </section>

        <hr class="border-icy-line mt-[38px]" />

        <section
            v-if="featured.length"
            class="mt-[38px]"
            aria-labelledby="shop-featured"
        >
            <h2
                id="shop-featured"
                class="font-berkshire text-icy-ink text-[24px] leading-7"
            >
                Featured Products
            </h2>
            <ul class="mt-6 flex flex-col gap-5">
                <li v-for="product in featured" :key="product.id">
                    <Link
                        :href="href('shop.show', product.slug)"
                        class="group flex items-center gap-3"
                    >
                        <span
                            class="flex size-[66px] shrink-0 items-center justify-center rounded-[10px]"
                            :style="{
                                backgroundColor:
                                    product.card_color ?? '#FFEEEE',
                            }"
                        >
                            <img
                                :src="product.image"
                                alt=""
                                class="max-h-[54px] w-auto object-contain"
                                loading="lazy"
                            />
                        </span>
                        <span class="flex flex-col gap-2">
                            <span
                                class="text-icy-ink group-hover:text-icy-pink text-[16px] leading-5 font-bold transition-colors"
                                >{{ product.name }}</span
                            >
                            <span class="flex items-baseline gap-2 text-[15px]">
                                <del
                                    v-if="product.compare_at_price"
                                    class="text-icy-body"
                                    ><span class="sr-only">Was </span
                                    >{{ money(product.compare_at_price) }}</del
                                >
                                <span class="text-icy-pink font-bold">{{
                                    money(product.price)
                                }}</span>
                            </span>
                        </span>
                    </Link>
                </li>
            </ul>
        </section>
    </aside>
</template>
