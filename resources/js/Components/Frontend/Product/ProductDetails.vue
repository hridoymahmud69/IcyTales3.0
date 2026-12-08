<script setup>
import PillButton from '@/Components/Frontend/PillButton.vue';
import QuantityStepper from '@/Components/Frontend/QuantityStepper.vue';
import { money } from '@/Composables/money';
import { useCart } from '@/Composables/useCart';
import { usePage } from '@inertiajs/vue3';
import { ArrowLeftRight, Heart, Star } from 'lucide-vue-next';
import { computed, ref, watch } from 'vue';

const props = defineProps({
    product: { type: Object, required: true },
});

const page = usePage();
const { addToCart } = useCart();

const color = ref(null);
const size = ref(null);
const quantity = ref(1);
const processing = ref(false);
const wished = ref(false);

// Reset the choices when navigating to another product.
watch(
    () => props.product.id,
    () => {
        color.value = props.product.colors?.[0]?.name ?? null;
        size.value = props.product.sizes?.[0] ?? null;
        quantity.value = 1;
    },
    { immediate: true },
);

const errors = computed(() => page.props.errors ?? {});
const stars = computed(() => Math.round(Number(props.product.rating)));

const submit = () => {
    addToCart(
        props.product,
        { quantity: quantity.value, color: color.value, size: size.value },
        {
            onStart: () => (processing.value = true),
            onFinish: () => (processing.value = false),
        },
    );
};

const optionLabel = 'text-icy-ink text-[17px] leading-5 font-bold';
</script>

<template>
    <div class="flex flex-col">
        <div class="flex items-center gap-1">
            <span class="sr-only">Rated {{ product.rating }} out of 5</span>
            <Star
                v-for="n in 5"
                :key="n"
                class="size-[13px]"
                :class="
                    n <= stars
                        ? 'fill-icy-star text-icy-star'
                        : 'fill-icy-dot text-icy-dot'
                "
                :stroke-width="0"
                aria-hidden="true"
            />
            <span
                class="text-icy-ink ml-0.5 text-[13px] font-semibold"
                aria-hidden="true"
                >({{ Number(product.rating).toFixed(1) }}/5)</span
            >
        </div>

        <h2 class="text-icy-heading mt-4 text-[30px] leading-9 font-semibold">
            {{ product.name }}
        </h2>

        <p class="mt-5 flex items-baseline gap-3">
            <del
                v-if="product.compare_at_price"
                class="text-[20px] text-[#a5a5a5]"
                ><span class="sr-only">Was </span
                >{{ money(product.compare_at_price) }}</del
            >
            <span class="text-icy-purple text-[28px] leading-8 font-bold"
                ><span v-if="product.compare_at_price" class="sr-only"
                    >Now </span
                >{{ money(product.price) }}</span
            >
        </p>

        <p class="text-icy-body mt-5 text-[16px] leading-7">
            {{ product.short_description }}
        </p>

        <form class="contents" @submit.prevent="submit">
            <fieldset v-if="product.colors?.length" class="mt-6">
                <legend :class="optionLabel">Color:</legend>
                <div class="mt-4 flex flex-wrap gap-2.5">
                    <label
                        v-for="option in product.colors"
                        :key="option.name"
                        class="border-icy-line has-checked:border-icy-ink has-focus-visible:ring-icy-pink/40 flex size-[34px] cursor-pointer items-center justify-center rounded-full border transition-colors has-focus-visible:ring-2"
                        :title="option.name"
                    >
                        <input
                            v-model="color"
                            type="radio"
                            name="color"
                            :value="option.name"
                            class="sr-only"
                        />
                        <span
                            class="size-5 rounded-full"
                            :style="{ backgroundColor: option.hex }"
                            aria-hidden="true"
                        ></span>
                        <span class="sr-only">{{ option.name }}</span>
                    </label>
                </div>
                <p v-if="errors.color" class="text-icy-pink mt-2 text-[14px]">
                    {{ errors.color }}
                </p>
            </fieldset>

            <fieldset v-if="product.sizes?.length" class="mt-6">
                <legend :class="optionLabel">Size:</legend>
                <div class="mt-4 flex flex-wrap gap-3">
                    <label
                        v-for="option in product.sizes"
                        :key="option"
                        class="border-icy-line text-icy-ink has-checked:border-icy-pink has-checked:bg-icy-pink has-focus-visible:ring-icy-pink/40 flex size-[42px] cursor-pointer items-center justify-center rounded-full border text-[16px] transition-colors has-checked:text-white has-focus-visible:ring-2"
                    >
                        <input
                            v-model="size"
                            type="radio"
                            name="size"
                            :value="option"
                            class="sr-only"
                        />
                        {{ option }}
                    </label>
                </div>
                <p v-if="errors.size" class="text-icy-pink mt-2 text-[14px]">
                    {{ errors.size }}
                </p>
            </fieldset>

            <hr class="border-icy-line mt-8" />

            <div class="mt-8 flex flex-wrap items-center gap-3">
                <QuantityStepper v-model="quantity" />
                <PillButton type="submit" size="sm" :disabled="processing">
                    Add to Cart
                </PillButton>
            </div>
            <p v-if="errors.quantity" class="text-icy-pink mt-2 text-[14px]">
                {{ errors.quantity }}
            </p>
        </form>

        <div
            class="text-icy-body mt-7 flex flex-wrap gap-x-14 gap-y-3 text-[15px]"
        >
            <button
                type="button"
                class="hover:text-icy-pink flex cursor-pointer items-center gap-2 transition-colors"
                :aria-pressed="wished"
                @click="wished = !wished"
            >
                <Heart
                    class="size-4"
                    :class="wished ? 'fill-icy-pink text-icy-pink' : ''"
                    :stroke-width="2"
                />
                {{ wished ? 'Added to wishlist' : 'Add to wishlist' }}
            </button>
            <button
                type="button"
                class="hover:text-icy-pink flex cursor-pointer items-center gap-2 transition-colors"
            >
                <ArrowLeftRight class="size-4" :stroke-width="2" />
                Compare
            </button>
        </div>
    </div>
</template>
