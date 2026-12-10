<script setup>
import AdminPage from '@/Components/Admin/AdminPage.vue';
import DeleteButton from '@/Components/Admin/DeleteButton.vue';
import DetailItem from '@/Components/Admin/DetailItem.vue';
import StatusBadge from '@/Components/Admin/StatusBadge.vue';
import { Button } from '@/Components/ui/button';
import { Link } from '@inertiajs/vue3';
import { ArrowLeft, ImageOff, Pencil } from 'lucide-vue-next';

defineProps({
    member: { type: Object, required: true },
});

const socials = [
    { key: 'facebook', label: 'Facebook' },
    { key: 'instagram', label: 'Instagram' },
    { key: 'youtube', label: 'YouTube' },
];
</script>

<template>
    <AdminPage
        :title="member.name"
        :description="member.role"
        permission="manage content"
        width="form"
    >
        <template #actions>
            <Button as-child>
                <Link :href="route('super_admin.team.edit', member.id)">
                    <Pencil class="mr-1 size-4" /> Edit
                </Link>
            </Button>
            <DeleteButton
                :url="route('super_admin.team.destroy', member.id)"
                :label="member.name"
            />
        </template>

        <div class="space-y-8">
            <div class="grid gap-8 sm:grid-cols-[160px_1fr]">
                <div
                    class="flex aspect-square items-center justify-center overflow-hidden rounded-full border bg-gray-50"
                >
                    <img
                        v-if="member.photo"
                        :src="member.photo"
                        :alt="member.name"
                        class="size-full object-cover"
                    />
                    <ImageOff v-else class="size-6 text-gray-400" />
                </div>
                <dl class="grid gap-6 sm:grid-cols-2">
                    <DetailItem label="Status">
                        <StatusBadge
                            :tone="member.is_active ? 'green' : 'gray'"
                        >
                            {{ member.is_active ? 'Active' : 'Hidden' }}
                        </StatusBadge>
                    </DetailItem>
                    <DetailItem label="Position">{{
                        member.sort_order
                    }}</DetailItem>
                    <DetailItem
                        v-for="social in socials"
                        :key="social.key"
                        :label="social.label"
                    >
                        <a
                            v-if="member.socials?.[social.key]"
                            :href="member.socials[social.key]"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="break-all text-blue-600 hover:underline"
                            >{{ member.socials[social.key] }}</a
                        >
                        <span v-else class="text-gray-500">Not set</span>
                    </DetailItem>
                    <DetailItem label="Updated">{{
                        member.updated_at
                    }}</DetailItem>
                </dl>
            </div>

            <Button variant="ghost" as-child>
                <Link :href="route('super_admin.team.index')">
                    <ArrowLeft class="mr-1 size-4" /> Back to team
                </Link>
            </Button>
        </div>
    </AdminPage>
</template>
