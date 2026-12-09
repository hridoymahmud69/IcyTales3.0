<script setup>
import { Button } from '@/Components/ui/button';
import { router } from '@inertiajs/vue3';
import { ArrowDown, ArrowUp } from 'lucide-vue-next';
import { ref } from 'vue';

/**
 * Up/down reorder buttons (no drag-and-drop package). Posts
 * { direction: 'up' | 'down' } to `url`, a route backed by HasSortOrder.
 */
const props = defineProps({
    url: { type: String, required: true },
    label: { type: String, default: 'item' },
    first: { type: Boolean, default: false },
    last: { type: Boolean, default: false },
});

const busy = ref(false);

const move = (direction) => {
    busy.value = true;
    router.post(
        props.url,
        { direction },
        { preserveScroll: true, onFinish: () => (busy.value = false) },
    );
};
</script>

<template>
    <div class="inline-flex gap-1">
        <Button
            type="button"
            variant="ghost"
            class="size-8 p-0"
            :disabled="first || busy"
            :aria-label="`Move ${label} up`"
            @click="move('up')"
        >
            <ArrowUp class="size-4" />
        </Button>
        <Button
            type="button"
            variant="ghost"
            class="size-8 p-0"
            :disabled="last || busy"
            :aria-label="`Move ${label} down`"
            @click="move('down')"
        >
            <ArrowDown class="size-4" />
        </Button>
    </div>
</template>
