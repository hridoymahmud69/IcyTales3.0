<script setup>
import Confirm from '@/Components/Confirm.vue';
import { Button } from '@/Components/ui/button';
import {
    DropdownMenu,
    DropdownMenuContent,
    DropdownMenuItem,
    DropdownMenuLabel,
    DropdownMenuSeparator,
    DropdownMenuTrigger,
} from '@/Components/ui/dropdown-menu';
import { Link, router } from '@inertiajs/vue3';
import { Ellipsis, Eye, Pencil, Trash2 } from 'lucide-vue-next';
import { ref } from 'vue';

/**
 * Row "…" menu: View and Edit links, and Delete (with confirmation). Extra items can be
 * added through the default slot.
 */
const props = defineProps({
    label: { type: String, required: true }, // e.g. the record's name, for screen readers
    viewUrl: { type: String, default: null },
    editUrl: { type: String, default: null },
    deleteUrl: { type: String, default: null },
    deleteMessage: {
        type: String,
        default: 'This cannot be undone.',
    },
});

const confirm = ref(null);
const deleting = ref(false);

const destroy = () => {
    deleting.value = true;
    router.delete(props.deleteUrl, {
        preserveScroll: true,
        onFinish: () => (deleting.value = false),
    });
};
</script>

<template>
    <DropdownMenu>
        <DropdownMenuTrigger as-child>
            <Button
                variant="ghost"
                class="data-[state=open]:bg-muted flex h-8 w-8 p-0"
            >
                <Ellipsis class="h-4 w-4" />
                <span class="sr-only">Actions for {{ label }}</span>
            </Button>
        </DropdownMenuTrigger>
        <DropdownMenuContent align="end" class="w-44">
            <DropdownMenuLabel>Actions</DropdownMenuLabel>
            <DropdownMenuSeparator />
            <DropdownMenuItem v-if="viewUrl" as-child>
                <Link :href="viewUrl" class="w-full cursor-pointer">
                    <Eye class="mr-2 size-4" /> View
                </Link>
            </DropdownMenuItem>
            <DropdownMenuItem v-if="editUrl" as-child>
                <Link :href="editUrl" class="w-full cursor-pointer">
                    <Pencil class="mr-2 size-4" /> Edit
                </Link>
            </DropdownMenuItem>
            <slot />
            <DropdownMenuItem
                v-if="deleteUrl"
                class="cursor-pointer text-red-600 focus:text-red-600"
                :disabled="deleting"
                @select="confirm?.open()"
            >
                <Trash2 class="mr-2 size-4" /> Delete
            </DropdownMenuItem>
        </DropdownMenuContent>
    </DropdownMenu>
    <Confirm
        v-if="deleteUrl"
        ref="confirm"
        :title="`Delete ${label}?`"
        :description="deleteMessage"
        confirm-text="Delete"
        @confirm="destroy"
    />
</template>
