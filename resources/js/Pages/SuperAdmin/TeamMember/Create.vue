<script setup>
import AdminPage from '@/Components/Admin/AdminPage.vue';
import TeamMemberEditor from '@/Components/Admin/Content/TeamMemberEditor.vue';
</script>

<template>
    <AdminPage title="Add team member" permission="manage content" width="form">
        <TeamMemberEditor />
    </AdminPage>
</template>
