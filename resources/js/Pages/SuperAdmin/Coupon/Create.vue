<script setup>
import AdminPage from '@/Components/Admin/AdminPage.vue';
import CouponEditor from '@/Components/Admin/Catalogue/CouponEditor.vue';
</script>

<template>
    <AdminPage title="Add coupon" permission="manage catalogue" width="form">
        <CouponEditor />
    </AdminPage>
</template>
