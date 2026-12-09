<script setup>
import Confirm from '@/Components/Confirm.vue';
import { Button } from '@/Components/ui/button';
import { router } from '@inertiajs/vue3';
import { Trash2 } from 'lucide-vue-next';
import { ref } from 'vue';

/**
 * "Delete" button with a confirmation dialog (detail pages' header actions).
 */
const props = defineProps({
    url: { type: String, required: true },
    label: { type: String, required: true }, // what is being deleted, e.g. the record's name
    message: { type: String, default: 'This cannot be undone.' },
});

const confirm = ref(null);
const deleting = ref(false);

const destroy = () => {
    deleting.value = true;
    router.delete(props.url, { onFinish: () => (deleting.value = false) });
};
</script>

<template>
    <Button
        type="button"
        variant="outline"
        class="text-red-600 hover:text-red-700"
        :disabled="deleting"
        @click="confirm?.open()"
    >
        <Trash2 class="mr-1 size-4" /> Delete
    </Button>
    <Confirm
        ref="confirm"
        :title="`Delete ${label}?`"
        :description="message"
        confirm-text="Delete"
        @confirm="destroy"
    />
</template>
