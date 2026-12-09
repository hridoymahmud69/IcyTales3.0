<script setup>
import AdminPage from '@/Components/Admin/AdminPage.vue';
import DeleteButton from '@/Components/Admin/DeleteButton.vue';
import DetailItem from '@/Components/Admin/DetailItem.vue';
import EmptyRow from '@/Components/Admin/EmptyRow.vue';
import StatusBadge from '@/Components/Admin/StatusBadge.vue';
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
import { Link } from '@inertiajs/vue3';
import { ArrowLeft, Pencil } from 'lucide-vue-next';

defineProps({
    coupon: { type: Object, required: true },
    recentOrders: { type: Array, required: true },
});

const tones = {
    active: 'green',
    scheduled: 'blue',
    expired: 'amber',
    used_up: 'amber',
    inactive: 'gray',
};
const statusLabel = (status) =>
    (status.charAt(0).toUpperCase() + status.slice(1)).replace('_', ' ');
</script>

<template>
    <AdminPage :title="coupon.code" permission="manage catalogue" width="form">
        <template #actions>
            <Button as-child>
                <Link :href="route('super_admin.coupons.edit', coupon.id)">
                    <Pencil class="mr-1 size-4" /> Edit
                </Link>
            </Button>
            <DeleteButton
                :url="route('super_admin.coupons.destroy', coupon.id)"
                :label="coupon.code"
                message="Orders that used it keep their discount. To stop new uses but keep the code, switch it to inactive."
            />
        </template>

        <div class="space-y-8">
            <dl class="grid gap-6 sm:grid-cols-3">
                <DetailItem label="Status">
                    <StatusBadge :tone="tones[coupon.status]">{{
                        statusLabel(coupon.status)
                    }}</StatusBadge>
                </DetailItem>
                <DetailItem label="Discount">{{ coupon.label }}</DetailItem>
                <DetailItem label="Minimum subtotal">{{
                    coupon.min_subtotal ? money(coupon.min_subtotal) : 'None'
                }}</DetailItem>
                <DetailItem label="Starts">{{
                    coupon.starts_at ?? 'Right away'
                }}</DetailItem>
                <DetailItem label="Ends">{{
                    coupon.expires_at ?? 'Never'
                }}</DetailItem>
                <DetailItem label="Created">{{ coupon.created_at }}</DetailItem>
                <DetailItem label="Times used">
                    {{ coupon.uses }}
                    <template v-if="coupon.max_uses">
                        of {{ coupon.max_uses }}</template
                    >
                </DetailItem>
                <DetailItem label="Per customer">{{
                    coupon.once_per_customer ? 'Once per email' : 'No limit'
                }}</DetailItem>
                <DetailItem label="Total discount given">{{
                    money(coupon.total_discount)
                }}</DetailItem>
            </dl>

            <section>
                <h3 class="text-lg font-semibold">
                    Recent orders with this code
                </h3>
                <div class="mt-3 rounded-md border">
                    <Table>
                        <TableHeader>
                            <TableRow>
                                <TableHead>Order</TableHead>
                                <TableHead>Customer</TableHead>
                                <TableHead>Placed</TableHead>
                                <TableHead>Discount</TableHead>
                                <TableHead>Total</TableHead>
                            </TableRow>
                        </TableHeader>
                        <TableBody>
                            <TableRow
                                v-for="order in recentOrders"
                                :key="order.id"
                            >
                                <TableCell class="font-mono">{{
                                    order.number
                                }}</TableCell>
                                <TableCell>{{ order.customer }}</TableCell>
                                <TableCell>{{ order.placed_at }}</TableCell>
                                <TableCell>{{
                                    money(order.discount)
                                }}</TableCell>
                                <TableCell>{{ money(order.total) }}</TableCell>
                            </TableRow>
                            <EmptyRow
                                v-if="recentOrders.length === 0"
                                :colspan="5"
                                text="No orders have used this code yet."
                            />
                        </TableBody>
                    </Table>
                </div>
            </section>

            <Button variant="ghost" as-child>
                <Link :href="route('super_admin.coupons.index')">
                    <ArrowLeft class="mr-1 size-4" /> Back to coupons
                </Link>
            </Button>
        </div>
    </AdminPage>
</template>
