<script setup>
import InputError from '@/Components/InputError.vue';
import { Button } from '@/Components/ui/button';
import { Label } from '@/Components/ui/label';
import { ImageOff, Upload, X } from 'lucide-vue-next';
import { computed, onBeforeUnmount, ref, watch } from 'vue';

/**
 * Image upload field with preview. v-model is the chosen File (null = keep the
 * current image); v-model:remove asks the server to clear the current image.
 */
const props = defineProps({
    id: { type: String, required: true },
    label: { type: String, required: true },
    // Public path of the saved image ("/storage/..." or "/assets/...").
    current: { type: String, default: null },
    error: { type: String, default: null },
    help: { type: String, default: 'JPG, PNG or WEBP, up to 4 MB.' },
    removable: { type: Boolean, default: false },
});

const file = defineModel({ type: [File, null], default: null });
const remove = defineModel('remove', { type: Boolean, default: false });

const input = ref(null);
const previewUrl = ref(null);

const shown = computed(() => {
    if (previewUrl.value) return previewUrl.value;
    return remove.value ? null : props.current;
});

const revoke = () => {
    if (previewUrl.value) URL.revokeObjectURL(previewUrl.value);
    previewUrl.value = null;
};

const choose = (event) => {
    const picked = event.target.files?.[0];
    if (!picked) return;
    revoke();
    previewUrl.value = URL.createObjectURL(picked);
    file.value = picked;
    remove.value = false;
};

const clear = () => {
    revoke();
    file.value = null;
    if (input.value) input.value.value = '';
    if (props.removable && props.current) remove.value = true;
};

// The parent cleared the file (e.g. form.reset() after saving): drop the preview.
watch(file, (value) => {
    if (!value) {
        revoke();
        if (input.value) input.value.value = '';
    }
});

onBeforeUnmount(revoke);
</script>

<template>
    <div>
        <Label :for="id">{{ label }}</Label>
        <div class="mt-2 flex items-center gap-4">
            <div
                class="flex size-24 shrink-0 items-center justify-center overflow-hidden rounded-md border bg-gray-50 dark:bg-gray-900"
            >
                <img
                    v-if="shown"
                    :src="shown"
                    :alt="label"
                    class="size-full object-contain"
                />
                <ImageOff v-else class="size-6 text-gray-400" />
            </div>
            <div class="space-y-2">
                <input
                    :id="id"
                    ref="input"
                    type="file"
                    accept="image/jpeg,image/png,image/webp"
                    class="sr-only"
                    @change="choose"
                />
                <div class="flex flex-wrap gap-2">
                    <Button
                        type="button"
                        variant="outline"
                        size="sm"
                        @click="input?.click()"
                    >
                        <Upload class="mr-1 size-4" />
                        {{ shown ? 'Replace' : 'Upload' }}
                    </Button>
                    <Button
                        v-if="file || (removable && current && !remove)"
                        type="button"
                        variant="ghost"
                        size="sm"
                        @click="clear"
                    >
                        <X class="mr-1 size-4" />
                        {{ file ? 'Cancel' : 'Remove' }}
                    </Button>
                </div>
                <p v-if="help" class="text-xs text-gray-500">{{ help }}</p>
            </div>
        </div>
        <InputError :message="error" class="mt-2" />
    </div>
</template>
