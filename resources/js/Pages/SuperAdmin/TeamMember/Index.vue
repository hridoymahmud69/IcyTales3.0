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
import { ImageOff, Plus } from 'lucide-vue-next';

const props = defineProps({
    members: { type: Object, required: true },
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
} = useSearchAndSort(route('super_admin.team.index'));

const isFirst = (index) => props.members.current_page === 1 && index === 0;
const isLast = (member) => member.sort_order >= props.lastPosition;
</script>

<template>
    <AdminPage
        title="Team"
        description="Staff on the About page carousel and the Our Team page, in display order."
        permission="manage content"
    >
        <template #actions>
            <Button as-child>
                <Link :href="route('super_admin.team.create')">
                    <Plus class="mr-1 size-4" /> Add member
                </Link>
            </Button>
        </template>

        <SearchInput
            v-model="search"
            :per-page="per_page"
            search-text="Search name or role"
            @update:model-value="updateSearch"
            @update-per-page="updatePerPage"
        />

        <div class="rounded-md border">
            <Table>
                <TableHeader>
                    <TableRow>
                        <TableHead class="w-20">Photo</TableHead>
                        <SortableHead
                            label="Name"
                            column="name"
                            :sort-by="sort_by"
                            :sort-type="sort_type"
                            @sort="updateSort"
                        />
                        <SortableHead
                            label="Role"
                            column="role"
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
                        v-for="(member, index) in members.data"
                        :key="member.id"
                    >
                        <TableCell>
                            <div
                                class="flex size-12 items-center justify-center overflow-hidden rounded-full border bg-gray-50"
                            >
                                <img
                                    v-if="member.photo"
                                    :src="member.photo"
                                    alt=""
                                    class="size-full object-cover"
                                />
                                <ImageOff v-else class="size-4 text-gray-400" />
                            </div>
                        </TableCell>
                        <TableCell class="font-medium">
                            <Link
                                :href="
                                    route('super_admin.team.show', member.id)
                                "
                                class="hover:underline"
                                >{{ member.name }}</Link
                            >
                        </TableCell>
                        <TableCell class="text-gray-600">{{
                            member.role
                        }}</TableCell>
                        <TableCell>
                            <StatusBadge
                                :tone="member.is_active ? 'green' : 'gray'"
                            >
                                {{ member.is_active ? 'Active' : 'Hidden' }}
                            </StatusBadge>
                        </TableCell>
                        <TableCell>
                            <SortButtons
                                v-if="reorderable"
                                :url="
                                    route('super_admin.team.reorder', member.id)
                                "
                                :label="member.name"
                                :first="isFirst(index)"
                                :last="isLast(member)"
                            />
                            <span v-else class="text-gray-500">{{
                                member.sort_order
                            }}</span>
                        </TableCell>
                        <TableCell>
                            <RowActions
                                :label="member.name"
                                :view-url="
                                    route('super_admin.team.show', member.id)
                                "
                                :edit-url="
                                    route('super_admin.team.edit', member.id)
                                "
                                :delete-url="
                                    route('super_admin.team.destroy', member.id)
                                "
                            />
                        </TableCell>
                    </TableRow>
                    <EmptyRow v-if="members.data.length === 0" :colspan="6" />
                </TableBody>
            </Table>
        </div>

        <div class="flex justify-end py-4">
            <Pagination :links="members.links" />
        </div>
    </AdminPage>
</template>
