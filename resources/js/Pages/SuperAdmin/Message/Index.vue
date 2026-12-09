<script setup>
import AdminPage from '@/Components/Admin/AdminPage.vue';
import EmptyRow from '@/Components/Admin/EmptyRow.vue';
import RowActions from '@/Components/Admin/RowActions.vue';
import SortableHead from '@/Components/Admin/SortableHead.vue';
import Pagination from '@/Components/Pagination.vue';
import SearchInput from '@/Components/SearchInput.vue';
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
import { reactive } from 'vue';

const props = defineProps({
    messages: { type: Object, required: true },
    filters: { type: Object, required: true },
    unreadCount: { type: Number, required: true },
});

const extra = reactive({ state: props.filters.state ?? '' });

const {
    search,
    sort_by,
    sort_type,
    per_page,
    updateSearch,
    updateSort,
    updatePerPage,
    applyFilters,
} = useSearchAndSort(route('super_admin.messages.index'), extra);

const tabs = [
    { value: '', label: 'All' },
    { value: 'unread', label: 'Unread' },
    { value: 'read', label: 'Read' },
];

const pick = (value) => {
    extra.state = value;
    applyFilters();
};
</script>

<template>
    <AdminPage
        title="Messages"
        :description="
            unreadCount
                ? `${unreadCount} unread message${unreadCount === 1 ? '' : 's'} from the Contact page.`
                : 'Messages sent through the Contact page. All caught up.'
        "
        permission="manage customers"
    >
        <SearchInput
            v-model="search"
            :per-page="per_page"
            search-text="Search name, email or message"
            @update:model-value="updateSearch"
            @update-per-page="updatePerPage"
        />

        <div
            class="mb-4 inline-flex rounded-md border p-1"
            role="group"
            aria-label="Show messages"
        >
            <button
                v-for="tab in tabs"
                :key="tab.value"
                type="button"
                class="rounded px-3 py-1.5 text-sm font-medium"
                :class="
                    extra.state === tab.value
                        ? 'bg-gray-900 text-white dark:bg-white dark:text-gray-900'
                        : 'text-gray-600 hover:bg-gray-100 dark:hover:bg-gray-700'
                "
                :aria-pressed="extra.state === tab.value"
                @click="pick(tab.value)"
            >
                {{ tab.label }}
            </button>
        </div>

        <div class="rounded-md border">
            <Table>
                <TableHeader>
                    <TableRow>
                        <TableHead>From</TableHead>
                        <TableHead>Message</TableHead>
                        <SortableHead
                            label="Received"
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
                        v-for="message in messages.data"
                        :key="message.id"
                        :class="
                            message.unread
                                ? 'bg-blue-50/60 dark:bg-blue-950/30'
                                : ''
                        "
                    >
                        <TableCell>
                            <div class="flex items-center gap-2">
                                <span
                                    class="size-2 shrink-0 rounded-full"
                                    :class="
                                        message.unread
                                            ? 'bg-blue-600'
                                            : 'bg-transparent'
                                    "
                                    aria-hidden="true"
                                />
                                <div>
                                    <Link
                                        :href="
                                            route(
                                                'super_admin.messages.show',
                                                message.id,
                                            )
                                        "
                                        class="hover:underline"
                                        :class="
                                            message.unread
                                                ? 'font-semibold'
                                                : 'font-medium'
                                        "
                                        >{{ message.sender }}</Link
                                    >
                                    <span v-if="message.unread" class="sr-only">
                                        (unread)</span
                                    >
                                    <div class="text-xs text-gray-500">
                                        {{ message.email }}
                                    </div>
                                </div>
                            </div>
                        </TableCell>
                        <TableCell class="max-w-md text-gray-600">{{
                            message.excerpt
                        }}</TableCell>
                        <TableCell class="whitespace-nowrap text-gray-600">{{
                            message.received_at
                        }}</TableCell>
                        <TableCell>
                            <RowActions
                                :label="`message from ${message.sender}`"
                                :view-url="
                                    route(
                                        'super_admin.messages.show',
                                        message.id,
                                    )
                                "
                                :delete-url="
                                    route(
                                        'super_admin.messages.destroy',
                                        message.id,
                                    )
                                "
                            />
                        </TableCell>
                    </TableRow>
                    <EmptyRow
                        v-if="messages.data.length === 0"
                        :colspan="4"
                        text="No messages here."
                    />
                </TableBody>
            </Table>
        </div>

        <div class="flex justify-end py-4">
            <Pagination :links="messages.links" />
        </div>
    </AdminPage>
</template>
