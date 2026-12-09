<script setup>
import AdminPage from '@/Components/Admin/AdminPage.vue';
import DeleteButton from '@/Components/Admin/DeleteButton.vue';
import DetailItem from '@/Components/Admin/DetailItem.vue';
import { Button } from '@/Components/ui/button';
import { Link, router } from '@inertiajs/vue3';
import { ArrowLeft, MailOpen, Reply } from 'lucide-vue-next';

const props = defineProps({
    message: { type: Object, required: true },
});

const markUnread = () =>
    router.patch(route('super_admin.messages.unread', props.message.id));
</script>

<template>
    <AdminPage
        :title="`Message from ${message.sender}`"
        :description="`Received ${message.received_at}`"
        permission="manage customers"
        width="form"
    >
        <template #actions>
            <Button as-child>
                <a
                    :href="`mailto:${message.email}?subject=${encodeURIComponent('Re: your message to IcyTales')}`"
                >
                    <Reply class="mr-1 size-4" /> Reply by email
                </a>
            </Button>
            <Button type="button" variant="outline" @click="markUnread">
                <MailOpen class="mr-1 size-4" /> Mark as unread
            </Button>
            <DeleteButton
                :url="route('super_admin.messages.destroy', message.id)"
                :label="`message from ${message.sender}`"
            />
        </template>

        <div class="space-y-8">
            <dl class="grid gap-6 sm:grid-cols-3">
                <DetailItem label="Name">{{ message.sender }}</DetailItem>
                <DetailItem label="Email">
                    <a
                        :href="`mailto:${message.email}`"
                        class="hover:underline"
                        >{{ message.email }}</a
                    >
                </DetailItem>
                <DetailItem label="Phone">
                    <a
                        v-if="message.phone"
                        :href="`tel:${message.phone}`"
                        class="hover:underline"
                        >{{ message.phone }}</a
                    >
                </DetailItem>
            </dl>

            <section>
                <h3 class="text-lg font-semibold">Message</h3>
                <!-- v-text: plain text, and no template whitespace for pre-line to keep. -->
                <p
                    class="mt-3 rounded-lg border bg-gray-50 p-5 text-sm leading-6 whitespace-pre-line text-gray-800 dark:bg-gray-900 dark:text-gray-200"
                    v-text="message.message"
                />
                <p class="mt-2 text-xs text-gray-500">
                    Read {{ message.read_at }}
                </p>
            </section>

            <Button variant="ghost" as-child>
                <Link :href="route('super_admin.messages.index')">
                    <ArrowLeft class="mr-1 size-4" /> Back to messages
                </Link>
            </Button>
        </div>
    </AdminPage>
</template>
