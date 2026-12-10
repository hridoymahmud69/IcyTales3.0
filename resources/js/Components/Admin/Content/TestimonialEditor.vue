<script setup>
import ImageInput from '@/Components/Admin/ImageInput.vue';
import InputError from '@/Components/InputError.vue';
import { Button } from '@/Components/ui/button';
import { Input } from '@/Components/ui/input';
import { Label } from '@/Components/ui/label';
import { Switch } from '@/Components/ui/switch';
import { Textarea } from '@/Components/ui/textarea';
import { Link, useForm } from '@inertiajs/vue3';

/**
 * Testimonial fields shared by Testimonial/Create and Testimonial/Edit.
 */
const props = defineProps({
    testimonial: { type: Object, default: null },
});

const editing = !!props.testimonial;

const form = useForm({
    name: props.testimonial?.name ?? '',
    role: props.testimonial?.role ?? 'Happy Customer',
    quote: props.testimonial?.quote ?? '',
    rating: props.testimonial?.rating ?? 5,
    show_on_home: props.testimonial?.show_on_home ?? false,
    show_on_reviews: props.testimonial?.show_on_reviews ?? true,
    is_active: props.testimonial?.is_active ?? true,
    avatar: null,
    remove_avatar: false,
});

const submit = () => {
    if (editing) {
        // Files can't travel in a PUT: post with method spoofing.
        form.transform((data) => ({ ...data, _method: 'put' })).post(
            route('super_admin.testimonials.update', props.testimonial.id),
            { forceFormData: true, preserveScroll: true },
        );
    } else {
        form.post(route('super_admin.testimonials.store'), {
            forceFormData: true,
            preserveScroll: true,
        });
    }
};

const toggles = [
    {
        key: 'show_on_home',
        label: 'Show on the home page',
        help: 'In the testimonials slider.',
    },
    {
        key: 'show_on_reviews',
        label: 'Show on the Reviews page',
        help: 'In the reviews carousel, with the photo.',
    },
    {
        key: 'is_active',
        label: 'Active',
        help: 'Inactive testimonials are hidden everywhere.',
    },
];
</script>

<template>
    <form class="space-y-6" @submit.prevent="submit">
        <div class="grid gap-6 sm:grid-cols-2">
            <div>
                <Label for="name">Customer name</Label>
                <Input
                    id="name"
                    v-model="form.name"
                    class="mt-2"
                    maxlength="100"
                    required
                    autofocus
                />
                <InputError :message="form.errors.name" class="mt-2" />
            </div>
            <div>
                <Label for="role">Label under the name</Label>
                <Input
                    id="role"
                    v-model="form.role"
                    class="mt-2"
                    maxlength="100"
                    placeholder="Happy Customer"
                />
                <InputError :message="form.errors.role" class="mt-2" />
            </div>
        </div>

        <div>
            <Label for="quote">Quote</Label>
            <Textarea
                id="quote"
                v-model="form.quote"
                class="mt-2"
                rows="5"
                maxlength="1000"
                required
            />
            <p class="mt-1 text-xs text-gray-500">
                Plain text. Short quotes (under 200 characters) fit the Reviews
                cards best.
            </p>
            <InputError :message="form.errors.quote" class="mt-2" />
        </div>

        <div>
            <Label for="rating">Rating</Label>
            <select
                id="rating"
                v-model.number="form.rating"
                class="border-input bg-background focus-visible:ring-ring mt-2 h-10 w-40 rounded-md border px-3 text-sm focus-visible:ring-2 focus-visible:outline-hidden"
            >
                <option v-for="n in [5, 4, 3, 2, 1]" :key="n" :value="n">
                    {{ n }} star{{ n === 1 ? '' : 's' }}
                </option>
            </select>
            <InputError :message="form.errors.rating" class="mt-2" />
        </div>

        <ImageInput
            id="avatar"
            v-model="form.avatar"
            v-model:remove="form.remove_avatar"
            label="Photo"
            :current="testimonial?.avatar"
            :error="form.errors.avatar"
            help="Optional, square. Shown on the Reviews page; without one the card shows the initial."
            removable
        />

        <div class="space-y-4">
            <div
                v-for="toggle in toggles"
                :key="toggle.key"
                class="flex items-start gap-3"
            >
                <Switch
                    :id="toggle.key"
                    v-model="form[toggle.key]"
                    class="mt-0.5"
                />
                <div>
                    <Label :for="toggle.key">{{ toggle.label }}</Label>
                    <p class="text-xs text-gray-500">{{ toggle.help }}</p>
                </div>
            </div>
        </div>

        <div class="flex items-center gap-3 border-t pt-6">
            <Button type="submit" :disabled="form.processing">
                {{ editing ? 'Save changes' : 'Create testimonial' }}
            </Button>
            <Button variant="ghost" as-child>
                <Link
                    :href="
                        testimonial
                            ? route(
                                  'super_admin.testimonials.show',
                                  testimonial.id,
                              )
                            : route('super_admin.testimonials.index')
                    "
                    >Cancel</Link
                >
            </Button>
        </div>
    </form>
</template>
