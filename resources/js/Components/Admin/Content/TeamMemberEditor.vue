<script setup>
import ImageInput from '@/Components/Admin/ImageInput.vue';
import InputError from '@/Components/InputError.vue';
import { Button } from '@/Components/ui/button';
import { Input } from '@/Components/ui/input';
import { Label } from '@/Components/ui/label';
import { Switch } from '@/Components/ui/switch';
import { Link, useForm } from '@inertiajs/vue3';

/**
 * Team member fields shared by TeamMember/Create and TeamMember/Edit.
 */
const props = defineProps({
    member: { type: Object, default: null },
});

const editing = !!props.member;

const socialFields = [
    { key: 'facebook', label: 'Facebook' },
    { key: 'instagram', label: 'Instagram' },
    { key: 'youtube', label: 'YouTube' },
];

const form = useForm({
    name: props.member?.name ?? '',
    role: props.member?.role ?? '',
    is_active: props.member?.is_active ?? true,
    socials: Object.fromEntries(
        socialFields.map(({ key }) => [
            key,
            props.member?.socials?.[key] ?? '',
        ]),
    ),
    photo: null,
    remove_photo: false,
});

const submit = () => {
    if (editing) {
        form.transform((data) => ({ ...data, _method: 'put' })).post(
            route('super_admin.team.update', props.member.id),
            { forceFormData: true, preserveScroll: true },
        );
    } else {
        form.post(route('super_admin.team.store'), {
            forceFormData: true,
            preserveScroll: true,
        });
    }
};
</script>

<template>
    <form class="space-y-6" @submit.prevent="submit">
        <div class="grid gap-6 sm:grid-cols-2">
            <div>
                <Label for="name">Name</Label>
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
                <Label for="role">Role</Label>
                <Input
                    id="role"
                    v-model="form.role"
                    class="mt-2"
                    maxlength="100"
                    placeholder="Shop Worker"
                />
                <InputError :message="form.errors.role" class="mt-2" />
            </div>
        </div>

        <ImageInput
            id="photo"
            v-model="form.photo"
            v-model:remove="form.remove_photo"
            label="Photo"
            :current="member?.photo"
            :error="form.errors.photo"
            help="Square, at least 314 × 314 px. Shown in a circle."
            removable
        />

        <fieldset class="space-y-4">
            <legend class="text-sm font-medium">Social links</legend>
            <p class="text-xs text-gray-500">
                Full profile URLs. Empty links are hidden on the card.
            </p>
            <div class="grid gap-4 sm:grid-cols-3">
                <div v-for="social in socialFields" :key="social.key">
                    <Label :for="`social-${social.key}`">{{
                        social.label
                    }}</Label>
                    <Input
                        :id="`social-${social.key}`"
                        v-model="form.socials[social.key]"
                        type="url"
                        class="mt-2"
                        placeholder="https://"
                    />
                    <InputError
                        :message="form.errors[`socials.${social.key}`]"
                        class="mt-2"
                    />
                </div>
            </div>
        </fieldset>

        <div class="flex items-start gap-3">
            <Switch id="is_active" v-model="form.is_active" class="mt-0.5" />
            <div>
                <Label for="is_active">Active</Label>
                <p class="text-xs text-gray-500">
                    Inactive members are hidden on the About and Team pages.
                </p>
            </div>
        </div>

        <div class="flex items-center gap-3 border-t pt-6">
            <Button type="submit" :disabled="form.processing">
                {{ editing ? 'Save changes' : 'Add member' }}
            </Button>
            <Button variant="ghost" as-child>
                <Link
                    :href="
                        member
                            ? route('super_admin.team.show', member.id)
                            : route('super_admin.team.index')
                    "
                    >Cancel</Link
                >
            </Button>
        </div>
    </form>
</template>
