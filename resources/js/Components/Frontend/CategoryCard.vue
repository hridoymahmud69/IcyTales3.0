<script setup>
import { Link } from '@inertiajs/vue3';
import { ArrowRight } from 'lucide-vue-next';

defineProps({
    category: { type: Object, required: true },
    href: { type: String, default: '#' },
});
</script>

<template>
    <Link
        :href="href"
        class="group relative block h-[458px] overflow-hidden rounded-[20px] bg-black"
    >
        <img
            :src="category.image"
            :alt="category.name"
            class="size-full object-cover transition-transform duration-500 group-hover:scale-105"
            loading="lazy"
        />
        <div
            class="absolute right-[3.14%] bottom-3.5 left-[2.86%] flex h-[67px] items-center justify-between rounded-2xl bg-white pr-3 pl-[22px]"
        >
            <span class="text-icy-heading text-[22px] leading-[22px] font-bold">
                {{ category.name }}
            </span>
            <span
                class="bg-icy-pink group-hover:bg-icy-purple flex size-[46px] items-center justify-center rounded-full text-white transition-colors"
            >
                <ArrowRight class="size-4" :stroke-width="3" />
            </span>
        </div>
    </Link>
</template>
