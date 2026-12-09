<script setup>
import InputError from '@/Components/InputError.vue';
import { Input } from '@/Components/ui/input';
import { Label } from '@/Components/ui/label';
import { X } from 'lucide-vue-next';
import { ref } from 'vue';

/**
 * Short list of words (e.g. sizes S / M / L). Enter or comma adds the typed
 * value; the × on a tag removes it. v-model is the array of strings.
 */
const props = defineProps({
    id: { type: String, required: true },
    label: { type: String, required: true },
    error: { type: String, default: null },
    help: { type: String, default: 'Press Enter or comma to add.' },
    placeholder: { type: String, default: null },
    max: { type: Number, default: 12 },
    maxLength: { type: Number, default: 10 },
});

const tags = defineModel({ type: Array, default: () => [] });
const draft = ref('');

const add = () => {
    const value = draft.value.trim().slice(0, props.maxLength);
    draft.value = '';
    if (!value || tags.value.includes(value) || tags.value.length >= props.max)
        return;
    tags.value = [...tags.value, value];
};

const removeAt = (index) => {
    tags.value = tags.value.filter((_, i) => i !== index);
};

const onKeydown = (event) => {
    if (event.key === 'Enter' || event.key === ',') {
        event.preventDefault();
        add();
    } else if (event.key === 'Backspace' && !draft.value && tags.value.length) {
        removeAt(tags.value.length - 1);
    }
};
</script>

<template>
    <div>
        <Label :for="id">{{ label }}</Label>
        <div
            class="border-input mt-2 flex min-h-10 flex-wrap items-center gap-2 rounded-md border px-2 py-1.5"
        >
            <span
                v-for="(tag, index) in tags"
                :key="tag"
                class="inline-flex items-center gap-1 rounded-full bg-gray-100 py-0.5 pr-1 pl-2.5 text-xs font-medium text-gray-800 dark:bg-gray-700 dark:text-gray-100"
            >
                {{ tag }}
                <button
                    type="button"
                    class="rounded-full p-0.5 hover:bg-gray-200 dark:hover:bg-gray-600"
                    :aria-label="`Remove ${tag}`"
                    @click="removeAt(index)"
                >
                    <X class="size-3" />
                </button>
            </span>
            <Input
                :id="id"
                v-model="draft"
                :placeholder="tags.length ? null : placeholder"
                :maxlength="maxLength"
                class="h-7 min-w-24 flex-1 border-0 px-1 shadow-none focus-visible:ring-0"
                @keydown="onKeydown"
                @blur="add"
            />
        </div>
        <p v-if="help" class="mt-1 text-xs text-gray-500">{{ help }}</p>
        <InputError :message="error" class="mt-2" />
    </div>
</template>
