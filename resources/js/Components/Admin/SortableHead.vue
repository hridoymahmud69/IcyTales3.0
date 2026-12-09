<script setup>
import { TableHead } from '@/Components/ui/table';
import { ArrowDown, ArrowDownUp, ArrowUp } from 'lucide-vue-next';
import { computed } from 'vue';

/**
 * Table header that sorts by `column` (useSearchAndSort's updateSort).
 */
const props = defineProps({
    label: { type: String, required: true },
    column: { type: String, required: true },
    sortBy: { type: String, default: '' },
    sortType: { type: String, default: 'asc' },
});

defineEmits(['sort']);

const active = computed(() => props.sortBy === props.column);
const ariaSort = computed(() =>
    active.value
        ? props.sortType === 'desc'
            ? 'descending'
            : 'ascending'
        : 'none',
);
</script>

<template>
    <TableHead :aria-sort="ariaSort">
        <button
            type="button"
            class="inline-flex items-center gap-1.5 hover:text-gray-900 dark:hover:text-white"
            @click="$emit('sort', column)"
        >
            {{ label }}
            <ArrowUp v-if="active && sortType === 'asc'" class="size-4" />
            <ArrowDown v-else-if="active" class="size-4" />
            <ArrowDownUp v-else class="size-4 opacity-50" />
        </button>
    </TableHead>
</template>
