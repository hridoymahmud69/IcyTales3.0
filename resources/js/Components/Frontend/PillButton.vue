<script setup>
import { cn } from '@/lib/utils';
import { Link } from '@inertiajs/vue3';
import { ArrowRight } from 'lucide-vue-next';
import { computed } from 'vue';

const props = defineProps({
    href: { type: String, default: null },
    // Full https:// address of another site: a plain link in a new tab, not an Inertia visit.
    external: { type: Boolean, default: false },
    type: { type: String, default: 'button' },
    color: { type: String, default: 'pink' }, // pink | purple
    size: { type: String, default: 'md' }, // md (62px) | sm (52px)
    weight: { type: String, default: 'semibold' }, // regular | semibold | bold
    arrow: { type: Boolean, default: true },
    disabled: { type: Boolean, default: false },
    class: { type: null, required: false },
});

const classes = computed(() =>
    cn(
        'inline-flex shrink-0 items-center justify-center rounded-[30px] text-[16px] leading-4 whitespace-nowrap text-white transition-colors duration-200 cursor-pointer disabled:cursor-not-allowed disabled:opacity-70',
        props.color === 'purple'
            ? 'bg-icy-purple shadow-icy-purple hover:bg-icy-purple-hover'
            : 'bg-icy-pink shadow-icy-pink hover:bg-icy-pink-hover',
        props.size === 'sm'
            ? 'h-[52px] gap-5 px-[26px]'
            : 'h-[62px] gap-[18px] px-[38px]',
        {
            regular: 'font-normal',
            semibold: 'font-semibold',
            bold: 'font-bold',
        }[props.weight],
        props.class,
    ),
);
</script>

<template>
    <a
        v-if="href && external"
        :href="href"
        target="_blank"
        rel="noopener noreferrer"
        :class="classes"
    >
        <slot />
        <ArrowRight v-if="arrow" class="size-3.5 shrink-0" :stroke-width="3" />
    </a>
    <Link v-else-if="href" :href="href" :class="classes">
        <slot />
        <ArrowRight v-if="arrow" class="size-3.5 shrink-0" :stroke-width="3" />
    </Link>
    <button v-else :type="type" :disabled="disabled" :class="classes">
        <slot />
        <ArrowRight v-if="arrow" class="size-3.5 shrink-0" :stroke-width="3" />
    </button>
</template>
