<script setup>
import AdminPage from '@/Components/Admin/AdminPage.vue';
import EmptyRow from '@/Components/Admin/EmptyRow.vue';
import RowActions from '@/Components/Admin/RowActions.vue';
import SortableHead from '@/Components/Admin/SortableHead.vue';
import StatusBadge from '@/Components/Admin/StatusBadge.vue';
import Pagination from '@/Components/Pagination.vue';
import SearchInput from '@/Components/SearchInput.vue';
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
import useSearchAndSort from '@/Composables/useSearchAndSort';
import { Link } from '@inertiajs/vue3';
import { computed, reactive } from 'vue';

const props = defineProps({
    orders: { type: Object, required: true },
    filters: { type: Object, required: true },
    summary: { type: Object, required: true },
    statuses: { type: Object, required: true },
    paymentStatuses: { type: Object, default: () => ({}) },
});

const extra = reactive({
    status: props.filters.status ?? '',
    from: props.filters.from ?? '',
    to: props.filters.to ?? '',
});

const {
    search,
    sort_by,
    sort_type,
    per_page,
    updateSearch,
    updateSort,
    updatePerPage,
    applyFilters,
} = useSearchAndSort(route('super_admin.orders.index'), extra);

const filtered = computed(
    () => !!(props.filters.search || extra.status || extra.from || extra.to),
);

const clearFilters = () => {
    search.value = '';
    Object.assign(extra, { status: '', from: '', to: '' });
    applyFilters();
};

const fieldClass =
    'border-input bg-background h-10 rounded-md border px-3 text-sm focus-visible:ring-ring focus-visible:ring-2 focus-visible:outline-hidden';
</script>

<template>
    <AdminPage
        title="Orders"
        description="Orders placed through the storefront checkout."
        permission="manage orders"
    >
        <SearchInput
            v-model="search"
            :per-page="per_page"
            search-text="Search order number, name or email"
            @update:model-value="updateSearch"
            @update-per-page="updatePerPage"
        />

        <div class="flex flex-wrap items-end gap-3 pb-4">
            <div>
                <label
                    for="filter-status"
                    class="mb-1 block text-xs text-gray-500"
                    >Status</label
                >
                <select
                    id="filter-status"
                    v-model="extra.status"
                    :class="fieldClass"
                    @change="applyFilters"
                >
                    <option value="">Any status</option>
                    <option
                        v-for="(label, value) in statuses"
                        :key="value"
                        :value="value"
                    >
                        {{ label }}
                    </option>
                </select>
            </div>
            <div>
                <label
                    for="filter-from"
                    class="mb-1 block text-xs text-gray-500"
                    >From</label
                >
                <input
                    id="filter-from"
                    v-model="extra.from"
                    type="date"
                    :class="fieldClass"
                    @change="applyFilters"
                />
            </div>
            <div>
                <label for="filter-to" class="mb-1 block text-xs text-gray-500"
                    >To</label
                >
                <input
                    id="filter-to"
                    v-model="extra.to"
                    type="date"
                    :class="fieldClass"
                    @change="applyFilters"
                />
            </div>
            <Button
                v-if="filtered"
                type="button"
                variant="ghost"
                @click="clearFilters"
                >Clear filters</Button
            >
            <p class="ml-auto text-sm text-gray-600" aria-live="polite">
                {{ summary.count }} order{{ summary.count === 1 ? '' : 's' }}
                ·
                <span class="font-medium text-gray-900 dark:text-white">{{
                    money(summary.revenue)
                }}</span>
                revenue
                <span class="text-xs text-gray-400">(excl. cancelled)</span>
            </p>
        </div>

        <div class="rounded-md border">
            <Table>
                <TableHeader>
                    <TableRow>
                        <SortableHead
                            label="Order"
                            column="number"
                            :sort-by="sort_by"
                            :sort-type="sort_type"
                            @sort="updateSort"
                        />
                        <TableHead>Customer</TableHead>
                        <SortableHead
                            label="Placed"
                            column="created_at"
                            :sort-by="sort_by"
                            :sort-type="sort_type"
                            @sort="updateSort"
                        />
                        <TableHead>Items</TableHead>
                        <SortableHead
                            label="Total"
                            column="total"
                            :sort-by="sort_by"
                            :sort-type="sort_type"
                            @sort="updateSort"
                        />
                        <TableHead>Status</TableHead>
                        <TableHead>Payment</TableHead>
                        <TableHead class="w-16"
                            ><span class="sr-only">Actions</span></TableHead
                        >
                    </TableRow>
                </TableHeader>
                <TableBody>
                    <TableRow v-for="order in orders.data" :key="order.id">
                        <TableCell class="font-mono font-medium">
                            <Link
                                :href="
                                    route('super_admin.orders.show', order.id)
                                "
                                class="hover:underline"
                                >{{ order.number }}</Link
                            >
                        </TableCell>
                        <TableCell>
                            <div class="font-medium">{{ order.customer }}</div>
                            <div class="text-xs text-gray-500">
                                {{ order.email }}
                            </div>
                        </TableCell>
                        <TableCell class="whitespace-nowrap text-gray-600">{{
                            order.placed_at
                        }}</TableCell>
                        <TableCell>{{ order.items_count }}</TableCell>
                        <TableCell class="font-medium">{{
                            money(order.total)
                        }}</TableCell>
                        <TableCell>
                            <StatusBadge
                                :tone="orderStatusTones[order.status]"
                                >{{
                                    statuses[order.status] ?? order.status
                                }}</StatusBadge
                            >
                        </TableCell>
                        <TableCell>
                            <StatusBadge
                                :tone="paymentStatusTones[order.payment_status]"
                                >{{
                                    paymentStatuses[order.payment_status] ??
                                    order.payment_status
                                }}</StatusBadge
                            >
                        </TableCell>
                        <TableCell>
                            <RowActions
                                :label="order.number"
                                :view-url="
                                    route('super_admin.orders.show', order.id)
                                "
                            />
                        </TableCell>
                    </TableRow>
                    <EmptyRow
                        v-if="orders.data.length === 0"
                        :colspan="8"
                        :text="
                            filtered
                                ? 'No orders match these filters.'
                                : 'No orders yet.'
                        "
                    />
                </TableBody>
            </Table>
        </div>

        <div class="flex justify-end py-4">
            <Pagination :links="orders.links" />
        </div>
    </AdminPage>
</template>
