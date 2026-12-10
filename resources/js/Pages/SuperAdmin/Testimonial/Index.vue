<script setup>
import AdminPage from '@/Components/Admin/AdminPage.vue';
import EmptyRow from '@/Components/Admin/EmptyRow.vue';
import RowActions from '@/Components/Admin/RowActions.vue';
import SortableHead from '@/Components/Admin/SortableHead.vue';
import SortButtons from '@/Components/Admin/SortButtons.vue';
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
import { Link } from '@inertiajs/vue3';
import { Plus } from 'lucide-vue-next';

const props = defineProps({
    testimonials: { type: Object, required: true },
    filters: { type: Object, required: true },
    reorderable: { type: Boolean, default: false },
    lastPosition: { type: Number, default: 0 },
});

const {
    search,
    sort_by,
    sort_type,
    per_page,
    updateSearch,
    updateSort,
    updatePerPage,
} = useSearchAndSort(route('super_admin.testimonials.index'));

const isFirst = (index) => props.testimonials.current_page === 1 && index === 0;
const isLast = (item) => item.sort_order >= props.lastPosition;

const placements = (item) =>
    [item.show_on_home && 'Home', item.show_on_reviews && 'Reviews']
        .filter(Boolean)
        .join(', ') || '—';
</script>

<template>
    <AdminPage
        title="Testimonials"
        description="Customer quotes for the home page slider and the Reviews page, in display order."
        permission="manage content"
    >
        <template #actions>
            <Button as-child>
                <Link :href="route('super_admin.testimonials.create')">
                    <Plus class="mr-1 size-4" /> Add testimonial
                </Link>
            </Button>
        </template>

        <SearchInput
            v-model="search"
            :per-page="per_page"
            search-text="Search name or quote"
            @update:model-value="updateSearch"
            @update-per-page="updatePerPage"
        />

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
                        <TableHead>Quote</TableHead>
                        <SortableHead
                            label="Rating"
                            column="rating"
                            :sort-by="sort_by"
                            :sort-type="sort_type"
                            @sort="updateSort"
                        />
                        <TableHead>Shown on</TableHead>
                        <TableHead>Status</TableHead>
                        <TableHead class="w-24">Order</TableHead>
                        <TableHead class="w-16"
                            ><span class="sr-only">Actions</span></TableHead
                        >
                    </TableRow>
                </TableHeader>
                <TableBody>
                    <TableRow
                        v-for="(item, index) in testimonials.data"
                        :key="item.id"
                    >
                        <TableCell class="font-medium">
                            <div class="flex items-center gap-3">
                                <img
                                    v-if="item.avatar"
                                    :src="item.avatar"
                                    alt=""
                                    class="size-9 rounded-full object-cover"
                                />
                                <Link
                                    :href="
                                        route(
                                            'super_admin.testimonials.show',
                                            item.id,
                                        )
                                    "
                                    class="hover:underline"
                                    >{{ item.name }}</Link
                                >
                            </div>
                        </TableCell>
                        <TableCell class="max-w-sm truncate text-gray-600">{{
                            item.quote
                        }}</TableCell>
                        <TableCell>{{ item.rating }} / 5</TableCell>
                        <TableCell>{{ placements(item) }}</TableCell>
                        <TableCell>
                            <StatusBadge
                                :tone="item.is_active ? 'green' : 'gray'"
                            >
                                {{ item.is_active ? 'Active' : 'Hidden' }}
                            </StatusBadge>
                        </TableCell>
                        <TableCell>
                            <SortButtons
                                v-if="reorderable"
                                :url="
                                    route(
                                        'super_admin.testimonials.reorder',
                                        item.id,
                                    )
                                "
                                :label="item.name"
                                :first="isFirst(index)"
                                :last="isLast(item)"
                            />
                            <span v-else class="text-gray-500">{{
                                item.sort_order
                            }}</span>
                        </TableCell>
                        <TableCell>
                            <RowActions
                                :label="item.name"
                                :view-url="
                                    route(
                                        'super_admin.testimonials.show',
                                        item.id,
                                    )
                                "
                                :edit-url="
                                    route(
                                        'super_admin.testimonials.edit',
                                        item.id,
                                    )
                                "
                                :delete-url="
                                    route(
                                        'super_admin.testimonials.destroy',
                                        item.id,
                                    )
                                "
                            />
                        </TableCell>
                    </TableRow>
                    <EmptyRow
                        v-if="testimonials.data.length === 0"
                        :colspan="7"
                    />
                </TableBody>
            </Table>
        </div>

        <div class="flex justify-end py-4">
            <Pagination :links="testimonials.links" />
        </div>
    </AdminPage>
</template>
