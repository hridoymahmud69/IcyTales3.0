<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';

/**
 * Standard admin screen: layout, tab title, white card with a heading and an
 * actions slot (e.g. "Add product"), and the "no permission" fallback the
 * existing admin pages use.
 */
const props = defineProps({
    title: { type: String, required: true },
    description: { type: String, default: null },
    // Permission from page.props.auth.can required to see the content.
    permission: { type: String, default: null },
    // Forms and detail views sit in a centred, narrower card; tables use the full width.
    width: { type: String, default: 'wide' }, // wide | form
});

const page = usePage();
const allowed = computed(
    () => !props.permission || page.props.auth.can?.[props.permission] === true,
);
const t = (key) => page.props.lang?.[key] ?? key;
</script>

<template>
    <Head :title="title" />

    <AuthenticatedLayout>
        <div class="py-8">
            <div class="max-w-8xl mx-auto space-y-6 sm:px-6 lg:px-8">
                <div
                    v-if="allowed"
                    :class="[
                        'bg-white p-4 shadow-sm sm:rounded-lg sm:p-8 dark:bg-gray-800',
                        width === 'form' && 'mx-auto max-w-4xl',
                    ]"
                >
                    <div
                        class="flex flex-wrap items-start justify-between gap-4 pb-5"
                    >
                        <div>
                            <h2
                                class="text-1xl leading-none font-extrabold tracking-tight text-gray-900 md:text-2xl dark:text-white"
                            >
                                {{ title }}
                            </h2>
                            <p
                                v-if="description"
                                class="mt-2 text-sm text-gray-600 dark:text-gray-400"
                            >
                                {{ description }}
                            </p>
                        </div>
                        <div
                            v-if="$slots.actions"
                            class="flex flex-wrap items-center gap-2"
                        >
                            <slot name="actions" />
                        </div>
                    </div>

                    <slot />
                </div>
                <div
                    v-else
                    class="bg-white p-4 text-center shadow-sm sm:rounded-lg sm:p-8 dark:bg-gray-800"
                >
                    {{ t("You don't have permission") }}
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
