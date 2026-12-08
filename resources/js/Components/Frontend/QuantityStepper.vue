<script setup>
import { cn } from '@/lib/utils';
import { Minus, Plus } from 'lucide-vue-next';

/**
 * "- [ n ] +" pill used on the product page (md) and in cart rows (sm).
 */
const props = defineProps({
    min: { type: Number, default: 1 },
    max: { type: Number, default: 99 },
    size: { type: String, default: 'md' }, // md (52px) | sm (36px)
    label: { type: String, default: 'Quantity' },
    disabled: { type: Boolean, default: false },
    class: { type: null, required: false },
});

const model = defineModel({ type: Number, default: 1 });

const clamp = (value) =>
    Math.min(props.max, Math.max(props.min, Math.round(Number(value) || 0)));

const step = (delta) => {
    model.value = clamp(model.value + delta);
};

const onInput = (event) => {
    model.value = clamp(event.target.value);
    event.target.value = model.value;
};
</script>

<template>
    <div
        :class="
            cn(
                'border-icy-line text-icy-ink inline-flex items-stretch overflow-hidden rounded-full border bg-white',
                size === 'sm' ? 'h-9' : 'h-[52px]',
                props.class,
            )
        "
    >
        <button
            type="button"
            class="hover:text-icy-pink flex cursor-pointer items-center justify-center transition-colors disabled:cursor-not-allowed disabled:opacity-40"
            :class="size === 'sm' ? 'w-8' : 'w-12'"
            :disabled="disabled || model <= min"
            :aria-label="`Decrease ${label.toLowerCase()}`"
            @click="step(-1)"
        >
            <Minus class="size-3.5" :stroke-width="2.5" />
        </button>
        <input
            type="number"
            inputmode="numeric"
            :min="min"
            :max="max"
            :value="model"
            :disabled="disabled"
            :aria-label="label"
            class="border-icy-line [appearance:textfield] border-x bg-transparent text-center outline-none [&::-webkit-inner-spin-button]:appearance-none [&::-webkit-outer-spin-button]:appearance-none"
            :class="size === 'sm' ? 'w-10 text-[15px]' : 'w-[58px] text-[16px]'"
            @change="onInput"
        />
        <button
            type="button"
            class="hover:text-icy-pink flex cursor-pointer items-center justify-center transition-colors disabled:cursor-not-allowed disabled:opacity-40"
            :class="size === 'sm' ? 'w-8' : 'w-12'"
            :disabled="disabled || model >= max"
            :aria-label="`Increase ${label.toLowerCase()}`"
            @click="step(1)"
        >
            <Plus class="size-3.5" :stroke-width="2.5" />
        </button>
    </div>
</template>
