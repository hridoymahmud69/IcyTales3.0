<script setup>
import { Link } from '@inertiajs/vue3';
import { ChevronLeft, ChevronRight } from 'lucide-vue-next';
import { computed } from 'vue';

/**
 * Round page buttons built from Laravel's paginator `links`.
 */
const props = defineProps({
    links: { type: Array, required: true },
});

// Laravel puts "Previous" first and "Next" last; the middle entries are pages ("..." included).
const prev = computed(() => props.links[0]);
const next = computed(() => props.links[props.links.length - 1]);
const pages = computed(() => props.links.slice(1, -1));

const circle =
    'flex size-11 items-center justify-center rounded-full border text-[16px] transition-colors';
</script>

<template>
    <nav
        v-if="pages.length > 1"
        aria-label="Pagination"
        class="flex flex-wrap items-center justify-center gap-[14px]"
    >
        <Link
            v-if="prev.url"
            :href="prev.url"
            preserve-scroll
            :class="[
                circle,
                'border-icy-line text-icy-ink hover:border-icy-pink hover:text-icy-pink',
            ]"
            aria-label="Previous page"
        >
            <ChevronLeft class="size-4" :stroke-width="3" />
        </Link>

        <template v-for="(link, index) in pages" :key="index">
            <span
                v-if="!link.url"
                class="text-icy-body px-1 text-[16px]"
                aria-hidden="true"
                >…</span
            >
            <Link
                v-else
                :href="link.url"
                preserve-scroll
                :class="[
                    circle,
                    link.active
                        ? 'border-icy-pink text-icy-pink'
                        : 'border-icy-line text-icy-body hover:border-icy-pink hover:text-icy-pink',
                ]"
                :aria-current="link.active ? 'page' : undefined"
                :aria-label="`Page ${link.label}`"
            >
                {{ link.label }}
            </Link>
        </template>

        <Link
            v-if="next.url"
            :href="next.url"
            preserve-scroll
            :class="[
                circle,
                'bg-icy-pink border-icy-pink hover:bg-icy-pink-hover text-white',
            ]"
            aria-label="Next page"
        >
            <ChevronRight class="size-4" :stroke-width="3" />
        </Link>
    </nav>
</template>
