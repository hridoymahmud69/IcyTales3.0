<script setup>
import AdminPage from '@/Components/Admin/AdminPage.vue';
import SettingsGroupForm from '@/Components/Admin/SettingsGroupForm.vue';
import { Button } from '@/Components/ui/button';
import { cn } from '@/lib/utils';
import { Link } from '@inertiajs/vue3';
import { ExternalLink } from 'lucide-vue-next';
import { computed } from 'vue';

const props = defineProps({
    // [{ key, label, shared }] in picker order
    pages: { type: Array, required: true },
    current: { type: String, required: true },
    // { label, description, fields, values } of the page being edited
    group: { type: Object, required: true },
    viewUrl: { type: String, default: null },
});

const sections = computed(() => [
    { title: 'Pages', items: props.pages.filter((page) => !page.shared) },
    {
        title: 'Shared sections',
        items: props.pages.filter((page) => page.shared),
    },
]);
</script>

<template>
    <AdminPage
        title="Pages"
        description="The words on each storefront page. Pick a page, edit its text and save."
        permission="manage content"
    >
        <div class="grid gap-8 lg:grid-cols-[220px_1fr]">
            <nav aria-label="Pages" class="space-y-6">
                <div v-for="section in sections" :key="section.title">
                    <p
                        class="mb-2 px-3 text-xs font-semibold tracking-wide text-gray-500 uppercase"
                    >
                        {{ section.title }}
                    </p>
                    <ul class="space-y-1">
                        <li v-for="page in section.items" :key="page.key">
                            <Link
                                :href="
                                    route('super_admin.pages.index', {
                                        page: page.key,
                                    })
                                "
                                preserve-scroll
                                :aria-current="
                                    page.key === current ? 'page' : undefined
                                "
                                :class="
                                    cn(
                                        'block rounded-md px-3 py-2 text-sm hover:bg-gray-100 dark:hover:bg-gray-800',
                                        page.key === current &&
                                            'bg-gray-100 font-medium dark:bg-gray-800',
                                    )
                                "
                            >
                                {{ page.label }}
                            </Link>
                        </li>
                    </ul>
                </div>
            </nav>

            <section class="max-w-3xl rounded-lg border p-6">
                <div
                    class="mb-6 flex flex-wrap items-start justify-between gap-4"
                >
                    <div>
                        <h2 class="text-lg font-semibold">{{ group.label }}</h2>
                        <p
                            v-if="group.description"
                            class="mt-1 text-sm text-gray-600 dark:text-gray-400"
                        >
                            {{ group.description }}
                        </p>
                    </div>
                    <Button v-if="viewUrl" variant="outline" size="sm" as-child>
                        <a :href="viewUrl" target="_blank" rel="noopener">
                            View page <ExternalLink class="ml-1 size-4" />
                        </a>
                    </Button>
                </div>

                <!-- Keyed by page so switching pages starts a fresh form. -->
                <SettingsGroupForm
                    :key="current"
                    :group="current"
                    :fields="group.fields"
                    :values="group.values"
                    :action="route('super_admin.pages.update', current)"
                />
            </section>
        </div>
    </AdminPage>
</template>
