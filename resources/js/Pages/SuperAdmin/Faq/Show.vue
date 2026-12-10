<script setup>
import AdminPage from '@/Components/Admin/AdminPage.vue';
import DeleteButton from '@/Components/Admin/DeleteButton.vue';
import DetailItem from '@/Components/Admin/DetailItem.vue';
import StatusBadge from '@/Components/Admin/StatusBadge.vue';
import { Button } from '@/Components/ui/button';
import { Link } from '@inertiajs/vue3';
import { ArrowLeft, Pencil } from 'lucide-vue-next';

defineProps({
    faq: { type: Object, required: true },
});
</script>

<template>
    <AdminPage :title="faq.question" permission="manage content" width="form">
        <template #actions>
            <Button as-child>
                <Link :href="route('super_admin.faqs.edit', faq.id)">
                    <Pencil class="mr-1 size-4" /> Edit
                </Link>
            </Button>
            <DeleteButton
                :url="route('super_admin.faqs.destroy', faq.id)"
                label="this question"
            />
        </template>

        <div class="space-y-8">
            <div
                class="rounded-lg border bg-gray-50 p-5 whitespace-pre-line dark:bg-gray-900"
                v-text="faq.answer"
            />

            <dl class="grid gap-6 sm:grid-cols-3">
                <DetailItem label="Status">
                    <StatusBadge :tone="faq.is_active ? 'green' : 'gray'">
                        {{ faq.is_active ? 'Active' : 'Hidden' }}
                    </StatusBadge>
                </DetailItem>
                <DetailItem label="Position">{{ faq.sort_order }}</DetailItem>
                <DetailItem label="Updated">{{ faq.updated_at }}</DetailItem>
            </dl>

            <Button variant="ghost" as-child>
                <Link :href="route('super_admin.faqs.index')">
                    <ArrowLeft class="mr-1 size-4" /> Back to FAQs
                </Link>
            </Button>
        </div>
    </AdminPage>
</template>
