<script setup>
import AdminPage from '@/Components/Admin/AdminPage.vue';
import CategoryEditor from '@/Components/Admin/Catalogue/CategoryEditor.vue';
import { Button } from '@/Components/ui/button';
import { Link } from '@inertiajs/vue3';
import { Eye } from 'lucide-vue-next';

defineProps({
    category: { type: Object, required: true },
});
</script>

<template>
    <AdminPage
        :title="`Edit ${category.name}`"
        permission="manage catalogue"
        width="form"
    >
        <template #actions>
            <Button variant="outline" as-child>
                <Link :href="route('super_admin.categories.show', category.id)">
                    <Eye class="mr-1 size-4" /> View details
                </Link>
            </Button>
        </template>

        <CategoryEditor :category="category" />
    </AdminPage>
</template>
