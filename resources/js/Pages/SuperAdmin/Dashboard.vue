<script setup>
import AdminPage from '@/Components/Admin/AdminPage.vue';
import EmptyRow from '@/Components/Admin/EmptyRow.vue';
import StatCard from '@/Components/Admin/StatCard.vue';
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
import { orderStatusTones } from '@/Composables/orderStatus';
import { Link, usePage } from '@inertiajs/vue3';
import {
    Clock,
    DollarSign,
    Inbox,
    Mail,
    ShoppingBag,
    TrendingUp,
} from 'lucide-vue-next';

defineProps({
    // Null when the admin may not see that area.
    sales: { type: Object, default: null },
    customers: { type: Object, default: null },
    statuses: { type: Object, required: true },
});

const page = usePage();
const firstName = (page.props.auth.user?.name ?? '').split(' ')[0];
</script>

<template>
    <AdminPage
        title="Dashboard"
        :description="`Welcome back${firstName ? `, ${firstName}` : ''}. Here is the shop at a glance.`"
    >
        <div class="space-y-8">
            <div
                v-if="sales || customers"
                class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3"
            >
                <template v-if="sales">
                    <StatCard
                        label="Orders today"
                        :value="sales.orders_today"
                        :icon="ShoppingBag"
                        :href="route('super_admin.orders.index')"
                    />
                    <StatCard
                        label="Orders this month"
                        :value="sales.orders_month"
                        :icon="TrendingUp"
                        :href="route('super_admin.orders.index')"
                    />
                    <StatCard
                        label="Revenue this month"
                        :value="money(sales.revenue_month)"
                        hint="Excludes cancelled orders"
                        :icon="DollarSign"
                    />
                    <StatCard
                        label="Waiting to be processed"
                        :value="sales.pending"
                        hint="Orders with status Pending"
                        :icon="Clock"
                        :href="
                            route('super_admin.orders.index', {
                                status: 'pending',
                            })
                        "
                    />
                </template>
                <template v-if="customers">
                    <StatCard
                        label="Unread messages"
                        :value="customers.unread_messages"
                        :icon="Inbox"
                        :href="
                            route('super_admin.messages.index', {
                                state: 'unread',
                            })
                        "
                    />
                    <StatCard
                        label="Newsletter subscribers"
                        :value="customers.subscribers"
                        :hint="`${customers.subscribers_month} new this month`"
                        :icon="Mail"
                        :href="route('super_admin.subscribers.index')"
                    />
                </template>
            </div>

            <section v-if="sales">
                <div class="flex items-center justify-between">
                    <h3 class="text-lg font-semibold">Latest orders</h3>
                    <Button variant="outline" size="sm" as-child>
                        <Link :href="route('super_admin.orders.index')"
                            >All orders</Link
                        >
                    </Button>
                </div>
                <div class="mt-3 rounded-md border">
                    <Table>
                        <TableHeader>
                            <TableRow>
                                <TableHead>Order</TableHead>
                                <TableHead>Customer</TableHead>
                                <TableHead>Placed</TableHead>
                                <TableHead>Status</TableHead>
                                <TableHead class="text-right">Total</TableHead>
                            </TableRow>
                        </TableHeader>
                        <TableBody>
                            <TableRow
                                v-for="order in sales.latest"
                                :key="order.id"
                            >
                                <TableCell class="font-mono font-medium">
                                    <Link
                                        :href="
                                            route(
                                                'super_admin.orders.show',
                                                order.id,
                                            )
                                        "
                                        class="hover:underline"
                                        >{{ order.number }}</Link
                                    >
                                </TableCell>
                                <TableCell>{{ order.customer }}</TableCell>
                                <TableCell class="text-gray-600">{{
                                    order.placed_at
                                }}</TableCell>
                                <TableCell>
                                    <StatusBadge
                                        :tone="orderStatusTones[order.status]"
                                        >{{
                                            statuses[order.status] ??
                                            order.status
                                        }}</StatusBadge
                                    >
                                </TableCell>
                                <TableCell class="text-right font-medium">{{
                                    money(order.total)
                                }}</TableCell>
                            </TableRow>
                            <EmptyRow
                                v-if="sales.latest.length === 0"
                                :colspan="5"
                                text="No orders yet."
                            />
                        </TableBody>
                    </Table>
                </div>
            </section>

            <p
                v-if="!sales && !customers"
                class="text-sm text-gray-600 dark:text-gray-400"
            >
                Use the menu to get started.
            </p>
        </div>
    </AdminPage>
</template>
