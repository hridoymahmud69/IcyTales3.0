<script setup>
import AdminPage from '@/Components/Admin/AdminPage.vue';
import EmptyRow from '@/Components/Admin/EmptyRow.vue';
import RowActions from '@/Components/Admin/RowActions.vue';
import SortableHead from '@/Components/Admin/SortableHead.vue';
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
import { Download } from 'lucide-vue-next';
import { computed } from 'vue';

defineProps({
    subscribers: { type: Object, required: true },
    filters: { type: Object, required: true },
    total: { type: Number, required: true },
});

const {
    search,
    sort_by,
    sort_type,
    per_page,
    updateSearch,
    updateSort,
    updatePerPage,
} = useSearchAndSort(route('super_admin.subscribers.index'));

// A normal link (not an Inertia visit) so the browser downloads the file.
const exportUrl = computed(() =>
    route(
        'super_admin.subscribers.export',
        search.value ? { search: search.value } : {},
    ),
);
</script>

<template>
    <AdminPage
        title="Subscribers"
        :description="`${total} newsletter subscriber${total === 1 ? '' : 's'}. They sign up through the newsletter forms on the site.`"
        permission="manage customers"
    >
        <template #actions>
            <Button variant="outline" as-child>
                <a :href="exportUrl" download>
                    <Download class="mr-1 size-4" />
                    {{ search ? 'Export matches (CSV)' : 'Export all (CSV)' }}
                </a>
            </Button>
        </template>

        <SearchInput
            v-model="search"
            :per-page="per_page"
            search-text="Search email"
            @update:model-value="updateSearch"
            @update-per-page="updatePerPage"
        />

        <div class="rounded-md border">
            <Table>
                <TableHeader>
                    <TableRow>
                        <SortableHead
                            label="Email"
                            column="email"
                            :sort-by="sort_by"
                            :sort-type="sort_type"
                            @sort="updateSort"
                        />
                        <SortableHead
                            label="Subscribed"
                            column="created_at"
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
                    <TableRow
                        v-for="subscriber in subscribers.data"
                        :key="subscriber.id"
                    >
                        <TableCell class="font-medium">
                            <Link
                                :href="
                                    route(
                                        'super_admin.subscribers.show',
                                        subscriber.id,
                                    )
                                "
                                class="hover:underline"
                                >{{ subscriber.email }}</Link
                            >
                        </TableCell>
                        <TableCell class="text-gray-600">{{
                            subscriber.subscribed_at
                        }}</TableCell>
                        <TableCell>
                            <RowActions
                                :label="subscriber.email"
                                :view-url="
                                    route(
                                        'super_admin.subscribers.show',
                                        subscriber.id,
                                    )
                                "
                                :delete-url="
                                    route(
                                        'super_admin.subscribers.destroy',
                                        subscriber.id,
                                    )
                                "
                                delete-message="They stop getting newsletters. They can sign up again from the site."
                            />
                        </TableCell>
                    </TableRow>
                    <EmptyRow
                        v-if="subscribers.data.length === 0"
                        :colspan="3"
                        text="No subscribers found."
                    />
                </TableBody>
            </Table>
        </div>

        <div class="flex justify-end py-4">
            <Pagination :links="subscribers.links" />
        </div>
    </AdminPage>
</template>
