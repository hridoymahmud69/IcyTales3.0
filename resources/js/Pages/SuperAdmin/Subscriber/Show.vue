<script setup>
import AdminPage from '@/Components/Admin/AdminPage.vue';
import DeleteButton from '@/Components/Admin/DeleteButton.vue';
import DetailItem from '@/Components/Admin/DetailItem.vue';
import StatusBadge from '@/Components/Admin/StatusBadge.vue';
import { Button } from '@/Components/ui/button';
import { money } from '@/Composables/money';
import { orderStatusTones } from '@/Composables/orderStatus';
import { Link, usePage } from '@inertiajs/vue3';
import { ArrowLeft } from 'lucide-vue-next';
import { computed } from 'vue';

defineProps({
    subscriber: { type: Object, required: true },
    orders: { type: Array, required: true },
    messages: { type: Array, required: true },
    statuses: { type: Object, required: true },
});

// Orders live behind another permission; link to them only when allowed.
const page = usePage();
const canOrders = computed(
    () => page.props.auth.can?.['manage orders'] === true,
);
</script>

<template>
    <AdminPage
        :title="subscriber.email"
        description="Newsletter subscriber"
        permission="manage customers"
        width="form"
    >
        <template #actions>
            <DeleteButton
                :url="route('super_admin.subscribers.destroy', subscriber.id)"
                :label="subscriber.email"
                message="They stop getting newsletters. They can sign up again from the site."
            />
        </template>

        <div class="space-y-8">
            <dl class="grid gap-6 sm:grid-cols-3">
                <DetailItem label="Email">
                    <a
                        :href="`mailto:${subscriber.email}`"
                        class="hover:underline"
                        >{{ subscriber.email }}</a
                    >
                </DetailItem>
                <DetailItem label="Subscribed">{{
                    subscriber.subscribed_at
                }}</DetailItem>
                <DetailItem label="Activity">
                    {{ orders.length }} order{{
                        orders.length === 1 ? '' : 's'
                    }}, {{ messages.length }} message{{
                        messages.length === 1 ? '' : 's'
                    }}
                </DetailItem>
            </dl>

            <section>
                <h3 class="text-lg font-semibold">Orders from this email</h3>
                <ul
                    v-if="orders.length"
                    class="mt-3 divide-y rounded-md border"
                >
                    <li
                        v-for="order in orders"
                        :key="order.id"
                        class="flex flex-wrap items-center justify-between gap-2 px-4 py-3 text-sm"
                    >
                        <Link
                            v-if="canOrders"
                            :href="route('super_admin.orders.show', order.id)"
                            class="font-mono font-medium hover:underline"
                            >{{ order.number }}</Link
                        >
                        <span v-else class="font-mono font-medium">{{
                            order.number
                        }}</span>
                        <span class="text-gray-500">{{ order.placed_at }}</span>
                        <StatusBadge :tone="orderStatusTones[order.status]">{{
                            statuses[order.status] ?? order.status
                        }}</StatusBadge>
                        <span class="font-medium">{{
                            money(order.total)
                        }}</span>
                    </li>
                </ul>
                <p v-else class="mt-2 text-sm text-gray-500">No orders yet.</p>
            </section>

            <section>
                <h3 class="text-lg font-semibold">Messages from this email</h3>
                <ul
                    v-if="messages.length"
                    class="mt-3 divide-y rounded-md border"
                >
                    <li
                        v-for="message in messages"
                        :key="message.id"
                        class="flex flex-wrap items-center justify-between gap-2 px-4 py-3 text-sm"
                    >
                        <Link
                            :href="
                                route('super_admin.messages.show', message.id)
                            "
                            class="min-w-0 flex-1 hover:underline"
                            :class="message.unread ? 'font-semibold' : ''"
                            >{{ message.excerpt }}</Link
                        >
                        <span class="text-gray-500">{{
                            message.received_at
                        }}</span>
                    </li>
                </ul>
                <p v-else class="mt-2 text-sm text-gray-500">No messages.</p>
            </section>

            <Button variant="ghost" as-child>
                <Link :href="route('super_admin.subscribers.index')">
                    <ArrowLeft class="mr-1 size-4" /> Back to subscribers
                </Link>
            </Button>
        </div>
    </AdminPage>
</template>
