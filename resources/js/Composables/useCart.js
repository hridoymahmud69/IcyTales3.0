import { useSiteLinks } from '@/Composables/useSiteLinks';
import { router } from '@inertiajs/vue3';
import { toast } from 'vue-sonner';

/**
 * Add-to-cart action shared by every product grid. The cart routes arrive with
 * the shop phase; until then the click is just acknowledged with a toast.
 */
export function useCart() {
    const { href, has } = useSiteLinks();

    const addToCart = (product) => {
        if (!has('cart.add')) {
            toast(`${product.name} — online ordering is coming soon.`);
            return;
        }
        router.post(
            href('cart.add'),
            { product_id: product.id, quantity: 1 },
            { preserveScroll: true },
        );
    };

    return { addToCart };
}
