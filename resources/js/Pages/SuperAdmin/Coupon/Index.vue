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
import useSearchAndSort from '@/Composables/useSearchAndSort';
import { Link } from '@inertiajs/vue3';
import { Plus } from 'lucide-vue-next';

defineProps({
    coupons: { type: Object, required: true },
    filters: { type: Object, required: true },
});

const {
    search,
    sort_by,
    sort_type,
    per_page,
    updateSearch,
    updateSort,
    updatePerPage,
} = useSearchAndSort(route('super_admin.coupons.index'));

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
    <AdminPage
        title="Coupons"
        description="Discount codes shoppers can apply in the cart."
        permission="manage catalogue"
    >
        <template #actions>
            <Button as-child>
                <Link :href="route('super_admin.coupons.create')">
                    <Plus class="mr-1 size-4" /> Add coupon
                </Link>
            </Button>
        </template>

        <SearchInput
            v-model="search"
            :per-page="per_page"
            search-text="Search codes"
            @update:model-value="updateSearch"
            @update-per-page="updatePerPage"
        />

        <div class="rounded-md border">
            <Table>
                <TableHeader>
                    <TableRow>
                        <SortableHead
                            label="Code"
                            column="code"
                            :sort-by="sort_by"
                            :sort-type="sort_type"
                            @sort="updateSort"
                        />
                        <SortableHead
                            label="Discount"
                            column="value"
                            :sort-by="sort_by"
                            :sort-type="sort_type"
                            @sort="updateSort"
                        />
                        <TableHead>Minimum</TableHead>
                        <TableHead>Valid</TableHead>
                        <TableHead>Status</TableHead>
                        <SortableHead
                            label="Uses"
                            column="uses"
                            :sort-by="sort_by"
                            :sort-type="sort_type"
                            @sort="updateSort"
                        />
                        <TableHead class="w-16"
                            ><span class="sr-only">Actions</span></TableHead
                        >
                    </TableRow>
                </TableHeader>
                <TableBody>
                    <TableRow v-for="coupon in coupons.data" :key="coupon.id">
                        <TableCell class="font-mono font-medium">
                            <Link
                                :href="
                                    route('super_admin.coupons.show', coupon.id)
                                "
                                class="hover:underline"
                                >{{ coupon.code }}</Link
                            >
                        </TableCell>
                        <TableCell>{{ coupon.label }}</TableCell>
                        <TableCell>{{
                            coupon.min_subtotal
                                ? money(coupon.min_subtotal)
                                : '—'
                        }}</TableCell>
                        <TableCell class="text-sm text-gray-600">
                            <template
                                v-if="coupon.starts_at || coupon.expires_at"
                            >
                                {{ coupon.starts_at ?? 'Now' }} –
                                {{ coupon.expires_at ?? 'no end' }}
                            </template>
                            <template v-else>Always</template>
                        </TableCell>
                        <TableCell>
                            <StatusBadge :tone="tones[coupon.status]">{{
                                statusLabel(coupon.status)
                            }}</StatusBadge>
                        </TableCell>
                        <TableCell
                            >{{ coupon.uses
                            }}<template v-if="coupon.max_uses">
                                / {{ coupon.max_uses }}</template
                            ></TableCell
                        >
                        <TableCell>
                            <RowActions
                                :view-url="
                                    route('super_admin.coupons.show', coupon.id)
                                "
                                :label="coupon.code"
                                :edit-url="
                                    route('super_admin.coupons.edit', coupon.id)
                                "
                                :delete-url="
                                    route(
                                        'super_admin.coupons.destroy',
                                        coupon.id,
                                    )
                                "
                                delete-message="Orders that used it keep their discount. To stop new uses but keep the code, switch it to inactive."
                            />
                        </TableCell>
                    </TableRow>
                    <EmptyRow v-if="coupons.data.length === 0" :colspan="7" />
                </TableBody>
            </Table>
        </div>

        <div class="flex justify-end py-4">
            <Pagination :links="coupons.links" />
        </div>
    </AdminPage>
</template>
