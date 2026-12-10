<script setup>
import InputError from '@/Components/InputError.vue';
import { Input } from '@/Components/ui/input';
import { Label } from '@/Components/ui/label';
import { amount, CURRENCY_SYMBOL } from '@/Composables/money';
import { ref, watch } from 'vue';

/**
 * Price field with the shop's currency prefix (৳). v-model is a number, or null when the field is
 * empty and `nullable` (e.g. compare_at_price); otherwise an empty field is 0.
 */
const props = defineProps({
    id: { type: String, required: true },
    label: { type: String, required: true },
    error: { type: String, default: null },
    help: { type: String, default: null },
    placeholder: { type: String, default: '0.00' },
    min: { type: Number, default: 0 },
    nullable: { type: Boolean, default: false },
});

const value = defineModel({ type: [Number, String, null], default: null });

const format = (v) => (v === null || v === '' ? '' : amount(v));

// What the input shows; kept apart from the model so typing isn't reformatted.
const text = ref(format(value.value));

watch(value, (v) => {
    if (Number(text.value) !== Number(v) || (v === null && text.value !== '')) {
        text.value = format(v);
    }
});

const parse = (raw) => {
    const trimmed = String(raw ?? '').trim();
    if (trimmed === '') return props.nullable ? null : 0;
    const number = Number(trimmed);
    return Number.isFinite(number) ? number : value.value;
};

const update = (raw) => {
    text.value = raw;
    value.value = parse(raw);
};

const tidy = () => {
    text.value = format(value.value);
};
</script>

<template>
    <div>
        <Label :for="id">{{ label }}</Label>
        <div class="relative mt-2">
            <span
                class="pointer-events-none absolute inset-y-0 left-3 flex items-center text-sm text-gray-500"
                aria-hidden="true"
                >{{ CURRENCY_SYMBOL }}</span
            >
            <Input
                :id="id"
                :model-value="text"
                type="number"
                inputmode="decimal"
                step="0.01"
                :min="min"
                :placeholder="placeholder"
                :aria-invalid="error ? 'true' : undefined"
                :aria-describedby="help ? `${id}-help` : undefined"
                class="pl-7"
                @update:model-value="update"
                @blur="tidy"
            />
        </div>
        <p v-if="help" :id="`${id}-help`" class="mt-1 text-xs text-gray-500">
            {{ help }}
        </p>
        <InputError :message="error" class="mt-2" />
    </div>
</template>
