<script setup>
import AdminPage from '@/Components/Admin/AdminPage.vue';
import CategoryEditor from '@/Components/Admin/Catalogue/CategoryEditor.vue';
</script>

<template>
    <AdminPage title="Add category" permission="manage catalogue" width="form">
        <CategoryEditor />
    </AdminPage>
</template>
