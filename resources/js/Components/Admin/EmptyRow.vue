<script setup>
import { TableCell, TableRow } from '@/Components/ui/table';

defineProps({
    colspan: { type: Number, required: true },
    text: { type: String, default: 'No results.' },
});
</script>

<template>
    <TableRow>
        <TableCell :colspan="colspan" class="h-24 text-center text-gray-500">
            <slot>{{ text }}</slot>
        </TableCell>
    </TableRow>
</template>
