<script setup>
import HoneypotField from '@/Components/Frontend/HoneypotField.vue';
import PillButton from '@/Components/Frontend/PillButton.vue';
import { useSiteLinks } from '@/Composables/useSiteLinks';
import { useForm } from '@inertiajs/vue3';

const { href } = useSiteLinks();

const form = useForm({
    first_name: '',
    last_name: '',
    email: '',
    phone: '',
    message: '',
    website: '', // honeypot
});

const fields = [
    {
        name: 'first_name',
        label: 'First Name',
        type: 'text',
        autocomplete: 'given-name',
    },
    {
        name: 'last_name',
        label: 'Last Name',
        type: 'text',
        autocomplete: 'family-name',
    },
    {
        name: 'email',
        label: 'Email address',
        type: 'email',
        autocomplete: 'email',
    },
    { name: 'phone', label: 'Phone', type: 'tel', autocomplete: 'tel' },
];

const submit = () => {
    form.post(href('contact.store'), {
        preserveScroll: true,
        onSuccess: () => form.reset(),
    });
};

const inputClass =
    'border-icy-line text-icy-ink focus:border-icy-pink w-full rounded-[25px] border bg-white px-6 text-[16px] outline-none transition-colors';
</script>

<template>
    <form novalidate class="relative" @submit.prevent="submit">
        <HoneypotField v-model="form.website" />
        <div class="grid gap-x-[26px] gap-y-[22px] sm:grid-cols-2">
            <div v-for="field in fields" :key="field.name">
                <label
                    :for="`contact-${field.name}`"
                    class="text-icy-body block text-[16px] leading-4 font-medium"
                >
                    {{ field.label }}
                </label>
                <input
                    :id="`contact-${field.name}`"
                    v-model="form[field.name]"
                    :type="field.type"
                    :name="field.name"
                    :autocomplete="field.autocomplete"
                    :aria-invalid="!!form.errors[field.name]"
                    :class="[inputClass, 'mt-[18px] h-[51px]']"
                />
                <p
                    v-if="form.errors[field.name]"
                    class="text-icy-pink mt-1.5 text-[14px]"
                >
                    {{ form.errors[field.name] }}
                </p>
            </div>

            <div class="sm:col-span-2">
                <label
                    for="contact-message"
                    class="text-icy-body block text-[16px] leading-4 font-medium"
                >
                    Message
                </label>
                <textarea
                    id="contact-message"
                    v-model="form.message"
                    name="message"
                    rows="6"
                    :aria-invalid="!!form.errors.message"
                    :class="[
                        inputClass,
                        'mt-[18px] h-[179px] resize-none rounded-[15px] py-4',
                    ]"
                />
                <p
                    v-if="form.errors.message"
                    class="text-icy-pink mt-1.5 text-[14px]"
                >
                    {{ form.errors.message }}
                </p>
            </div>
        </div>

        <PillButton
            type="submit"
            :disabled="form.processing"
            class="mt-[39px] px-[43px]"
        >
            Submit Now
        </PillButton>
    </form>
</template>
