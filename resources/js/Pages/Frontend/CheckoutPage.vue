<script setup>
import OrderSummary from '@/Components/Frontend/Cart/OrderSummary.vue';
import HoneypotField from '@/Components/Frontend/HoneypotField.vue';
import PageBanner from '@/Components/Frontend/PageBanner.vue';
import PillButton from '@/Components/Frontend/PillButton.vue';
import { money } from '@/Composables/money';
import { useSiteLinks } from '@/Composables/useSiteLinks';
import FrontendLayout from '@/Layouts/FrontendLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import { ArrowLeft } from 'lucide-vue-next';
import { computed } from 'vue';

defineOptions({ layout: FrontendLayout });

const props = defineProps({
    cart: { type: Object, required: true },
    // Site settings > Store
    defaultCountry: { type: String, default: 'Australia' },
    codInstructions: { type: String, default: '' },
    onlineInstructions: { type: String, default: '' },
    // 'cod' and/or 'sslcommerz'
    paymentMethods: { type: Array, default: () => ['cod'] },
    // Details from an online payment that did not go through
    prefill: { type: Object, default: null },
});

const { href } = useSiteLinks();

const prefill = (key, fallback = '') => props.prefill?.[key] ?? fallback;

const form = useForm({
    first_name: prefill('first_name'),
    last_name: prefill('last_name'),
    email: prefill('email'),
    phone: prefill('phone'),
    address: prefill('address'),
    city: prefill('city'),
    state: prefill('state'),
    postcode: prefill('postcode'),
    country: prefill('country', props.defaultCountry),
    notes: prefill('notes'),
    payment_method: props.paymentMethods[0],
    website: '', // honeypot
});

const methods = computed(() =>
    [
        {
            value: 'cod',
            label: 'Cash on Delivery',
            note: props.codInstructions,
        },
        {
            value: 'sslcommerz',
            label: 'Pay Online',
            note: props.onlineInstructions,
        },
    ].filter((method) => props.paymentMethods.includes(method.value)),
);

const submitLabel = computed(() => {
    if (form.processing) {
        return form.payment_method === 'sslcommerz'
            ? 'Opening payment…'
            : 'Placing order…';
    }

    return form.payment_method === 'sslcommerz' ? 'Pay Now' : 'Place Order';
});

const fields = [
    { name: 'first_name', label: 'First Name', autocomplete: 'given-name' },
    { name: 'last_name', label: 'Last Name', autocomplete: 'family-name' },
    {
        name: 'email',
        label: 'Email address',
        type: 'email',
        autocomplete: 'email',
    },
    { name: 'phone', label: 'Phone', type: 'tel', autocomplete: 'tel' },
    {
        name: 'address',
        label: 'Street Address',
        autocomplete: 'street-address',
        wide: true,
    },
    { name: 'city', label: 'Town / City', autocomplete: 'address-level2' },
    {
        name: 'state',
        label: 'State (optional)',
        autocomplete: 'address-level1',
    },
    { name: 'postcode', label: 'Postcode', autocomplete: 'postal-code' },
    { name: 'country', label: 'Country', autocomplete: 'country-name' },
];

const submit = () =>
    form.post(href('checkout.store'), { preserveScroll: true });

const inputClass =
    'border-icy-line text-icy-ink focus:border-icy-pink mt-[14px] w-full rounded-[25px] border bg-white px-6 text-[16px] outline-none transition-colors aria-invalid:border-icy-pink';
const labelClass = 'text-icy-body block text-[16px] leading-4 font-medium';
</script>

<template>
    <Head title="Checkout" />
    <PageBanner
        title="Checkout"
        :crumbs="[
            { label: 'Home', route: 'home' },
            { label: 'Cart', route: 'cart.index' },
        ]"
    />

    <section class="pt-20 pb-20 xl:pt-[130px] xl:pb-[150px]">
        <form
            novalidate
            class="relative mx-auto grid max-w-[1140px] gap-[60px] px-5 sm:px-[15px] lg:grid-cols-[minmax(0,1fr)_312px] lg:items-start"
            @submit.prevent="submit"
        >
            <HoneypotField v-model="form.website" />
            <div>
                <h2
                    class="text-icy-ink border-icy-line border-b pb-7 text-[18px] leading-6 font-bold"
                >
                    Billing Details
                </h2>

                <div class="mt-8 grid gap-x-[26px] gap-y-[22px] sm:grid-cols-2">
                    <div
                        v-for="field in fields"
                        :key="field.name"
                        :class="field.wide ? 'sm:col-span-2' : ''"
                    >
                        <label
                            :for="`checkout-${field.name}`"
                            :class="labelClass"
                        >
                            {{ field.label }}
                        </label>
                        <input
                            :id="`checkout-${field.name}`"
                            v-model="form[field.name]"
                            :type="field.type ?? 'text'"
                            :name="field.name"
                            :autocomplete="field.autocomplete"
                            :aria-invalid="!!form.errors[field.name]"
                            :class="[inputClass, 'h-[51px]']"
                        />
                        <p
                            v-if="form.errors[field.name]"
                            class="text-icy-pink mt-1.5 text-[14px]"
                        >
                            {{ form.errors[field.name] }}
                        </p>
                    </div>

                    <div class="sm:col-span-2">
                        <label for="checkout-notes" :class="labelClass">
                            Order Notes (optional)
                        </label>
                        <textarea
                            id="checkout-notes"
                            v-model="form.notes"
                            name="notes"
                            rows="4"
                            placeholder="Notes about your order, e.g. delivery instructions."
                            :class="[inputClass, 'resize-y py-4']"
                        ></textarea>
                        <p
                            v-if="form.errors.notes"
                            class="text-icy-pink mt-1.5 text-[14px]"
                        >
                            {{ form.errors.notes }}
                        </p>
                    </div>
                </div>

                <h2
                    class="text-icy-ink border-icy-line mt-12 border-b pb-7 text-[18px] leading-6 font-bold"
                >
                    Your Order
                </h2>
                <ul class="divide-icy-line divide-y">
                    <li
                        v-for="line in cart.items"
                        :key="line.key"
                        class="flex items-center gap-4 py-5"
                    >
                        <span
                            class="flex size-[60px] shrink-0 items-center justify-center rounded-[10px]"
                            :style="{
                                backgroundColor:
                                    line.product.card_color ?? '#FFEEEE',
                            }"
                        >
                            <img
                                :src="line.product.image"
                                alt=""
                                class="max-h-[50px] w-auto object-contain"
                            />
                        </span>
                        <span class="flex-1">
                            <span
                                class="text-icy-ink block text-[16px] font-semibold"
                                >{{ line.product.name }} ×
                                {{ line.quantity }}</span
                            >
                            <span class="text-icy-body text-[13px]">
                                {{
                                    [line.color, line.size]
                                        .filter(Boolean)
                                        .join(' / ')
                                }}
                            </span>
                        </span>
                        <span class="text-icy-ink text-[16px] font-semibold">
                            {{ money(line.line_total) }}
                        </span>
                    </li>
                </ul>

                <fieldset class="mt-8">
                    <legend
                        class="text-icy-ink text-[18px] leading-6 font-bold"
                    >
                        Payment Method
                    </legend>
                    <label
                        v-for="method in methods"
                        :key="method.value"
                        class="border-icy-line has-checked:border-icy-pink mt-5 flex cursor-pointer items-start gap-4 rounded-[20px] border p-5 transition-colors"
                    >
                        <input
                            v-model="form.payment_method"
                            type="radio"
                            name="payment_method"
                            :value="method.value"
                            class="accent-icy-pink mt-1 size-4"
                        />
                        <span>
                            <span
                                class="text-icy-ink block text-[16px] font-semibold"
                                >{{ method.label }}</span
                            >
                            <span class="text-icy-body text-[14px] leading-6">{{
                                method.note
                            }}</span>
                        </span>
                    </label>
                    <p
                        v-if="form.errors.payment_method"
                        class="text-icy-pink mt-1.5 text-[14px]"
                    >
                        {{ form.errors.payment_method }}
                    </p>
                </fieldset>

                <Link
                    :href="href('cart.index')"
                    class="text-icy-purple hover:text-icy-pink mt-9 inline-flex items-center gap-4 text-[16px] font-semibold transition-colors"
                >
                    <ArrowLeft class="size-3.5" :stroke-width="3" />
                    Back to Cart
                </Link>
            </div>

            <OrderSummary
                :cart="cart"
                :editable-coupon="false"
                class="lg:sticky lg:top-8"
            >
                <p
                    v-if="form.errors.coupon"
                    class="text-icy-pink mb-3 text-sm"
                    role="alert"
                >
                    {{ form.errors.coupon }}
                </p>
                <PillButton
                    type="submit"
                    size="sm"
                    class="h-12 w-full"
                    :disabled="form.processing"
                >
                    {{ submitLabel }}
                </PillButton>
            </OrderSummary>
        </form>
    </section>
</template>
