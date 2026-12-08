<script setup>
import PageBanner from '@/Components/Frontend/PageBanner.vue';
import ProductCard from '@/Components/Frontend/ProductCard.vue';
import ProductListItem from '@/Components/Frontend/Shop/ProductListItem.vue';
import ShopPagination from '@/Components/Frontend/Shop/ShopPagination.vue';
import ShopSidebar from '@/Components/Frontend/Shop/ShopSidebar.vue';
import ShopToolbar from '@/Components/Frontend/Shop/ShopToolbar.vue';
import { useCart } from '@/Composables/useCart';
import { useSiteLinks } from '@/Composables/useSiteLinks';
import FrontendLayout from '@/Layouts/FrontendLayout.vue';
import { Head, router } from '@inertiajs/vue3';

defineOptions({ layout: FrontendLayout });

const props = defineProps({
    products: { type: Object, required: true },
    filters: { type: Object, required: true },
    categories: { type: Array, required: true },
    featured: { type: Array, required: true },
    priceBounds: { type: Object, required: true },
    sorts: { type: Object, required: true },
});

const { href } = useSiteLinks();
const { addToCart } = useCart();

/**
 * Merge a filter change into the query string and reload the listing.
 * Empty values are dropped and any filter change returns to page 1.
 */
const applyFilters = (changes) => {
    const query = { ...props.filters, ...changes };
    const params = Object.fromEntries(
        Object.entries(query).filter(([key, value]) => {
            if (value === null || value === '' || value === undefined)
                return false;
            if (Array.isArray(value) && !value.length) return false;
            if (key === 'sort' && value === 'default') return false;
            if (key === 'view' && value === 'grid') return false;
            return true;
        }),
    );

    router.get(href('shop.index'), params, {
        preserveState: true,
        preserveScroll: true,
        replace: true,
    });
};

const hasActiveFilters = () =>
    Boolean(
        props.filters.q ||
            props.filters.categories.length ||
            props.filters.min_price !== null ||
            props.filters.max_price !== null,
    );

const clearFilters = () =>
    applyFilters({
        q: null,
        categories: [],
        min_price: null,
        max_price: null,
    });
</script>

<template>
    <Head title="Shop" />
    <PageBanner title="Shop" />

    <section class="pt-20 pb-20 xl:pt-[150px] xl:pb-[150px]">
        <div
            class="mx-auto grid max-w-[1140px] gap-x-[35px] gap-y-12 px-5 sm:px-[15px] lg:grid-cols-[245px_minmax(0,1fr)]"
        >
            <ShopSidebar
                class="order-2 lg:order-1"
                :filters="filters"
                :categories="categories"
                :featured="featured"
                :price-bounds="priceBounds"
                @change="applyFilters"
            />

            <div class="order-1 lg:order-2">
                <ShopToolbar
                    :view="filters.view"
                    :sort="filters.sort"
                    :sorts="sorts"
                    :from="products.from"
                    :to="products.to"
                    :total="products.total"
                    @change="applyFilters"
                />

                <div
                    v-if="!products.data.length"
                    class="text-icy-body mt-[54px] rounded-[20px] px-6 py-16 text-center text-[18px] shadow-[inset_0_2px_73px_2px_rgba(0,0,0,0.05)]"
                >
                    <p>No ice creams match your filters.</p>
                    <button
                        v-if="hasActiveFilters()"
                        type="button"
                        class="text-icy-pink mt-3 cursor-pointer font-semibold underline-offset-4 hover:underline"
                        @click="clearFilters"
                    >
                        Clear all filters
                    </button>
                </div>

                <ul
                    v-else-if="filters.view === 'list'"
                    class="mt-[54px] flex flex-col gap-[30px]"
                >
                    <li v-for="product in products.data" :key="product.id">
                        <ProductListItem
                            :product="product"
                            @add-to-cart="addToCart"
                        />
                    </li>
                </ul>

                <ul
                    v-else
                    class="mt-[54px] grid gap-[30px] sm:grid-cols-2 xl:grid-cols-3"
                >
                    <li v-for="product in products.data" :key="product.id">
                        <ProductCard
                            :product="product"
                            variant="raised"
                            @add-to-cart="addToCart"
                        />
                    </li>
                </ul>

                <ShopPagination class="mt-[42px]" :links="products.links" />
            </div>
        </div>
    </section>
</template>
