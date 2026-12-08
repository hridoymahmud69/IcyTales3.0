import { useSiteLinks } from '@/Composables/useSiteLinks';
import { router } from '@inertiajs/vue3';

/**
 * Cart actions shared by every product grid and the product page. The server
 * answers with a flash message that FrontendLayout shows as a toast, and the
 * shared `cart_count` prop refreshes the header badge.
 */
export function useCart() {
    const { href } = useSiteLinks();

    /**
     * @param {{id: number}} product
     * @param {{quantity?: number, color?: string|null, size?: string|null}} options
     *        Grid buttons send none: the server picks the product's first colour/size.
     */
    const addToCart = (product, options = {}, visit = {}) => {
        router.post(
            href('cart.add'),
            {
                product_id: product.id,
                quantity: options.quantity ?? 1,
                color: options.color ?? null,
                size: options.size ?? null,
            },
            { preserveScroll: true, ...visit },
        );
    };

    return { addToCart };
}
