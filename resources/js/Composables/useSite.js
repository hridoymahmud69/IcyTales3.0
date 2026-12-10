import { usePage } from '@inertiajs/vue3';
import {
    Facebook,
    Instagram,
    Linkedin,
    Pin,
    Twitter,
    Youtube,
} from 'lucide-vue-next';
import { computed } from 'vue';

// Order and icons of the social links (lucide has no Pinterest glyph: Pin is closest).
const SOCIALS = [
    { key: 'facebook', label: 'Facebook', icon: Facebook },
    { key: 'x', label: 'X (Twitter)', icon: Twitter },
    { key: 'instagram', label: 'Instagram', icon: Instagram },
    { key: 'linkedin', label: 'LinkedIn', icon: Linkedin },
    { key: 'pinterest', label: 'Pinterest', icon: Pin },
    { key: 'youtube', label: 'YouTube', icon: Youtube },
];

/**
 * "IcyTales" → ["Icy", "Tales"] for the two-tone wordmark: split before the
 * second capital letter, else after the first word; one word stays whole.
 */
export function splitShopName(name) {
    const camel = /^(.[^A-Z]*)([A-Z].*)$/.exec(name);
    if (camel && !name.includes(' ')) return [camel[1], camel[2]];
    const space = name.indexOf(' ');
    return space > 0 ? [name.slice(0, space), name.slice(space)] : [name, ''];
}

/** tel: link for a display number ("+61 3 8376 6284" → "tel:+61383766284"). */
export const telHref = (number) => `tel:${number.replace(/[^\d+]/g, '')}`;

/**
 * Admin-editable site settings shared with every page (Site settings in the admin).
 */
export function useSite() {
    const page = usePage();
    const site = computed(() => page.props.site ?? {});

    const general = computed(() => site.value.general ?? {});
    const contact = computed(() => site.value.contact ?? {});

    const shopName = computed(() => general.value.shop_name || 'IcyTales');

    // Links left empty in the admin are hidden.
    const socials = computed(() =>
        SOCIALS.filter((social) => site.value.social?.[social.key]).map(
            (social) => ({ ...social, url: site.value.social[social.key] }),
        ),
    );

    const copyright = computed(() =>
        (general.value.copyright ?? '').replaceAll(
            ':year',
            String(new Date().getFullYear()),
        ),
    );

    const phones = computed(() =>
        (contact.value.phones ?? []).map((row) => row.number).filter(Boolean),
    );
    const emails = computed(() =>
        (contact.value.emails ?? []).map((row) => row.address).filter(Boolean),
    );

    return {
        site,
        general,
        contact,
        shopName,
        socials,
        copyright,
        phones,
        emails,
        newsletterOffer: computed(() => site.value.newsletter_offer ?? null),
    };
}
