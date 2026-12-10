<script setup>
import AdminPage from '@/Components/Admin/AdminPage.vue';
import DeleteButton from '@/Components/Admin/DeleteButton.vue';
import DetailItem from '@/Components/Admin/DetailItem.vue';
import StatusBadge from '@/Components/Admin/StatusBadge.vue';
import { Button } from '@/Components/ui/button';
import { Link } from '@inertiajs/vue3';
import { ArrowLeft, Pencil, Star } from 'lucide-vue-next';

defineProps({
    testimonial: { type: Object, required: true },
});
</script>

<template>
    <AdminPage
        :title="testimonial.name"
        :description="testimonial.role"
        permission="manage content"
        width="form"
    >
        <template #actions>
            <Button as-child>
                <Link
                    :href="
                        route('super_admin.testimonials.edit', testimonial.id)
                    "
                >
                    <Pencil class="mr-1 size-4" /> Edit
                </Link>
            </Button>
            <DeleteButton
                :url="route('super_admin.testimonials.destroy', testimonial.id)"
                :label="testimonial.name"
            />
        </template>

        <div class="space-y-8">
            <div class="flex gap-6">
                <img
                    v-if="testimonial.avatar"
                    :src="testimonial.avatar"
                    :alt="testimonial.name"
                    class="size-20 shrink-0 rounded-full object-cover"
                />
                <blockquote
                    class="rounded-lg border bg-gray-50 p-5 whitespace-pre-line dark:bg-gray-900"
                    v-text="testimonial.quote"
                />
            </div>

            <dl class="grid gap-6 sm:grid-cols-3">
                <DetailItem label="Rating">
                    <span
                        class="flex gap-0.5"
                        role="img"
                        :aria-label="`${testimonial.rating} out of 5`"
                    >
                        <Star
                            v-for="n in 5"
                            :key="n"
                            class="size-4"
                            :class="
                                n <= testimonial.rating
                                    ? 'fill-amber-400 text-amber-400'
                                    : 'text-gray-300'
                            "
                        />
                    </span>
                </DetailItem>
                <DetailItem label="Status">
                    <StatusBadge
                        :tone="testimonial.is_active ? 'green' : 'gray'"
                    >
                        {{ testimonial.is_active ? 'Active' : 'Hidden' }}
                    </StatusBadge>
                </DetailItem>
                <DetailItem label="Shown on">
                    {{
                        [
                            testimonial.show_on_home && 'Home page',
                            testimonial.show_on_reviews && 'Reviews page',
                        ]
                            .filter(Boolean)
                            .join(', ') || 'Nowhere yet'
                    }}
                </DetailItem>
                <DetailItem label="Position">{{
                    testimonial.sort_order
                }}</DetailItem>
                <DetailItem label="Created">{{
                    testimonial.created_at
                }}</DetailItem>
                <DetailItem label="Updated">{{
                    testimonial.updated_at
                }}</DetailItem>
            </dl>

            <Button variant="ghost" as-child>
                <Link :href="route('super_admin.testimonials.index')">
                    <ArrowLeft class="mr-1 size-4" /> Back to testimonials
                </Link>
            </Button>
        </div>
    </AdminPage>
</template>
