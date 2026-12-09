<script setup>
import InputError from '@/Components/InputError.vue';
import { Button } from '@/Components/ui/button';
import { Input } from '@/Components/ui/input';
import { Label } from '@/Components/ui/label';
import { Textarea } from '@/Components/ui/textarea';
import { ArrowDown, ArrowUp, Plus, Trash2 } from 'lucide-vue-next';

/**
 * Editable list of small records (colours, phone numbers, statistics, legal
 * sections…). v-model is the array; `fields` describes each row's inputs.
 * Errors come from form.errors using Laravel's "name.index.key" keys.
 */
const props = defineProps({
    name: { type: String, required: true },
    label: { type: String, required: true },
    // [{ key, label, type: 'text' | 'textarea' | 'color' | 'number' | 'url', placeholder? }]
    fields: { type: Array, required: true },
    errors: { type: Object, default: () => ({}) },
    addLabel: { type: String, default: 'Add row' },
    min: { type: Number, default: 0 },
    max: { type: Number, default: 50 },
    help: { type: String, default: null },
});

const rows = defineModel({ type: Array, default: () => [] });

const blank = () =>
    Object.fromEntries(
        props.fields.map((field) => [
            field.key,
            field.type === 'color' ? '#000000' : '',
        ]),
    );

const add = () => {
    rows.value = [...rows.value, blank()];
};

const removeAt = (index) => {
    rows.value = rows.value.filter((_, i) => i !== index);
};

const move = (index, offset) => {
    const next = [...rows.value];
    [next[index], next[index + offset]] = [next[index + offset], next[index]];
    rows.value = next;
};

const update = (index, key, value) => {
    rows.value = rows.value.map((row, i) =>
        i === index ? { ...row, [key]: value } : row,
    );
};

const inputId = (index, key) => `${props.name}-${index}-${key}`;
</script>

<template>
    <fieldset>
        <legend class="text-sm leading-none font-medium">{{ label }}</legend>
        <p v-if="help" class="mt-1 text-xs text-gray-500">{{ help }}</p>
        <InputError :message="errors[name]" class="mt-2" />

        <div class="mt-3 space-y-3">
            <div
                v-for="(row, index) in rows"
                :key="index"
                class="rounded-md border p-3"
            >
                <div class="flex items-start gap-3">
                    <div class="grid flex-1 gap-3 sm:grid-cols-2">
                        <div
                            v-for="field in fields"
                            :key="field.key"
                            :class="
                                field.type === 'textarea' ? 'sm:col-span-2' : ''
                            "
                        >
                            <Label
                                :for="inputId(index, field.key)"
                                class="text-xs"
                                >{{ field.label }}</Label
                            >
                            <Textarea
                                v-if="field.type === 'textarea'"
                                :id="inputId(index, field.key)"
                                :model-value="row[field.key]"
                                :placeholder="field.placeholder"
                                rows="3"
                                class="mt-1"
                                @update:model-value="
                                    update(index, field.key, $event)
                                "
                            />
                            <div
                                v-else-if="field.type === 'color'"
                                class="mt-1 flex items-center gap-2"
                            >
                                <input
                                    :id="inputId(index, field.key)"
                                    type="color"
                                    :value="row[field.key]"
                                    class="h-9 w-12 cursor-pointer rounded border"
                                    @input="
                                        update(
                                            index,
                                            field.key,
                                            $event.target.value,
                                        )
                                    "
                                />
                                <Input
                                    :model-value="row[field.key]"
                                    :aria-label="`${field.label} hex`"
                                    class="font-mono"
                                    @update:model-value="
                                        update(index, field.key, $event)
                                    "
                                />
                            </div>
                            <Input
                                v-else
                                :id="inputId(index, field.key)"
                                :type="field.type ?? 'text'"
                                :model-value="row[field.key]"
                                :placeholder="field.placeholder"
                                class="mt-1"
                                @update:model-value="
                                    update(index, field.key, $event)
                                "
                            />
                            <InputError
                                :message="
                                    errors[`${name}.${index}.${field.key}`]
                                "
                                class="mt-1"
                            />
                        </div>
                    </div>
                    <div class="flex shrink-0 flex-col gap-1">
                        <Button
                            type="button"
                            variant="ghost"
                            class="size-8 p-0"
                            :disabled="index === 0"
                            :aria-label="`Move row ${index + 1} up`"
                            @click="move(index, -1)"
                        >
                            <ArrowUp class="size-4" />
                        </Button>
                        <Button
                            type="button"
                            variant="ghost"
                            class="size-8 p-0"
                            :disabled="index === rows.length - 1"
                            :aria-label="`Move row ${index + 1} down`"
                            @click="move(index, 1)"
                        >
                            <ArrowDown class="size-4" />
                        </Button>
                        <Button
                            type="button"
                            variant="ghost"
                            class="size-8 p-0 text-red-600"
                            :disabled="rows.length <= min"
                            :aria-label="`Remove row ${index + 1}`"
                            @click="removeAt(index)"
                        >
                            <Trash2 class="size-4" />
                        </Button>
                    </div>
                </div>
            </div>
        </div>

        <Button
            type="button"
            variant="outline"
            size="sm"
            class="mt-3"
            :disabled="rows.length >= max"
            @click="add"
        >
            <Plus class="mr-1 size-4" />
            {{ addLabel }}
        </Button>
    </fieldset>
</template>
