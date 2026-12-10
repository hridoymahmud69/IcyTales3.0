<script setup>
import InputError from '@/Components/InputError.vue';
import { Button } from '@/Components/ui/button';
import { Input } from '@/Components/ui/input';
import { Label } from '@/Components/ui/label';
import { Switch } from '@/Components/ui/switch';
import { Textarea } from '@/Components/ui/textarea';
import { Link, useForm } from '@inertiajs/vue3';

/**
 * FAQ fields shared by Faq/Create and Faq/Edit.
 */
const props = defineProps({
    faq: { type: Object, default: null },
});

const editing = !!props.faq;

const form = useForm({
    question: props.faq?.question ?? '',
    answer: props.faq?.answer ?? '',
    is_active: props.faq?.is_active ?? true,
});

const submit = () => {
    if (editing) {
        form.put(route('super_admin.faqs.update', props.faq.id), {
            preserveScroll: true,
        });
    } else {
        form.post(route('super_admin.faqs.store'), { preserveScroll: true });
    }
};
</script>

<template>
    <form class="space-y-6" @submit.prevent="submit">
        <div>
            <Label for="question">Question</Label>
            <Input
                id="question"
                v-model="form.question"
                class="mt-2"
                maxlength="255"
                required
                autofocus
            />
            <InputError :message="form.errors.question" class="mt-2" />
        </div>

        <div>
            <Label for="answer">Answer</Label>
            <Textarea
                id="answer"
                v-model="form.answer"
                class="mt-2"
                rows="6"
                maxlength="3000"
                required
            />
            <p class="mt-1 text-xs text-gray-500">
                Plain text; line breaks are kept.
            </p>
            <InputError :message="form.errors.answer" class="mt-2" />
        </div>

        <div class="flex items-start gap-3">
            <Switch id="is_active" v-model="form.is_active" class="mt-0.5" />
            <div>
                <Label for="is_active">Active</Label>
                <p class="text-xs text-gray-500">
                    Inactive questions are hidden on the FAQ page.
                </p>
            </div>
        </div>

        <div class="flex items-center gap-3 border-t pt-6">
            <Button type="submit" :disabled="form.processing">
                {{ editing ? 'Save changes' : 'Add question' }}
            </Button>
            <Button variant="ghost" as-child>
                <Link
                    :href="
                        faq
                            ? route('super_admin.faqs.show', faq.id)
                            : route('super_admin.faqs.index')
                    "
                    >Cancel</Link
                >
            </Button>
        </div>
    </form>
</template>
