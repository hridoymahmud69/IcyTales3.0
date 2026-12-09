<script setup>
import AdminPage from '@/Components/Admin/AdminPage.vue';
import ProductEditor from '@/Components/Admin/Catalogue/ProductEditor.vue';
import { Button } from '@/Components/ui/button';
import { Link } from '@inertiajs/vue3';
import { Eye } from 'lucide-vue-next';

defineProps({
    product: { type: Object, required: true },
    categories: { type: Array, required: true },
});
</script>

<template>
    <AdminPage
        :title="`Edit ${product.name}`"
        permission="manage catalogue"
        width="form"
    >
        <template #actions>
            <Button variant="outline" as-child>
                <Link :href="route('super_admin.products.show', product.id)">
                    <Eye class="mr-1 size-4" /> View details
                </Link>
            </Button>
        </template>

        <ProductEditor :product="product" :categories="categories" />
    </AdminPage>
</template>
