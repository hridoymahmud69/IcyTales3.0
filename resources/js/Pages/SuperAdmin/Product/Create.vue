<script setup>
import AdminPage from '@/Components/Admin/AdminPage.vue';
import ProductEditor from '@/Components/Admin/Catalogue/ProductEditor.vue';

defineProps({
    categories: { type: Array, required: true },
});
</script>

<template>
    <AdminPage title="Add product" permission="manage catalogue" width="form">
        <ProductEditor :categories="categories" />
    </AdminPage>
</template>
