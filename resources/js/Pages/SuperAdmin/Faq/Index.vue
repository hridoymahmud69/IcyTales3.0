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
    faqs: { type: Object, required: true },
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
} = useSearchAndSort(route('super_admin.faqs.index'));

const isFirst = (index) => props.faqs.current_page === 1 && index === 0;
const isLast = (faq) => faq.sort_order >= props.lastPosition;
</script>

<template>
    <AdminPage
        title="FAQs"
        description="Questions on the FAQ page, in display order. The page splits them into two columns."
        permission="manage content"
    >
        <template #actions>
            <Button as-child>
                <Link :href="route('super_admin.faqs.create')">
                    <Plus class="mr-1 size-4" /> Add question
                </Link>
            </Button>
        </template>

        <SearchInput
            v-model="search"
            :per-page="per_page"
            search-text="Search questions and answers"
            @update:model-value="updateSearch"
            @update-per-page="updatePerPage"
        />

        <div class="rounded-md border">
            <Table>
                <TableHeader>
                    <TableRow>
                        <SortableHead
                            label="Question"
                            column="question"
                            :sort-by="sort_by"
                            :sort-type="sort_type"
                            @sort="updateSort"
                        />
                        <TableHead>Answer</TableHead>
                        <TableHead>Status</TableHead>
                        <TableHead class="w-24">Order</TableHead>
                        <TableHead class="w-16"
                            ><span class="sr-only">Actions</span></TableHead
                        >
                    </TableRow>
                </TableHeader>
                <TableBody>
                    <TableRow v-for="(faq, index) in faqs.data" :key="faq.id">
                        <TableCell class="font-medium">
                            <Link
                                :href="route('super_admin.faqs.show', faq.id)"
                                class="hover:underline"
                                >{{ faq.question }}</Link
                            >
                        </TableCell>
                        <TableCell class="max-w-sm truncate text-gray-600">{{
                            faq.answer
                        }}</TableCell>
                        <TableCell>
                            <StatusBadge
                                :tone="faq.is_active ? 'green' : 'gray'"
                            >
                                {{ faq.is_active ? 'Active' : 'Hidden' }}
                            </StatusBadge>
                        </TableCell>
                        <TableCell>
                            <SortButtons
                                v-if="reorderable"
                                :url="route('super_admin.faqs.reorder', faq.id)"
                                :label="faq.question"
                                :first="isFirst(index)"
                                :last="isLast(faq)"
                            />
                            <span v-else class="text-gray-500">{{
                                faq.sort_order
                            }}</span>
                        </TableCell>
                        <TableCell>
                            <RowActions
                                label="this question"
                                :view-url="
                                    route('super_admin.faqs.show', faq.id)
                                "
                                :edit-url="
                                    route('super_admin.faqs.edit', faq.id)
                                "
                                :delete-url="
                                    route('super_admin.faqs.destroy', faq.id)
                                "
                            />
                        </TableCell>
                    </TableRow>
                    <EmptyRow v-if="faqs.data.length === 0" :colspan="5" />
                </TableBody>
            </Table>
        </div>

        <div class="flex justify-end py-4">
            <Pagination :links="faqs.links" />
        </div>
    </AdminPage>
</template>
