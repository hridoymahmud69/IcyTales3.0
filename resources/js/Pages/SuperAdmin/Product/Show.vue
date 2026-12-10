<script setup>
import AdminPage from '@/Components/Admin/AdminPage.vue';
import DeleteButton from '@/Components/Admin/DeleteButton.vue';
import DetailItem from '@/Components/Admin/DetailItem.vue';
import StatusBadge from '@/Components/Admin/StatusBadge.vue';
import { Button } from '@/Components/ui/button';
import { money } from '@/Composables/money';
import { Link } from '@inertiajs/vue3';
import { ArrowLeft, ExternalLink, Pencil } from 'lucide-vue-next';
import { computed } from 'vue';

const props = defineProps({
    product: { type: Object, required: true },
});

// Blank lines separate paragraphs, as on the storefront.
const paragraphs = computed(() =>
    (props.product.description ?? '')
        .split(/\n\s*\n/)
        .map((text) => text.trim())
        .filter(Boolean),
);
</script>

<template>
    <AdminPage
        :title="product.name"
        :description="product.short_description"
        permission="manage catalogue"
        width="form"
    >
        <template #actions>
            <Button v-if="product.is_active" variant="outline" as-child>
                <a
                    :href="route('shop.show', product.slug)"
                    target="_blank"
                    rel="noopener"
                >
                    <ExternalLink class="mr-1 size-4" /> View in shop
                </a>
            </Button>
            <Button as-child>
                <Link :href="route('super_admin.products.edit', product.id)">
                    <Pencil class="mr-1 size-4" /> Edit
                </Link>
            </Button>
            <DeleteButton
                :url="route('super_admin.products.destroy', product.id)"
                :label="product.name"
                message="Past orders keep their copy of the name and price. To hide it from the shop instead, switch it to inactive."
            />
        </template>

        <div class="space-y-8">
            <div class="grid gap-8 sm:grid-cols-[220px_1fr]">
                <div
                    class="flex aspect-square items-center justify-center overflow-hidden rounded-lg border"
                    :style="{
                        backgroundColor: product.card_color ?? undefined,
                    }"
                >
                    <img
                        v-if="product.image"
                        :src="product.image"
                        :alt="product.name"
                        class="size-full object-contain p-4"
                    />
                </div>

                <dl class="grid content-start gap-6 sm:grid-cols-2">
                    <DetailItem label="Status">
                        <div class="flex flex-wrap gap-1">
                            <StatusBadge
                                :tone="product.is_active ? 'green' : 'gray'"
                            >
                                {{ product.is_active ? 'Active' : 'Inactive' }}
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
                        </div>
                    </DetailItem>
                    <DetailItem label="Category">
                        <Link
                            v-if="product.category"
                            :href="
                                route(
                                    'super_admin.categories.show',
                                    product.category.id,
                                )
                            "
                            class="hover:underline"
                            >{{ product.category.name }}</Link
                        >
                        <template v-else>Uncategorised</template>
                    </DetailItem>
                    <DetailItem label="Price">
                        {{ money(product.price) }}
                        <span
                            v-if="product.compare_at_price"
                            class="ml-1 text-gray-400 line-through"
                            >{{ money(product.compare_at_price) }}</span
                        >
                        <StatusBadge
                            v-if="product.discount_percent"
                            tone="amber"
                            class="ml-2"
                            >{{ product.discount_percent }}% off</StatusBadge
                        >
                    </DetailItem>
                    <DetailItem label="Slug">
                        <span class="font-mono">{{ product.slug }}</span>
                    </DetailItem>
                    <DetailItem label="Sales">
                        {{ product.sold }} sold in {{ product.orders }} order{{
                            product.orders === 1 ? '' : 's'
                        }}
                    </DetailItem>
                    <DetailItem label="Rating">
                        {{ Number(product.rating).toFixed(1) }} / 5
                        <span class="text-gray-500">
                            ({{
                                product.reviews_count
                                    ? `${product.reviews_count} approved review${product.reviews_count === 1 ? '' : 's'}`
                                    : 'starting rating, no reviews yet'
                            }})
                        </span>
                    </DetailItem>
                </dl>
            </div>

            <section>
                <h3 class="text-lg font-semibold">Description</h3>
                <div
                    v-if="paragraphs.length"
                    class="mt-2 space-y-3 text-sm text-gray-700 dark:text-gray-300"
                >
                    <p v-for="(text, index) in paragraphs" :key="index">
                        {{ text }}
                    </p>
                </div>
                <p v-else class="mt-2 text-sm text-gray-500">No description.</p>
            </section>

            <section>
                <h3 class="text-lg font-semibold">Options</h3>
                <dl class="mt-3 grid gap-6 sm:grid-cols-2">
                    <DetailItem label="Colours">
                        <ul
                            v-if="product.colors?.length"
                            class="flex flex-wrap gap-3"
                        >
                            <li
                                v-for="color in product.colors"
                                :key="color.name"
                                class="flex items-center gap-1.5"
                            >
                                <span
                                    class="size-4 rounded-full border"
                                    :style="{ backgroundColor: color.hex }"
                                    aria-hidden="true"
                                />
                                {{ color.name }}
                            </li>
                        </ul>
                        <template v-else>None</template>
                    </DetailItem>
                    <DetailItem label="Sizes">
                        {{
                            product.sizes?.length
                                ? product.sizes.join(', ')
                                : 'None'
                        }}
                    </DetailItem>
                </dl>
            </section>

            <section>
                <h3 class="text-lg font-semibold">Gallery</h3>
                <ul
                    v-if="product.images.length"
                    class="mt-3 flex flex-wrap gap-3"
                >
                    <li
                        v-for="(image, index) in product.images"
                        :key="image.id"
                        class="rounded-md border p-2"
                    >
                        <img
                            :src="image.path"
                            :alt="`Gallery image ${index + 1}`"
                            class="size-24 object-contain"
                        />
                    </li>
                </ul>
                <p v-else class="mt-2 text-sm text-gray-500">
                    No extra photos. The product page shows the main image only.
                </p>
            </section>

            <dl class="grid gap-6 border-t pt-6 sm:grid-cols-3">
                <DetailItem label="Created">{{
                    product.created_at
                }}</DetailItem>
                <DetailItem label="Last updated">{{
                    product.updated_at
                }}</DetailItem>
                <DetailItem label="Position">{{
                    product.sort_order
                }}</DetailItem>
            </dl>

            <Button variant="ghost" as-child>
                <Link :href="route('super_admin.products.index')">
                    <ArrowLeft class="mr-1 size-4" /> Back to products
                </Link>
            </Button>
        </div>
    </AdminPage>
</template>
