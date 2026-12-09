<script setup>
import AdminPage from '@/Components/Admin/AdminPage.vue';
import DeleteButton from '@/Components/Admin/DeleteButton.vue';
import DetailItem from '@/Components/Admin/DetailItem.vue';
import EmptyRow from '@/Components/Admin/EmptyRow.vue';
import StatusBadge from '@/Components/Admin/StatusBadge.vue';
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
import { Link } from '@inertiajs/vue3';
import { ArrowLeft, ImageOff, Pencil } from 'lucide-vue-next';

defineProps({
    category: { type: Object, required: true },
    products: { type: Array, required: true },
});
</script>

<template>
    <AdminPage
        :title="category.name"
        permission="manage catalogue"
        width="form"
    >
        <template #actions>
            <Button as-child>
                <Link :href="route('super_admin.categories.edit', category.id)">
                    <Pencil class="mr-1 size-4" /> Edit
                </Link>
            </Button>
            <DeleteButton
                :url="route('super_admin.categories.destroy', category.id)"
                :label="category.name"
                :message="
                    products.length
                        ? `Its ${products.length} product(s) stay in the shop without a category.`
                        : 'This cannot be undone.'
                "
            />
        </template>

        <div class="space-y-8">
            <div class="grid gap-8 sm:grid-cols-[160px_1fr]">
                <div
                    class="flex aspect-square items-center justify-center overflow-hidden rounded-lg border bg-gray-50"
                >
                    <img
                        v-if="category.image"
                        :src="category.image"
                        :alt="category.name"
                        class="size-full object-contain"
                    />
                    <ImageOff v-else class="size-6 text-gray-400" />
                </div>
                <dl class="grid content-start gap-6 sm:grid-cols-2">
                    <DetailItem label="Slug">
                        <span class="font-mono">{{ category.slug }}</span>
                    </DetailItem>
                    <DetailItem label="Products">{{
                        products.length
                    }}</DetailItem>
                    <DetailItem label="Position">{{
                        category.sort_order
                    }}</DetailItem>
                    <DetailItem label="Shop link">
                        <a
                            :href="`${route('shop.index')}?categories[]=${category.slug}`"
                            target="_blank"
                            rel="noopener"
                            class="hover:underline"
                            >Open filtered shop</a
                        >
                    </DetailItem>
                    <DetailItem label="Created">{{
                        category.created_at
                    }}</DetailItem>
                    <DetailItem label="Last updated">{{
                        category.updated_at
                    }}</DetailItem>
                </dl>
            </div>

            <section>
                <h3 class="text-lg font-semibold">Products in this category</h3>
                <div class="mt-3 rounded-md border">
                    <Table>
                        <TableHeader>
                            <TableRow>
                                <TableHead class="w-16">Image</TableHead>
                                <TableHead>Name</TableHead>
                                <TableHead>Price</TableHead>
                                <TableHead>Status</TableHead>
                            </TableRow>
                        </TableHeader>
                        <TableBody>
                            <TableRow
                                v-for="product in products"
                                :key="product.id"
                            >
                                <TableCell>
                                    <div
                                        class="size-10 overflow-hidden rounded border"
                                        :style="{
                                            backgroundColor:
                                                product.card_color ?? undefined,
                                        }"
                                    >
                                        <img
                                            v-if="product.image"
                                            :src="product.image"
                                            alt=""
                                            class="size-full object-contain p-0.5"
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
                                <TableCell>{{
                                    money(product.price)
                                }}</TableCell>
                                <TableCell>
                                    <StatusBadge
                                        :tone="
                                            product.is_active ? 'green' : 'gray'
                                        "
                                        >{{
                                            product.is_active
                                                ? 'Active'
                                                : 'Inactive'
                                        }}</StatusBadge
                                    >
                                </TableCell>
                            </TableRow>
                            <EmptyRow
                                v-if="products.length === 0"
                                :colspan="4"
                                text="No products in this category yet."
                            />
                        </TableBody>
                    </Table>
                </div>
            </section>

            <Button variant="ghost" as-child>
                <Link :href="route('super_admin.categories.index')">
                    <ArrowLeft class="mr-1 size-4" /> Back to categories
                </Link>
            </Button>
        </div>
    </AdminPage>
</template>
