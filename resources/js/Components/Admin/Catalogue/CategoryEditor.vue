<script setup>
import ImageInput from '@/Components/Admin/ImageInput.vue';
import InputError from '@/Components/InputError.vue';
import { Button } from '@/Components/ui/button';
import { Input } from '@/Components/ui/input';
import { Label } from '@/Components/ui/label';
import { Link, useForm } from '@inertiajs/vue3';

/**
 * Category fields shared by Category/Create and Category/Edit.
 */
const props = defineProps({
    category: { type: Object, default: null },
});

const editing = !!props.category;

const form = useForm({
    name: props.category?.name ?? '',
    slug: props.category?.slug ?? '',
    image: null,
    remove_image: false,
});

const submit = () => {
    if (editing) {
        // Files can't travel in a PUT: post with method spoofing.
        form.transform((data) => ({ ...data, _method: 'put' })).post(
            route('super_admin.categories.update', props.category.id),
            { forceFormData: true, preserveScroll: true },
        );
    } else {
        form.post(route('super_admin.categories.store'), {
            forceFormData: true,
            preserveScroll: true,
        });
    }
};
</script>

<template>
    <form class="space-y-6" @submit.prevent="submit">
        <div>
            <Label for="name">Name</Label>
            <Input
                id="name"
                v-model="form.name"
                class="mt-2"
                required
                autofocus
            />
            <InputError :message="form.errors.name" class="mt-2" />
        </div>

        <div>
            <Label for="slug">Slug</Label>
            <Input
                id="slug"
                v-model="form.slug"
                class="mt-2"
                placeholder="Generated from the name when left empty"
            />
            <p class="mt-1 text-xs text-gray-500">
                Used in shop filter links, e.g. /shop?categories[]=<span
                    class="font-mono"
                    >{{ form.slug || 'ice-cream' }}</span
                >
            </p>
            <InputError :message="form.errors.slug" class="mt-2" />
        </div>

        <ImageInput
            id="image"
            v-model="form.image"
            v-model:remove="form.remove_image"
            label="Image"
            :current="category?.image"
            :error="form.errors.image"
            removable
        />

        <div class="flex items-center gap-3">
            <Button type="submit" :disabled="form.processing">
                {{ editing ? 'Save changes' : 'Create category' }}
            </Button>
            <Button variant="ghost" as-child>
                <Link
                    :href="
                        category
                            ? route('super_admin.categories.show', category.id)
                            : route('super_admin.categories.index')
                    "
                    >Cancel</Link
                >
            </Button>
        </div>
    </form>
</template>
