<script setup>
import MoneyInput from '@/Components/Admin/MoneyInput.vue';
import InputError from '@/Components/InputError.vue';
import { Button } from '@/Components/ui/button';
import { Input } from '@/Components/ui/input';
import { Label } from '@/Components/ui/label';
import { Switch } from '@/Components/ui/switch';
import { CURRENCY_SYMBOL } from '@/Composables/money';
import { Link, useForm } from '@inertiajs/vue3';

/**
 * Coupon fields shared by Coupon/Create and Coupon/Edit.
 */
const props = defineProps({
    coupon: { type: Object, default: null },
});

const editing = !!props.coupon;

const form = useForm({
    code: props.coupon?.code ?? '',
    type: props.coupon?.type ?? 'percent',
    value: props.coupon ? Number(props.coupon.value) : null,
    min_subtotal: props.coupon?.min_subtotal
        ? Number(props.coupon.min_subtotal)
        : null,
    max_uses: props.coupon?.max_uses ?? null,
    once_per_customer: props.coupon?.once_per_customer ?? false,
    is_active: props.coupon?.is_active ?? true,
    starts_at: props.coupon?.starts_at ?? '',
    expires_at: props.coupon?.expires_at ?? '',
});

const submit = () => {
    if (editing) {
        form.put(route('super_admin.coupons.update', props.coupon.id), {
            preserveScroll: true,
        });
    } else {
        form.post(route('super_admin.coupons.store'), {
            preserveScroll: true,
        });
    }
};

const types = [
    { value: 'percent', label: 'Percentage of the order' },
    { value: 'fixed', label: `Fixed amount (${CURRENCY_SYMBOL})` },
];
</script>

<template>
    <form class="space-y-6" @submit.prevent="submit">
        <div>
            <Label for="code">Code</Label>
            <Input
                id="code"
                v-model="form.code"
                class="mt-2 font-mono uppercase"
                maxlength="30"
                required
                autofocus
            />
            <p class="mt-1 text-xs text-gray-500">
                Letters, numbers, dashes or underscores. Saved in capitals.
                <template v-if="editing && coupon.uses">
                    Changing it stops linking past orders to this coupon.
                </template>
            </p>
            <InputError :message="form.errors.code" class="mt-2" />
        </div>

        <fieldset>
            <legend class="text-sm leading-none font-medium">
                Discount type
            </legend>
            <div class="mt-3 flex flex-wrap gap-6">
                <label
                    v-for="type in types"
                    :key="type.value"
                    class="flex items-center gap-2 text-sm"
                >
                    <input
                        v-model="form.type"
                        type="radio"
                        name="type"
                        :value="type.value"
                        class="size-4"
                    />
                    {{ type.label }}
                </label>
            </div>
            <InputError :message="form.errors.type" class="mt-2" />
        </fieldset>

        <div class="grid gap-6 sm:grid-cols-2">
            <div v-if="form.type === 'percent'">
                <Label for="value">Percentage</Label>
                <div class="relative mt-2">
                    <Input
                        id="value"
                        v-model="form.value"
                        type="number"
                        min="1"
                        max="100"
                        step="0.01"
                        class="pr-8"
                        required
                    />
                    <span
                        class="pointer-events-none absolute inset-y-0 right-3 flex items-center text-sm text-gray-500"
                        aria-hidden="true"
                        >%</span
                    >
                </div>
                <InputError :message="form.errors.value" class="mt-2" />
            </div>
            <MoneyInput
                v-else
                id="value"
                v-model="form.value"
                label="Amount off"
                :error="form.errors.value"
            />
            <MoneyInput
                id="min_subtotal"
                v-model="form.min_subtotal"
                label="Minimum subtotal"
                help="Leave empty for no minimum."
                placeholder=""
                nullable
                :error="form.errors.min_subtotal"
            />
        </div>

        <div class="grid gap-6 sm:grid-cols-2">
            <div>
                <Label for="starts_at">Starts</Label>
                <Input
                    id="starts_at"
                    v-model="form.starts_at"
                    type="datetime-local"
                    class="mt-2"
                />
                <p class="mt-1 text-xs text-gray-500">Empty = right away.</p>
                <InputError :message="form.errors.starts_at" class="mt-2" />
            </div>
            <div>
                <Label for="expires_at">Ends</Label>
                <Input
                    id="expires_at"
                    v-model="form.expires_at"
                    type="datetime-local"
                    class="mt-2"
                />
                <p class="mt-1 text-xs text-gray-500">Empty = never.</p>
                <InputError :message="form.errors.expires_at" class="mt-2" />
            </div>
        </div>

        <div class="grid gap-6 sm:grid-cols-2">
            <div>
                <Label for="max_uses">Total uses allowed</Label>
                <Input
                    id="max_uses"
                    v-model="form.max_uses"
                    type="number"
                    min="1"
                    step="1"
                    class="mt-2"
                />
                <p class="mt-1 text-xs text-gray-500">
                    Empty = unlimited. Cancelled orders give their use back.
                </p>
                <InputError :message="form.errors.max_uses" class="mt-2" />
            </div>
            <div class="flex items-start gap-3 sm:pt-7">
                <Switch
                    id="once_per_customer"
                    v-model="form.once_per_customer"
                    class="mt-0.5"
                />
                <div>
                    <Label for="once_per_customer">Once per customer</Label>
                    <p class="text-xs text-gray-500">
                        Each email address can use the code on one order.
                    </p>
                    <InputError
                        :message="form.errors.once_per_customer"
                        class="mt-2"
                    />
                </div>
            </div>
        </div>

        <div class="flex items-start gap-3">
            <Switch id="is_active" v-model="form.is_active" class="mt-0.5" />
            <div>
                <Label for="is_active">Active</Label>
                <p class="text-xs text-gray-500">
                    Inactive codes are refused in the cart.
                </p>
            </div>
        </div>

        <div class="flex items-center gap-3 border-t pt-6">
            <Button type="submit" :disabled="form.processing">
                {{ editing ? 'Save changes' : 'Create coupon' }}
            </Button>
            <Button variant="ghost" as-child>
                <Link
                    :href="
                        coupon
                            ? route('super_admin.coupons.show', coupon.id)
                            : route('super_admin.coupons.index')
                    "
                    >Cancel</Link
                >
            </Button>
        </div>
    </form>
</template>
