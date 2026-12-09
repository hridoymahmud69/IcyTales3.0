<script setup>
import AdminPage from '@/Components/Admin/AdminPage.vue';
import CouponEditor from '@/Components/Admin/Catalogue/CouponEditor.vue';
import { Button } from '@/Components/ui/button';
import { Link } from '@inertiajs/vue3';
import { Eye } from 'lucide-vue-next';

defineProps({
    coupon: { type: Object, required: true },
});
</script>

<template>
    <AdminPage
        :title="`Edit ${coupon.code}`"
        :description="`Used in ${coupon.uses} order${coupon.uses === 1 ? '' : 's'}.`"
        permission="manage catalogue"
        width="form"
    >
        <template #actions>
            <Button variant="outline" as-child>
                <Link :href="route('super_admin.coupons.show', coupon.id)">
                    <Eye class="mr-1 size-4" /> View details
                </Link>
            </Button>
        </template>

        <CouponEditor :coupon="coupon" />
    </AdminPage>
</template>
