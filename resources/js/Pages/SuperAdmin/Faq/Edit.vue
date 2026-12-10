<script setup>
import AdminPage from '@/Components/Admin/AdminPage.vue';
import FaqEditor from '@/Components/Admin/Content/FaqEditor.vue';
import { Button } from '@/Components/ui/button';
import { Link } from '@inertiajs/vue3';
import { Eye } from 'lucide-vue-next';

defineProps({
    faq: { type: Object, required: true },
});
</script>

<template>
    <AdminPage title="Edit question" permission="manage content" width="form">
        <template #actions>
            <Button variant="outline" as-child>
                <Link :href="route('super_admin.faqs.show', faq.id)">
                    <Eye class="mr-1 size-4" /> View details
                </Link>
            </Button>
        </template>

        <FaqEditor :faq="faq" />
    </AdminPage>
</template>
