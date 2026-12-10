<script setup>
import AdminPage from '@/Components/Admin/AdminPage.vue';
import SettingsGroupForm from '@/Components/Admin/SettingsGroupForm.vue';
import { Tabs, TabsContent, TabsList, TabsTrigger } from '@/Components/ui/tabs';
import { ref, watch } from 'vue';

const props = defineProps({
    // { general: { label, description, fields, values }, contact: …, … }
    groups: { type: Object, required: true },
    tab: { type: String, default: 'general' },
    coupons: { type: Array, default: () => [] },
});

const active = ref(props.tab);

// Keep the open tab in the URL, so saving (which redirects back) and reloading stay on it.
watch(active, (group) => {
    const url = new URL(window.location.href);
    url.searchParams.set('tab', group);
    window.history.replaceState(window.history.state, '', url);
});
</script>

<template>
    <AdminPage
        title="Site Settings"
        description="Shop details used across the storefront. Each tab saves on its own."
        permission="manage setting"
        width="form"
    >
        <Tabs v-model="active">
            <TabsList class="flex h-auto w-full flex-wrap justify-start">
                <TabsTrigger
                    v-for="(group, key) in groups"
                    :key="key"
                    :value="key"
                >
                    {{ group.label }}
                </TabsTrigger>
            </TabsList>

            <!-- Force-mounted so unsaved edits survive switching tabs. -->
            <TabsContent
                v-for="(group, key) in groups"
                :key="key"
                :value="key"
                force-mount
                class="mt-6 data-[state=inactive]:hidden"
            >
                <p
                    v-if="group.description"
                    class="mb-6 text-sm text-gray-600 dark:text-gray-400"
                >
                    {{ group.description }}
                </p>
                <SettingsGroupForm
                    :group="key"
                    :fields="group.fields"
                    :values="group.values"
                    :coupons="coupons"
                />
            </TabsContent>
        </Tabs>
    </AdminPage>
</template>
