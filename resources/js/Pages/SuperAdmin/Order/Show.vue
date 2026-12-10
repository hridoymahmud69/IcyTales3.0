<script setup>
import AdminPage from '@/Components/Admin/AdminPage.vue';
import DetailItem from '@/Components/Admin/DetailItem.vue';
import StatusBadge from '@/Components/Admin/StatusBadge.vue';
import InputError from '@/Components/InputError.vue';
import { Button } from '@/Components/ui/button';
import {
    Table,
    TableBody,
    TableCell,
    TableHead,
    TableHeader,
    TableRow,
} from '@/Components/ui/table';
import { money } from '@/Composables/money';
import {
    orderStatusTones,
    paymentStatusTones,
} from '@/Composables/orderStatus';
import { Link, useForm } from '@inertiajs/vue3';
import { ArrowLeft, Mail, Phone } from 'lucide-vue-next';

const props = defineProps({
    order: { type: Object, required: true },
    statuses: { type: Object, required: true },
    paymentMethods: { type: Object, default: () => ({}) },
    paymentStatuses: { type: Object, default: () => ({}) },
});

const form = useForm({ status: props.order.status });

const updateStatus = () => {
    form.patch(route('super_admin.orders.status', props.order.id), {
        preserveScroll: true,
    });
};

// Gateway references worth showing (payment_details holds the validation response).
const gatewayFields = {
    bank_tran_id: 'Bank transaction',
    val_id: 'Validation ID',
    card_type: 'Paid with',
    card_no: 'Card / account',
    store_amount: 'Store receives',
    risk_title: 'Risk',
};
</script>

<template>
    <AdminPage
        :title="`Order ${order.number}`"
        :description="`Placed ${order.placed_at}`"
        permission="manage orders"
        width="form"
    >
        <template #actions>
            <StatusBadge
                :tone="orderStatusTones[order.status]"
                class="text-sm"
                >{{ statuses[order.status] ?? order.status }}</StatusBadge
            >
        </template>

        <div class="space-y-8">
            <!-- Status -->
            <form
                class="flex flex-wrap items-end gap-3 rounded-lg border bg-gray-50 p-4 dark:bg-gray-900"
                @submit.prevent="updateStatus"
            >
                <div>
                    <label for="status" class="mb-1 block text-sm font-medium"
                        >Order status</label
                    >
                    <select
                        id="status"
                        v-model="form.status"
                        class="border-input bg-background focus-visible:ring-ring h-10 rounded-md border px-3 text-sm focus-visible:ring-2 focus-visible:outline-hidden"
                    >
                        <option
                            v-for="(label, value) in statuses"
                            :key="value"
                            :value="value"
                        >
                            {{ label }}
                        </option>
                    </select>
                </div>
                <Button
                    type="submit"
                    :disabled="form.processing || form.status === order.status"
                    >Update status</Button
                >
                <p
                    class="flex h-10 items-center text-sm text-gray-600 dark:text-gray-400"
                >
                    The customer ({{ order.email }}) is emailed when the status
                    changes.
                </p>
                <InputError :message="form.errors.status" class="w-full" />
            </form>

            <!-- Items -->
            <section>
                <h3 class="text-lg font-semibold">Items</h3>
                <div class="mt-3 rounded-md border">
                    <Table>
                        <TableHeader>
                            <TableRow>
                                <TableHead class="w-16">Image</TableHead>
                                <TableHead>Product</TableHead>
                                <TableHead class="text-right">Price</TableHead>
                                <TableHead class="text-right">Qty</TableHead>
                                <TableHead class="text-right">Total</TableHead>
                            </TableRow>
                        </TableHeader>
                        <TableBody>
                            <TableRow
                                v-for="item in order.items"
                                :key="item.id"
                            >
                                <TableCell>
                                    <div
                                        class="size-10 overflow-hidden rounded border bg-gray-50"
                                    >
                                        <img
                                            v-if="item.product_image"
                                            :src="item.product_image"
                                            alt=""
                                            class="size-full object-contain p-0.5"
                                        />
                                    </div>
                                </TableCell>
                                <TableCell>
                                    <Link
                                        v-if="item.product_id"
                                        :href="
                                            route(
                                                'super_admin.products.show',
                                                item.product_id,
                                            )
                                        "
                                        class="font-medium hover:underline"
                                        >{{ item.product_name }}</Link
                                    >
                                    <span v-else class="font-medium"
                                        >{{ item.product_name }}
                                        <span class="text-xs text-gray-400"
                                            >(deleted product)</span
                                        ></span
                                    >
                                    <div
                                        v-if="item.color || item.size"
                                        class="text-xs text-gray-500"
                                    >
                                        {{
                                            [
                                                item.color &&
                                                    `Colour: ${item.color}`,
                                                item.size &&
                                                    `Size: ${item.size}`,
                                            ]
                                                .filter(Boolean)
                                                .join(' · ')
                                        }}
                                    </div>
                                </TableCell>
                                <TableCell class="text-right">{{
                                    money(item.unit_price)
                                }}</TableCell>
                                <TableCell class="text-right">{{
                                    item.quantity
                                }}</TableCell>
                                <TableCell class="text-right font-medium">{{
                                    money(item.line_total)
                                }}</TableCell>
                            </TableRow>
                        </TableBody>
                    </Table>
                </div>

                <dl
                    class="mt-4 ml-auto max-w-xs space-y-1.5 text-sm [&>div]:flex [&>div]:justify-between"
                >
                    <div>
                        <dt class="text-gray-500">Subtotal</dt>
                        <dd>{{ money(order.subtotal) }}</dd>
                    </div>
                    <div v-if="Number(order.discount) > 0">
                        <dt class="text-gray-500">
                            Discount
                            <span
                                v-if="order.coupon_code"
                                class="font-mono text-xs"
                                >({{ order.coupon_code }})</span
                            >
                        </dt>
                        <dd>−{{ money(order.discount) }}</dd>
                    </div>
                    <div>
                        <dt class="text-gray-500">Shipping</dt>
                        <dd>{{ money(order.shipping) }}</dd>
                    </div>
                    <div class="border-t pt-1.5 text-base font-semibold">
                        <dt>Total</dt>
                        <dd>{{ money(order.total) }}</dd>
                    </div>
                </dl>
            </section>

            <!-- Customer & delivery -->
            <section class="grid gap-8 sm:grid-cols-2">
                <div>
                    <h3 class="text-lg font-semibold">Customer</h3>
                    <dl class="mt-3 space-y-4">
                        <DetailItem label="Name">{{
                            order.customer
                        }}</DetailItem>
                        <DetailItem label="Email">
                            <a
                                :href="`mailto:${order.email}`"
                                class="inline-flex items-center gap-1 hover:underline"
                                ><Mail class="size-3.5" /> {{ order.email }}</a
                            >
                        </DetailItem>
                        <DetailItem label="Phone">
                            <a
                                :href="`tel:${order.phone}`"
                                class="inline-flex items-center gap-1 hover:underline"
                                ><Phone class="size-3.5" /> {{ order.phone }}</a
                            >
                        </DetailItem>
                        <DetailItem label="Other orders">
                            <Link
                                v-if="order.previous_orders"
                                :href="
                                    route('super_admin.orders.index', {
                                        search: order.email,
                                    })
                                "
                                class="hover:underline"
                                >{{ order.previous_orders }} more from this
                                email</Link
                            >
                            <template v-else>First order</template>
                        </DetailItem>
                    </dl>
                </div>
                <div>
                    <h3 class="text-lg font-semibold">Delivery</h3>
                    <dl class="mt-3 space-y-4">
                        <DetailItem label="Address">
                            <address class="not-italic">
                                {{ order.address }}<br />
                                {{ order.city
                                }}<template v-if="order.state"
                                    >, {{ order.state }}</template
                                >
                                {{ order.postcode }}<br />
                                {{ order.country }}
                            </address>
                        </DetailItem>
                        <DetailItem label="Payment">
                            {{
                                paymentMethods[order.payment_method] ??
                                order.payment_method
                            }}
                            <StatusBadge
                                :tone="paymentStatusTones[order.payment_status]"
                                class="ml-2"
                                >{{
                                    paymentStatuses[order.payment_status] ??
                                    order.payment_status
                                }}</StatusBadge
                            >
                        </DetailItem>
                        <DetailItem
                            v-if="order.transaction_id"
                            label="Transaction ID"
                            ><span class="font-mono text-sm">{{
                                order.transaction_id
                            }}</span></DetailItem
                        >
                        <DetailItem v-if="order.paid_at" label="Paid">{{
                            order.paid_at
                        }}</DetailItem>
                        <template
                            v-for="(label, key) in gatewayFields"
                            :key="key"
                        >
                            <DetailItem
                                v-if="order.payment_details?.[key]"
                                :label="label"
                                >{{ order.payment_details[key] }}</DetailItem
                            >
                        </template>
                        <DetailItem label="Order notes">
                            <p
                                v-if="order.notes"
                                class="whitespace-pre-line"
                                v-text="order.notes"
                            />
                            <template v-else>None</template>
                        </DetailItem>
                    </dl>
                </div>
            </section>

            <p class="border-t pt-4 text-xs text-gray-500">
                Last updated {{ order.updated_at }}
            </p>

            <Button variant="ghost" as-child>
                <Link :href="route('super_admin.orders.index')">
                    <ArrowLeft class="mr-1 size-4" /> Back to orders
                </Link>
            </Button>
        </div>
    </AdminPage>
</template>
