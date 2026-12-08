<script setup>
import CartLine from '@/Components/Frontend/Cart/CartLine.vue';
import OrderSummary from '@/Components/Frontend/Cart/OrderSummary.vue';
import PageBanner from '@/Components/Frontend/PageBanner.vue';
import PillButton from '@/Components/Frontend/PillButton.vue';
import { useSiteLinks } from '@/Composables/useSiteLinks';
import FrontendLayout from '@/Layouts/FrontendLayout.vue';
import { Head, Link } from '@inertiajs/vue3';
import { ArrowLeft } from 'lucide-vue-next';
import { computed } from 'vue';

defineOptions({ layout: FrontendLayout });

const props = defineProps({
    cart: { type: Object, required: true },
});

const { href } = useSiteLinks();

const itemCount = computed(() => String(props.cart.count).padStart(2, '0'));
</script>

<template>
    <Head title="Shopping Cart" />
    <PageBanner title="Shopping Cart" current="Cart" />

    <section class="pt-20 pb-20 xl:pt-[130px] xl:pb-[150px]">
        <div class="mx-auto max-w-[1140px] px-5 sm:px-[15px]">
            <div
                v-if="!cart.items.length"
                class="mx-auto flex max-w-[560px] flex-col items-center text-center"
            >
                <h2
                    class="font-berkshire text-icy-ink text-[40px] leading-tight"
                >
                    Your cart is empty
                </h2>
                <p class="text-icy-body mt-4 text-[18px] leading-7">
                    Looks like you haven't picked a treat yet. Browse the shop
                    and find your new favourite flavour.
                </p>
                <PillButton :href="href('shop.index')" class="mt-8">
                    Start Shopping
                </PillButton>
            </div>

            <div
                v-else
                class="grid gap-[60px] lg:grid-cols-[minmax(0,1fr)_312px] lg:items-start"
            >
                <div class="min-w-0">
                    <div
                        class="border-icy-line flex items-center justify-between border-b pb-7"
                    >
                        <h2
                            class="text-icy-ink text-[18px] leading-6 font-bold"
                        >
                            Shopping Cart
                        </h2>
                        <p class="text-icy-ink text-[18px] leading-6 font-bold">
                            ({{ itemCount }} Items)
                        </p>
                    </div>

                    <div class="relative overflow-x-auto">
                        <table class="w-full min-w-[640px] text-left">
                            <thead>
                                <tr
                                    class="border-icy-line text-icy-body border-b text-[16px] font-normal"
                                >
                                    <th scope="col" class="py-5 font-normal">
                                        Product Details
                                    </th>
                                    <th
                                        scope="col"
                                        class="px-3 py-5 text-center font-normal"
                                    >
                                        Price
                                    </th>
                                    <th
                                        scope="col"
                                        class="px-3 py-5 text-center font-normal"
                                    >
                                        Quantity
                                    </th>
                                    <th
                                        scope="col"
                                        class="px-3 py-5 text-center font-normal"
                                    >
                                        Total
                                    </th>
                                    <th scope="col" class="py-5">
                                        <span class="sr-only">Remove</span>
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                <CartLine
                                    v-for="line in cart.items"
                                    :key="line.key"
                                    :line="line"
                                />
                            </tbody>
                        </table>
                    </div>

                    <Link
                        :href="href('shop.index')"
                        class="text-icy-purple hover:text-icy-pink mt-9 inline-flex items-center gap-4 text-[16px] font-semibold transition-colors"
                    >
                        <ArrowLeft class="size-3.5" :stroke-width="3" />
                        Continue Shopping
                    </Link>
                </div>

                <OrderSummary :cart="cart">
                    <PillButton
                        :href="href('checkout.index')"
                        size="sm"
                        class="h-12 w-full"
                    >
                        Proceed to checkout
                    </PillButton>
                </OrderSummary>
            </div>
        </div>
    </section>
</template>
