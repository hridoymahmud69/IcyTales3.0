<script setup>
import AdminPage from '@/Components/Admin/AdminPage.vue';
import FaqEditor from '@/Components/Admin/Content/FaqEditor.vue';
</script>

<template>
    <AdminPage title="Add question" permission="manage content" width="form">
        <FaqEditor />
    </AdminPage>
</template>
