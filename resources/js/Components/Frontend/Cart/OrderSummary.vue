<script setup>
import { money } from '@/Composables/money';
import { useSiteLinks } from '@/Composables/useSiteLinks';
import { router, useForm } from '@inertiajs/vue3';
import { ShieldCheck, X } from 'lucide-vue-next';

/**
 * "Order Summary" card shared by the cart and checkout pages. The checkout
 * page passes its own call to action through the default slot.
 */
defineProps({
    cart: { type: Object, required: true },
    // Coupons can be applied/removed here (cart page) or only shown (checkout).
    editableCoupon: { type: Boolean, default: true },
});

const { href } = useSiteLinks();

const coupon = useForm({ code: '' });

const applyCoupon = () =>
    coupon.post(href('cart.coupon.apply'), {
        preserveScroll: true,
        onSuccess: () => coupon.reset(),
    });

const removeCoupon = () =>
    router.delete(href('cart.coupon.remove'), { preserveScroll: true });

const row = 'flex items-center justify-between gap-4 text-[15px] leading-5';
</script>

<template>
    <aside
        class="border-icy-purple overflow-hidden rounded-[20px] border-t-2 bg-white shadow-[0_4px_40px_rgba(0,0,0,0.08)]"
        aria-labelledby="order-summary"
    >
        <h2
            id="order-summary"
            class="text-icy-ink border-icy-line border-b px-[30px] py-5 text-center text-[20px] leading-6 font-bold"
        >
            Order Summary
        </h2>

        <form
            v-if="editableCoupon && !cart.coupon"
            class="border-icy-line border-b px-[30px] py-[14px]"
            @submit.prevent="applyCoupon"
        >
            <div class="flex items-center gap-3">
                <label for="coupon-code" class="sr-only">Coupon code</label>
                <input
                    id="coupon-code"
                    v-model="coupon.code"
                    type="text"
                    autocomplete="off"
                    placeholder="Apply Coupons"
                    class="text-icy-ink placeholder:text-icy-ink min-w-0 flex-1 bg-transparent text-center text-[15px] font-semibold uppercase outline-none placeholder:normal-case"
                    :aria-invalid="!!coupon.errors.code"
                    aria-describedby="coupon-error"
                />
                <button
                    type="submit"
                    class="bg-icy-purple hover:bg-icy-purple-hover h-[30px] shrink-0 cursor-pointer rounded-full px-[18px] text-[13px] font-semibold text-white transition-colors disabled:opacity-60"
                    :disabled="coupon.processing || !coupon.code.trim()"
                >
                    Apply
                </button>
            </div>
            <p
                v-if="coupon.errors.code"
                id="coupon-error"
                class="text-icy-pink mt-2 text-center text-[13px]"
            >
                {{ coupon.errors.code }}
            </p>
        </form>

        <div class="px-[30px] pt-6 pb-[30px]">
            <h3 class="text-icy-ink text-[15px] leading-5 font-bold">
                Product Details:
            </h3>
            <dl class="mt-4 flex flex-col gap-3">
                <div :class="row">
                    <dt class="text-icy-body">Sub Total</dt>
                    <dd class="text-icy-ink font-semibold">
                        {{ money(cart.subtotal) }}
                    </dd>
                </div>
                <div v-if="cart.coupon" :class="row">
                    <dt class="text-icy-body flex items-center gap-1.5">
                        Discount
                        <span
                            class="bg-icy-mist text-icy-purple rounded-full px-2 py-0.5 text-[12px] font-semibold"
                            >{{ cart.coupon.code }}</span
                        >
                        <button
                            v-if="editableCoupon"
                            type="button"
                            class="text-icy-body hover:text-icy-pink cursor-pointer"
                            :aria-label="`Remove coupon ${cart.coupon.code}`"
                            @click="removeCoupon"
                        >
                            <X class="size-3.5" :stroke-width="2.5" />
                        </button>
                    </dt>
                    <dd class="text-icy-ink font-semibold">
                        -{{ money(cart.discount) }}
                    </dd>
                </div>
                <div :class="row">
                    <dt class="text-icy-body">Shipping</dt>
                    <dd class="text-icy-ink font-semibold">
                        {{ money(cart.shipping) }}
                    </dd>
                </div>
            </dl>
            <p
                v-if="cart.coupon && !cart.coupon.applies"
                class="text-icy-pink mt-2 text-[13px]"
            >
                Add {{ money(cart.coupon.min_subtotal - cart.subtotal) }} more
                to use this coupon.
            </p>

            <hr class="border-icy-line my-6" />

            <div :class="row" class="font-bold">
                <span class="text-icy-ink">Grand Total</span>
                <span class="text-icy-pink">{{ money(cart.total) }}</span>
            </div>

            <div class="mt-6">
                <slot />
            </div>

            <hr class="border-icy-line my-6" />

            <p class="text-icy-body flex gap-2.5 text-[12px] leading-[18px]">
                <ShieldCheck
                    class="mt-0.5 size-4 shrink-0"
                    :stroke-width="2"
                    aria-hidden="true"
                />
                <span
                    >Safe and Secure Payments, Easy Returns.<br />100% Authentic
                    Products</span
                >
            </p>
        </div>
    </aside>
</template>
