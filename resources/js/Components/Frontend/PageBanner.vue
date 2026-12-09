<script setup>
import { useSiteLinks } from '@/Composables/useSiteLinks';
import { Link } from '@inertiajs/vue3';

/**
 * Gradient title banner shared by every inner page.
 * `crumbs` are the trail *before* the current page: [{ label, route? }].
 */
defineProps({
    title: { type: String, required: true },
    crumbs: { type: Array, default: () => [{ label: 'Home', route: 'home' }] },
    // Last breadcrumb label when it differs from the title (e.g. "Our Team" → "Team").
    current: { type: String, default: null },
});

const { href } = useSiteLinks();
</script>

<template>
    <section
        class="bg-icy-wash flex flex-col items-center px-5 pt-20 pb-24 text-center sm:px-[15px] xl:h-[467px] xl:pt-[150px] xl:pb-0"
    >
        <h1
            class="font-berkshire text-icy-ink text-[48px] leading-[1.1] md:text-[64px] xl:text-[80px] xl:leading-[80px]"
        >
            {{ title }}
        </h1>
        <nav
            aria-label="Breadcrumb"
            class="shadow-icy-soft mt-6 inline-flex h-[52px] max-w-full items-center rounded-[35px] bg-white px-6 sm:px-[35px] xl:mt-[35px]"
        >
            <ol
                class="flex items-center gap-2.5 text-[15px] leading-[18px] whitespace-nowrap sm:gap-4 sm:text-[18px]"
            >
                <template v-for="crumb in crumbs" :key="crumb.label">
                    <li>
                        <Link
                            v-if="crumb.route"
                            :href="href(crumb.route)"
                            class="text-icy-pink hover:text-icy-pink-hover transition-colors"
                        >
                            {{ crumb.label }}
                        </Link>
                        <span v-else class="text-icy-ink">{{
                            crumb.label
                        }}</span>
                    </li>
                    <li aria-hidden="true" class="text-icy-ink">/</li>
                </template>
                <li class="text-icy-ink" aria-current="page">
                    {{ current ?? title }}
                </li>
            </ol>
        </nav>
    </section>
</template>
