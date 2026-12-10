import { inject } from 'vue';

/**
 * Storefront navigation. Pages are added in phases, so a link whose
 * route is not registered yet falls back to "#" instead of throwing.
 */
export const primaryNav = [
    {
        label: 'Home',
        route: 'home',
        children: [
            { label: 'Home', route: 'home' },
            { label: 'Special Offers', route: 'special-offers' },
        ],
    },
    { label: 'About Us', route: 'about' },
    {
        label: 'Pages',
        children: [
            { label: 'Our Team', route: 'team' },
            { label: 'Reviews', route: 'reviews' },
            { label: 'Shop', route: 'shop.index' },
            { label: 'Cart', route: 'cart.index' },
            { label: 'Wishlist', route: 'wishlist.index' },
            { label: 'Checkout', route: 'checkout.index' },
            { label: 'Contact Us', route: 'contact' },
            { label: 'Privacy Policy', route: 'privacy' },
            { label: 'Terms & Conditions', route: 'terms' },
            { label: 'Coming Soon', route: 'coming-soon' },
        ],
    },
    { label: 'Blog', route: 'blog', caret: true },
    { label: "Faq's", route: 'faq' },
];

export const footerNav = [
    [
        { label: 'Home', route: 'home' },
        { label: 'About', route: 'about' },
        { label: 'Shop', route: 'shop.index' },
    ],
    [
        { label: 'Products', route: 'shop.index' },
        { label: 'Blog', route: 'blog' },
        { label: 'Contact', route: 'contact' },
    ],
];

export function useSiteLinks() {
    const route = inject('route');

    const has = (name) => Boolean(name) && route().has(name);

    const href = (name, params) => (has(name) ? route(name, params) : '#');

    const isCurrent = (item) => {
        const names = [
            item.route,
            ...(item.children ?? []).map((c) => c.route),
        ].filter(Boolean);
        return names.some((name) => has(name) && route().current(name));
    };

    return { href, has, isCurrent };
}
