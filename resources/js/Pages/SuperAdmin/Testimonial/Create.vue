<script setup>
import AdminPage from '@/Components/Admin/AdminPage.vue';
import TestimonialEditor from '@/Components/Admin/Content/TestimonialEditor.vue';
</script>

<template>
    <AdminPage title="Add testimonial" permission="manage content" width="form">
        <TestimonialEditor />
    </AdminPage>
</template>
