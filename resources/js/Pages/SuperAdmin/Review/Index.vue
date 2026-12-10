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
import useSearchAndSort from '@/Composables/useSearchAndSort';
import { Link, router } from '@inertiajs/vue3';
import { Check, X } from 'lucide-vue-next';
import { reactive } from 'vue';

const props = defineProps({
    reviews: { type: Object, required: true },
    filters: { type: Object, required: true },
    // { pending: n, approved: n, rejected: n }
    counts: { type: Object, required: true },
});

const extra = reactive({ status: props.filters.status ?? 'pending' });

const {
    search,
    sort_by,
    sort_type,
    per_page,
    updateSearch,
    updateSort,
    updatePerPage,
    applyFilters,
} = useSearchAndSort(route('super_admin.reviews.index'), extra);

const tabs = [
    { value: 'pending', label: 'Pending' },
    { value: 'approved', label: 'Approved' },
    { value: 'rejected', label: 'Rejected' },
    { value: 'all', label: 'All' },
];

const pick = (value) => {
    extra.status = value;
    applyFilters();
};

const tone = { pending: 'amber', approved: 'green', rejected: 'red' };

const moderate = (review, status) =>
    router.patch(
        route('super_admin.reviews.status', review.id),
        { status },
        { preserveScroll: true },
    );
</script>

<template>
    <AdminPage
        title="Reviews"
        :description="
            counts.pending
                ? `${counts.pending} review${counts.pending === 1 ? '' : 's'} waiting for approval. Only approved reviews appear on the shop and count towards the rating.`
                : 'Customer reviews from product pages. Nothing is waiting for approval.'
        "
        permission="manage customers"
    >
        <SearchInput
            v-model="search"
            :per-page="per_page"
            search-text="Search name, email, review or product"
            @update:model-value="updateSearch"
            @update-per-page="updatePerPage"
        />

        <div
            class="mb-4 inline-flex rounded-md border p-1"
            role="group"
            aria-label="Show reviews"
        >
            <button
                v-for="tab in tabs"
                :key="tab.value"
                type="button"
                class="rounded px-3 py-1.5 text-sm font-medium"
                :class="
                    extra.status === tab.value
                        ? 'bg-gray-900 text-white dark:bg-white dark:text-gray-900'
                        : 'text-gray-600 hover:bg-gray-100 dark:hover:bg-gray-700'
                "
                :aria-pressed="extra.status === tab.value"
                @click="pick(tab.value)"
            >
                {{ tab.label }}
                <span v-if="counts[tab.value]" class="ml-1 opacity-70">{{
                    counts[tab.value]
                }}</span>
            </button>
        </div>

        <div class="rounded-md border">
            <Table>
                <TableHeader>
                    <TableRow>
                        <SortableHead
                            label="Customer"
                            column="name"
                            :sort-by="sort_by"
                            :sort-type="sort_type"
                            @sort="updateSort"
                        />
                        <TableHead>Product</TableHead>
                        <SortableHead
                            label="Rating"
                            column="rating"
                            :sort-by="sort_by"
                            :sort-type="sort_type"
                            @sort="updateSort"
                        />
                        <TableHead>Review</TableHead>
                        <TableHead>Status</TableHead>
                        <SortableHead
                            label="Received"
                            column="created_at"
                            :sort-by="sort_by"
                            :sort-type="sort_type"
                            @sort="updateSort"
                        />
                        <TableHead class="w-40"
                            ><span class="sr-only">Actions</span></TableHead
                        >
                    </TableRow>
                </TableHeader>
                <TableBody>
                    <TableRow v-for="review in reviews.data" :key="review.id">
                        <TableCell class="font-medium">
                            <Link
                                :href="
                                    route('super_admin.reviews.show', review.id)
                                "
                                class="hover:underline"
                                >{{ review.name }}</Link
                            >
                            <p class="text-xs font-normal text-gray-500">
                                {{ review.email }}
                            </p>
                        </TableCell>
                        <TableCell>
                            <Link
                                v-if="review.product"
                                :href="
                                    route(
                                        'super_admin.products.show',
                                        review.product.id,
                                    )
                                "
                                class="hover:underline"
                                >{{ review.product.name }}</Link
                            >
                        </TableCell>
                        <TableCell>{{ review.rating }} / 5</TableCell>
                        <TableCell class="max-w-xs truncate text-gray-600">{{
                            review.excerpt
                        }}</TableCell>
                        <TableCell>
                            <StatusBadge :tone="tone[review.status]">
                                {{ review.status }}
                            </StatusBadge>
                        </TableCell>
                        <TableCell class="whitespace-nowrap text-gray-600">{{
                            review.created_at
                        }}</TableCell>
                        <TableCell>
                            <div class="flex items-center justify-end gap-1">
                                <Button
                                    v-if="review.status !== 'approved'"
                                    type="button"
                                    variant="ghost"
                                    size="icon"
                                    :aria-label="`Approve review by ${review.name}`"
                                    title="Approve"
                                    @click="moderate(review, 'approved')"
                                >
                                    <Check class="size-4 text-green-600" />
                                </Button>
                                <Button
                                    v-if="review.status !== 'rejected'"
                                    type="button"
                                    variant="ghost"
                                    size="icon"
                                    :aria-label="`Reject review by ${review.name}`"
                                    title="Reject"
                                    @click="moderate(review, 'rejected')"
                                >
                                    <X class="size-4 text-red-600" />
                                </Button>
                                <RowActions
                                    :label="`review by ${review.name}`"
                                    :view-url="
                                        route(
                                            'super_admin.reviews.show',
                                            review.id,
                                        )
                                    "
                                    :delete-url="
                                        route(
                                            'super_admin.reviews.destroy',
                                            review.id,
                                        )
                                    "
                                />
                            </div>
                        </TableCell>
                    </TableRow>
                    <EmptyRow v-if="reviews.data.length === 0" :colspan="7" />
                </TableBody>
            </Table>
        </div>

        <div class="flex justify-end py-4">
            <Pagination :links="reviews.links" />
        </div>
    </AdminPage>
</template>
