<script setup>
/**
 * One label / value pair on a detail (Show) page; use inside a <dl>.
 */
defineProps({
    label: { type: String, required: true },
});
</script>

<template>
    <div>
        <dt class="text-xs font-medium tracking-wide text-gray-500 uppercase">
            {{ label }}
        </dt>
        <dd class="mt-1 text-sm text-gray-900 dark:text-gray-100">
            <slot>—</slot>
        </dd>
    </div>
</template>
