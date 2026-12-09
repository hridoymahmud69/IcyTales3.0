<script setup>
import AdminPage from '@/Components/Admin/AdminPage.vue';
import EmptyRow from '@/Components/Admin/EmptyRow.vue';
import RowActions from '@/Components/Admin/RowActions.vue';
import SortableHead from '@/Components/Admin/SortableHead.vue';
import SortButtons from '@/Components/Admin/SortButtons.vue';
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
import { ImageOff, Plus } from 'lucide-vue-next';

const props = defineProps({
    categories: { type: Object, required: true },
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
} = useSearchAndSort(route('super_admin.categories.index'));

const isFirst = (index) => props.categories.current_page === 1 && index === 0;
const isLast = (category) => category.sort_order >= props.lastPosition;
</script>

<template>
    <AdminPage
        title="Categories"
        description="Shop categories, in the order the storefront shows them."
        permission="manage catalogue"
    >
        <template #actions>
            <Button as-child>
                <Link :href="route('super_admin.categories.create')">
                    <Plus class="mr-1 size-4" /> Add category
                </Link>
            </Button>
        </template>

        <SearchInput
            v-model="search"
            :per-page="per_page"
            search-text="Search categories"
            @update:model-value="updateSearch"
            @update-per-page="updatePerPage"
        />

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
                        <TableHead>Slug</TableHead>
                        <SortableHead
                            label="Products"
                            column="products_count"
                            :sort-by="sort_by"
                            :sort-type="sort_type"
                            @sort="updateSort"
                        />
                        <TableHead class="w-24">Order</TableHead>
                        <TableHead class="w-16"
                            ><span class="sr-only">Actions</span></TableHead
                        >
                    </TableRow>
                </TableHeader>
                <TableBody>
                    <TableRow
                        v-for="(category, index) in categories.data"
                        :key="category.id"
                    >
                        <TableCell>
                            <div
                                class="flex size-12 items-center justify-center overflow-hidden rounded-md border bg-gray-50"
                            >
                                <img
                                    v-if="category.image"
                                    :src="category.image"
                                    alt=""
                                    class="size-full object-contain"
                                />
                                <ImageOff v-else class="size-4 text-gray-400" />
                            </div>
                        </TableCell>
                        <TableCell class="font-medium">
                            <Link
                                :href="
                                    route(
                                        'super_admin.categories.show',
                                        category.id,
                                    )
                                "
                                class="hover:underline"
                                >{{ category.name }}</Link
                            >
                        </TableCell>
                        <TableCell class="text-gray-500">{{
                            category.slug
                        }}</TableCell>
                        <TableCell>{{ category.products_count }}</TableCell>
                        <TableCell>
                            <SortButtons
                                v-if="reorderable"
                                :url="
                                    route(
                                        'super_admin.categories.reorder',
                                        category.id,
                                    )
                                "
                                :label="category.name"
                                :first="isFirst(index)"
                                :last="isLast(category)"
                            />
                            <span v-else class="text-gray-500">{{
                                category.sort_order
                            }}</span>
                        </TableCell>
                        <TableCell>
                            <RowActions
                                :view-url="
                                    route(
                                        'super_admin.categories.show',
                                        category.id,
                                    )
                                "
                                :label="category.name"
                                :edit-url="
                                    route(
                                        'super_admin.categories.edit',
                                        category.id,
                                    )
                                "
                                :delete-url="
                                    route(
                                        'super_admin.categories.destroy',
                                        category.id,
                                    )
                                "
                                :delete-message="
                                    category.products_count
                                        ? `Its ${category.products_count} product(s) stay in the shop without a category.`
                                        : 'This cannot be undone.'
                                "
                            />
                        </TableCell>
                    </TableRow>
                    <EmptyRow
                        v-if="categories.data.length === 0"
                        :colspan="6"
                    />
                </TableBody>
            </Table>
        </div>

        <div class="flex justify-end py-4">
            <Pagination :links="categories.links" />
        </div>
    </AdminPage>
</template>
