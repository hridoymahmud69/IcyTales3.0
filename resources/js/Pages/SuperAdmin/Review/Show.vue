<script setup>
import AdminPage from '@/Components/Admin/AdminPage.vue';
import DeleteButton from '@/Components/Admin/DeleteButton.vue';
import DetailItem from '@/Components/Admin/DetailItem.vue';
import StatusBadge from '@/Components/Admin/StatusBadge.vue';
import { Button } from '@/Components/ui/button';
import { Link, router } from '@inertiajs/vue3';
import { ArrowLeft, Check, ExternalLink, Star, X } from 'lucide-vue-next';

const props = defineProps({
    review: { type: Object, required: true },
});

const tone = { pending: 'amber', approved: 'green', rejected: 'red' };

const moderate = (status) =>
    router.patch(
        route('super_admin.reviews.status', props.review.id),
        { status },
        { preserveScroll: true },
    );
</script>

<template>
    <AdminPage
        :title="`Review by ${review.name}`"
        :description="`Received ${review.created_at}`"
        permission="manage customers"
        width="form"
    >
        <template #actions>
            <Button
                v-if="review.status !== 'approved'"
                type="button"
                @click="moderate('approved')"
            >
                <Check class="mr-1 size-4" /> Approve
            </Button>
            <Button
                v-if="review.status !== 'rejected'"
                type="button"
                variant="outline"
                @click="moderate('rejected')"
            >
                <X class="mr-1 size-4" /> Reject
            </Button>
            <DeleteButton
                :url="route('super_admin.reviews.destroy', review.id)"
                :label="`review by ${review.name}`"
            />
        </template>

        <div class="space-y-8">
            <div class="flex items-center gap-3">
                <span
                    class="flex gap-0.5"
                    role="img"
                    :aria-label="`${review.rating} out of 5`"
                >
                    <Star
                        v-for="n in 5"
                        :key="n"
                        class="size-5"
                        :class="
                            n <= review.rating
                                ? 'fill-amber-400 text-amber-400'
                                : 'text-gray-300'
                        "
                    />
                </span>
                <StatusBadge :tone="tone[review.status]">
                    {{ review.status }}
                </StatusBadge>
            </div>

            <blockquote
                class="rounded-lg border bg-gray-50 p-5 whitespace-pre-line dark:bg-gray-900"
                v-text="review.body"
            />

            <dl class="grid gap-6 sm:grid-cols-3">
                <DetailItem label="Name">{{ review.name }}</DetailItem>
                <DetailItem label="Email">
                    <a
                        :href="`mailto:${review.email}`"
                        class="hover:underline"
                        >{{ review.email }}</a
                    >
                </DetailItem>
                <DetailItem label="Approved">{{
                    review.approved_at ?? '—'
                }}</DetailItem>
                <DetailItem v-if="review.product" label="Product">
                    <Link
                        :href="
                            route(
                                'super_admin.products.show',
                                review.product.id,
                            )
                        "
                        class="hover:underline"
                        >{{ review.product.name }}</Link
                    >
                    <a
                        v-if="review.product.is_active"
                        :href="route('shop.show', review.product.slug)"
                        target="_blank"
                        rel="noopener"
                        class="ml-2 inline-flex items-center text-sm text-gray-500 hover:underline"
                        >View in shop <ExternalLink class="ml-1 size-3"
                    /></a>
                </DetailItem>
                <DetailItem v-if="review.product" label="Product rating">
                    {{ Number(review.product.rating).toFixed(1) }} / 5 from
                    {{ review.product.reviews_count }} approved review{{
                        review.product.reviews_count === 1 ? '' : 's'
                    }}
                </DetailItem>
            </dl>

            <Button variant="ghost" as-child>
                <Link :href="route('super_admin.reviews.index')">
                    <ArrowLeft class="mr-1 size-4" /> Back to reviews
                </Link>
            </Button>
        </div>
    </AdminPage>
</template>
