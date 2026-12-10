<script setup>
import AdminPage from '@/Components/Admin/AdminPage.vue';
import TestimonialEditor from '@/Components/Admin/Content/TestimonialEditor.vue';
import { Button } from '@/Components/ui/button';
import { Link } from '@inertiajs/vue3';
import { Eye } from 'lucide-vue-next';

defineProps({
    testimonial: { type: Object, required: true },
});
</script>

<template>
    <AdminPage
        :title="`Edit ${testimonial.name}`"
        permission="manage content"
        width="form"
    >
        <template #actions>
            <Button variant="outline" as-child>
                <Link
                    :href="
                        route('super_admin.testimonials.show', testimonial.id)
                    "
                >
                    <Eye class="mr-1 size-4" /> View details
                </Link>
            </Button>
        </template>

        <TestimonialEditor :testimonial="testimonial" />
    </AdminPage>
</template>
