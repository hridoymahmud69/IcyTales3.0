<script setup>
import QuantityStepper from '@/Components/Frontend/QuantityStepper.vue';
import { amount } from '@/Composables/money';
import { useSiteLinks } from '@/Composables/useSiteLinks';
import { Link, router } from '@inertiajs/vue3';
import { X } from 'lucide-vue-next';
import { ref, watch } from 'vue';

const props = defineProps({
    line: { type: Object, required: true },
});

const { href } = useSiteLinks();

const quantity = ref(props.line.quantity);
const busy = ref(false);
watch(
    () => props.line.quantity,
    (value) => (quantity.value = value),
);

const visit = {
    preserveScroll: true,
    onStart: () => (busy.value = true),
    onFinish: () => (busy.value = false),
};

watch(quantity, (value) => {
    if (value === props.line.quantity) return;
    router.patch(
        href('cart.update', props.line.key),
        { quantity: value },
        visit,
    );
});

const remove = () => router.delete(href('cart.remove', props.line.key), visit);
</script>

<template>
    <tr class="border-icy-line border-b" :class="busy ? 'opacity-60' : ''">
        <td class="py-[30px] pr-4">
            <div class="flex items-center gap-[18px]">
                <Link
                    :href="href('shop.show', line.product.slug)"
                    class="flex size-[90px] shrink-0 items-center justify-center rounded-[10px]"
                    :style="{
                        backgroundColor: line.product.card_color ?? '#FFEEEE',
                    }"
                    tabindex="-1"
                    aria-hidden="true"
                >
                    <img
                        :src="line.product.image"
                        alt=""
                        class="max-h-[74px] w-auto object-contain"
                    />
                </Link>
                <div>
                    <Link
                        :href="href('shop.show', line.product.slug)"
                        class="text-icy-ink hover:text-icy-pink text-[16px] leading-5 font-semibold transition-colors"
                        >{{ line.product.name }}</Link
                    >
                    <dl class="mt-2.5 text-[12px] leading-[18px]">
                        <div v-if="line.color" class="flex gap-2">
                            <dt class="text-icy-body">Color:</dt>
                            <dd class="text-icy-ink font-semibold">
                                {{ line.color }}
                            </dd>
                        </div>
                        <div v-if="line.size" class="flex gap-2">
                            <dt class="text-icy-body">Size:</dt>
                            <dd class="text-icy-ink font-semibold">
                                {{ line.size }}
                            </dd>
                        </div>
                    </dl>
                </div>
            </div>
        </td>
        <td class="text-icy-pink px-3 text-center text-[15px] font-semibold">
            {{ amount(line.unit_price) }}$
        </td>
        <td class="px-3 text-center">
            <QuantityStepper
                v-model="quantity"
                size="sm"
                :label="`Quantity of ${line.product.name}`"
                :disabled="busy"
            />
        </td>
        <td class="text-icy-ink px-3 text-center text-[16px] font-semibold">
            {{ amount(line.line_total) }}
        </td>
        <td class="pl-3 text-right">
            <button
                type="button"
                class="text-icy-pink hover:bg-icy-pink inline-flex size-9 cursor-pointer items-center justify-center rounded-full border border-current transition-colors hover:border-transparent hover:text-white disabled:opacity-50"
                :disabled="busy"
                :aria-label="`Remove ${line.product.name} from cart`"
                @click="remove"
            >
                <X class="size-4" :stroke-width="3" />
            </button>
        </td>
    </tr>
</template>
