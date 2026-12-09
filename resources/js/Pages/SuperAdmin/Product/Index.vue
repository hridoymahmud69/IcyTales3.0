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
import { DropdownMenuItem } from '@/Components/ui/dropdown-menu';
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
import { ExternalLink, Plus } from 'lucide-vue-next';
import { reactive } from 'vue';

const props = defineProps({
    products: { type: Object, required: true },
    filters: { type: Object, required: true },
    categories: { type: Array, required: true },
    reorderable: { type: Boolean, default: false },
    lastPosition: { type: Number, default: 0 },
});

const extra = reactive({
    category: props.filters.category ?? '',
    status: props.filters.status ?? '',
    on_offer: props.filters.on_offer ? 1 : '',
    featured: props.filters.featured ? 1 : '',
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
} = useSearchAndSort(route('super_admin.products.index'), extra);

const toggle = (key) => {
    extra[key] = extra[key] ? '' : 1;
    applyFilters();
};

const isFirst = (index) => props.products.current_page === 1 && index === 0;
const isLast = (product) => product.sort_order >= props.lastPosition;

const selectClass =
    'border-input bg-background h-10 rounded-md border px-3 text-sm focus-visible:ring-ring focus-visible:ring-2 focus-visible:outline-hidden';
</script>

<template>
    <AdminPage
        title="Products"
        description="Everything in the shop. Inactive products are hidden from the storefront."
        permission="manage catalogue"
    >
        <template #actions>
            <Button as-child>
                <Link :href="route('super_admin.products.create')">
                    <Plus class="mr-1 size-4" /> Add product
                </Link>
            </Button>
        </template>

        <SearchInput
            v-model="search"
            :per-page="per_page"
            search-text="Search products"
            @update:model-value="updateSearch"
            @update-per-page="updatePerPage"
        />

        <div class="flex flex-wrap items-center gap-3 pb-4">
            <label class="sr-only" for="filter-category">Category</label>
            <select
                id="filter-category"
                v-model="extra.category"
                :class="selectClass"
                @change="applyFilters"
            >
                <option value="">All categories</option>
                <option value="none">Uncategorised</option>
                <option
                    v-for="category in categories"
                    :key="category.id"
                    :value="String(category.id)"
                >
                    {{ category.name }}
                </option>
            </select>
            <label class="sr-only" for="filter-status">Status</label>
            <select
                id="filter-status"
                v-model="extra.status"
                :class="selectClass"
                @change="applyFilters"
            >
                <option value="">Any status</option>
                <option value="active">Active</option>
                <option value="inactive">Inactive</option>
            </select>
            <Button
                type="button"
                size="sm"
                :variant="extra.on_offer ? 'default' : 'outline'"
                :aria-pressed="!!extra.on_offer"
                @click="toggle('on_offer')"
                >On offer</Button
            >
            <Button
                type="button"
                size="sm"
                :variant="extra.featured ? 'default' : 'outline'"
                :aria-pressed="!!extra.featured"
                @click="toggle('featured')"
                >Featured</Button
            >
        </div>

        <div class="rounded-md border">
            <Table>
                <TableHeader>
                    <TableRow>
                        <TableHead class="w-20">Image</TableHead>
                        <SortableHead
                            label="Name"
                            column="name"
                            :sort-by="sort_by"
                            :sort-type="sort_type"
                            @sort="updateSort"
                        />
                        <TableHead>Category</TableHead>
                        <SortableHead
                            label="Price"
                            column="price"
                            :sort-by="sort_by"
                            :sort-type="sort_type"
                            @sort="updateSort"
                        />
                        <TableHead>Status</TableHead>
                        <TableHead class="w-24">Order</TableHead>
                        <TableHead class="w-16"
                            ><span class="sr-only">Actions</span></TableHead
                        >
                    </TableRow>
                </TableHeader>
                <TableBody>
                    <TableRow
                        v-for="(product, index) in products.data"
                        :key="product.id"
                    >
                        <TableCell>
                            <div
                                class="flex size-12 items-center justify-center overflow-hidden rounded-md border"
                                :style="{
                                    backgroundColor:
                                        product.card_color ?? undefined,
                                }"
                            >
                                <img
                                    v-if="product.image"
                                    :src="product.image"
                                    alt=""
                                    class="size-full object-contain p-1"
                                />
                            </div>
                        </TableCell>
                        <TableCell class="font-medium">
                            <Link
                                :href="
                                    route(
                                        'super_admin.products.show',
                                        product.id,
                                    )
                                "
                                class="hover:underline"
                                >{{ product.name }}</Link
                            >
                        </TableCell>
                        <TableCell class="text-gray-600">
                            {{ product.category?.name ?? '—' }}
                        </TableCell>
                        <TableCell class="whitespace-nowrap">
                            {{ money(product.price) }}
                            <span
                                v-if="product.compare_at_price"
                                class="ml-1 text-xs text-gray-400 line-through"
                                >{{ money(product.compare_at_price) }}</span
                            >
                        </TableCell>
                        <TableCell>
                            <div class="flex flex-wrap gap-1">
                                <StatusBadge
                                    :tone="product.is_active ? 'green' : 'gray'"
                                >
                                    {{
                                        product.is_active
                                            ? 'Active'
                                            : 'Inactive'
                                    }}
                                </StatusBadge>
                                <StatusBadge
                                    v-if="product.is_featured"
                                    tone="purple"
                                    >Featured</StatusBadge
                                >
                                <StatusBadge
                                    v-if="product.is_best_seller"
                                    tone="blue"
                                    >Best seller</StatusBadge
                                >
                                <StatusBadge
                                    v-if="product.compare_at_price"
                                    tone="amber"
                                    >On offer</StatusBadge
                                >
                            </div>
                        </TableCell>
                        <TableCell>
                            <SortButtons
                                v-if="reorderable"
                                :url="
                                    route(
                                        'super_admin.products.reorder',
                                        product.id,
                                    )
                                "
                                :label="product.name"
                                :first="isFirst(index)"
                                :last="isLast(product)"
                            />
                            <span v-else class="text-gray-500">{{
                                product.sort_order
                            }}</span>
                        </TableCell>
                        <TableCell>
                            <RowActions
                                :view-url="
                                    route(
                                        'super_admin.products.show',
                                        product.id,
                                    )
                                "
                                :label="product.name"
                                :edit-url="
                                    route(
                                        'super_admin.products.edit',
                                        product.id,
                                    )
                                "
                                :delete-url="
                                    route(
                                        'super_admin.products.destroy',
                                        product.id,
                                    )
                                "
                                delete-message="Past orders keep their copy of the name and price. To hide it from the shop instead, switch it to inactive."
                            >
                                <DropdownMenuItem
                                    v-if="product.is_active"
                                    as-child
                                >
                                    <a
                                        :href="route('shop.show', product.slug)"
                                        target="_blank"
                                        rel="noopener"
                                        class="w-full cursor-pointer"
                                    >
                                        <ExternalLink class="mr-2 size-4" />
                                        View in shop
                                    </a>
                                </DropdownMenuItem>
                            </RowActions>
                        </TableCell>
                    </TableRow>
                    <EmptyRow v-if="products.data.length === 0" :colspan="7" />
                </TableBody>
            </Table>
        </div>

        <div class="flex justify-end py-4">
            <Pagination :links="products.links" />
        </div>
    </AdminPage>
</template>
