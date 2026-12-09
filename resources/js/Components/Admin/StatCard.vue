<script setup>
import { Link } from '@inertiajs/vue3';

/**
 * Dashboard figure: label, big value, optional hint and link.
 */
defineProps({
    label: { type: String, required: true },
    value: { type: [String, Number], required: true },
    hint: { type: String, default: null },
    href: { type: String, default: null },
    icon: { type: [Object, Function], default: null },
});
</script>

<template>
    <component
        :is="href ? Link : 'div'"
        :href="href ?? undefined"
        class="block rounded-lg border bg-white p-5 shadow-sm transition-colors dark:bg-gray-800"
        :class="href ? 'hover:border-gray-400' : ''"
    >
        <div class="flex items-start justify-between gap-3">
            <p class="text-sm font-medium text-gray-500">{{ label }}</p>
            <component :is="icon" v-if="icon" class="size-5 text-gray-400" />
        </div>
        <p class="mt-2 text-2xl font-bold tracking-tight tabular-nums">
            {{ value }}
        </p>
        <p v-if="hint" class="mt-1 text-xs text-gray-500">{{ hint }}</p>
    </component>
</template>
