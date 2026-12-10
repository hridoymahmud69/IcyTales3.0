<script setup>
import AdminPage from '@/Components/Admin/AdminPage.vue';
import TeamMemberEditor from '@/Components/Admin/Content/TeamMemberEditor.vue';
import { Button } from '@/Components/ui/button';
import { Link } from '@inertiajs/vue3';
import { Eye } from 'lucide-vue-next';

defineProps({
    member: { type: Object, required: true },
});
</script>

<template>
    <AdminPage
        :title="`Edit ${member.name}`"
        permission="manage content"
        width="form"
    >
        <template #actions>
            <Button variant="outline" as-child>
                <Link :href="route('super_admin.team.show', member.id)">
                    <Eye class="mr-1 size-4" /> View details
                </Link>
            </Button>
        </template>

        <TeamMemberEditor :member="member" />
    </AdminPage>
</template>
