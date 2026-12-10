<script setup>
import ImageInput from '@/Components/Admin/ImageInput.vue';
import MoneyInput from '@/Components/Admin/MoneyInput.vue';
import RepeaterField from '@/Components/Admin/RepeaterField.vue';
import InputError from '@/Components/InputError.vue';
import { Button } from '@/Components/ui/button';
import { Input } from '@/Components/ui/input';
import { Label } from '@/Components/ui/label';
import { Switch } from '@/Components/ui/switch';
import { Textarea } from '@/Components/ui/textarea';
import { useForm } from '@inertiajs/vue3';
import { computed } from 'vue';

/**
 * One settings group (config/site_content.php) as a form: fields are drawn
 * from their definitions, so adding a field there needs no change here.
 */
const props = defineProps({
    group: { type: String, required: true },
    // { key: { type, label, help?, placeholder?, fields?, max? } }
    fields: { type: Object, required: true },
    values: { type: Object, required: true },
    // [{ code, label }] for "coupon" fields
    coupons: { type: Array, default: () => [] },
    // Where the form posts; defaults to the Site settings group route.
    action: { type: String, default: null },
});

const entries = computed(() => Object.entries(props.fields));
const imageKeys = Object.keys(props.fields).filter(
    (key) => props.fields[key].type === 'image',
);

const initial = {};
for (const [key, field] of Object.entries(props.fields)) {
    const value = props.values[key];
    if (field.type === 'image') {
        initial[key] = null; // new upload
        initial[`${key}_remove`] = false;
    } else if (field.type === 'repeater') {
        initial[key] = Array.isArray(value)
            ? value.map((row) => ({ ...row }))
            : [];
    } else if (field.type === 'boolean') {
        initial[key] = !!value;
    } else if (field.type === 'coupon') {
        initial[key] = value || null;
    } else if (field.type === 'money' || field.type === 'number') {
        initial[key] = value === null || value === '' ? null : Number(value);
    } else {
        initial[key] = value ?? '';
    }
}

const form = useForm(initial);

// RepeaterField takes [{ key, label, type, placeholder }].
const rowFields = (field) =>
    Object.entries(field.fields ?? {}).map(([key, sub]) => ({ key, ...sub }));

const submit = () => {
    const url =
        props.action ?? route('super_admin.settings.update', props.group);
    form.post(url, {
        preserveScroll: true,
        forceFormData: imageKeys.length > 0,
        onSuccess: () => {
            // Clear picked files; the saved image now comes back in `values`.
            for (const key of imageKeys) {
                form[key] = null;
                form[`${key}_remove`] = false;
            }
        },
    });
};
</script>

<template>
    <form class="space-y-6" @submit.prevent="submit">
        <template v-for="[key, field] in entries" :key="key">
            <ImageInput
                v-if="field.type === 'image'"
                :id="`${group}-${key}`"
                v-model="form[key]"
                v-model:remove="form[`${key}_remove`]"
                :label="field.label"
                :current="values[key]"
                :help="field.help"
                :error="form.errors[key]"
                removable
            />

            <RepeaterField
                v-else-if="field.type === 'repeater'"
                v-model="form[key]"
                :name="key"
                :label="field.label"
                :fields="rowFields(field)"
                :errors="form.errors"
                :max="field.max ?? 10"
                :help="field.help"
                :add-label="`Add ${field.label.toLowerCase().replace(/s$/, '')}`"
            />

            <MoneyInput
                v-else-if="field.type === 'money'"
                :id="`${group}-${key}`"
                v-model="form[key]"
                :label="field.label"
                :help="field.help"
                :error="form.errors[key]"
            />

            <div
                v-else-if="field.type === 'boolean'"
                class="flex items-start gap-3"
            >
                <Switch
                    :id="`${group}-${key}`"
                    v-model="form[key]"
                    class="mt-0.5"
                />
                <div>
                    <Label :for="`${group}-${key}`">{{ field.label }}</Label>
                    <p v-if="field.help" class="text-xs text-gray-500">
                        {{ field.help }}
                    </p>
                    <InputError :message="form.errors[key]" class="mt-2" />
                </div>
            </div>

            <div v-else>
                <Label :for="`${group}-${key}`">{{ field.label }}</Label>
                <Textarea
                    v-if="field.type === 'textarea'"
                    :id="`${group}-${key}`"
                    v-model="form[key]"
                    :placeholder="field.placeholder"
                    rows="3"
                    class="mt-2"
                />
                <select
                    v-else-if="field.type === 'coupon'"
                    :id="`${group}-${key}`"
                    v-model="form[key]"
                    class="border-input bg-background focus-visible:ring-ring mt-2 h-10 w-full rounded-md border px-3 text-sm focus-visible:ring-2 focus-visible:outline-hidden"
                >
                    <option :value="null">None</option>
                    <option
                        v-for="coupon in coupons"
                        :key="coupon.code"
                        :value="coupon.code"
                    >
                        {{ coupon.label }}
                    </option>
                </select>
                <Input
                    v-else
                    :id="`${group}-${key}`"
                    v-model="form[key]"
                    :type="
                        ['email', 'url', 'number'].includes(field.type)
                            ? field.type
                            : 'text'
                    "
                    :min="field.type === 'number' ? 0 : undefined"
                    :placeholder="field.placeholder"
                    class="mt-2"
                />
                <p v-if="field.help" class="mt-1 text-xs text-gray-500">
                    {{ field.help }}
                </p>
                <InputError :message="form.errors[key]" class="mt-2" />
            </div>
        </template>

        <div class="border-t pt-6">
            <Button type="submit" :disabled="form.processing">
                {{ form.processing ? 'Saving…' : 'Save changes' }}
            </Button>
        </div>
    </form>
</template>
