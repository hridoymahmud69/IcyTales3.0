import { useSiteLinks } from '@/Composables/useSiteLinks';
import { router, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';

/**
 * Session wishlist shared by every heart button. `wishlist_ids` is a shared
 * prop, so hearts and the header count update after each toggle.
 */
export function useWishlist() {
    const page = usePage();
    const { href } = useSiteLinks();

    const ids = computed(() => page.props.wishlist_ids ?? []);
    const count = computed(() => ids.value.length);

    const has = (product) => ids.value.includes(product.id);

    const toggle = (product) =>
        router.post(
            href('wishlist.toggle'),
            { product_id: product.id },
            { preserveScroll: true, preserveState: true },
        );

    // Wishlist page: put the product in the cart and take it off the list.
    const moveToCart = (product) =>
        router.post(
            href('wishlist.move'),
            { product_id: product.id },
            { preserveScroll: true },
        );

    return { ids, count, has, toggle, moveToCart };
}
