<script setup>
import ProductReviews from '@/Components/Frontend/Product/ProductReviews.vue';
import { TabsContent, TabsList, TabsRoot, TabsTrigger } from 'reka-ui';
import { computed } from 'vue';

const props = defineProps({
    product: { type: Object, required: true },
    // Approved reviews (paginator), see ProductReviews.
    reviews: { type: Object, required: true },
});

const paragraphs = computed(() =>
    (props.product.description || props.product.short_description || '')
        .split(/\n{2,}/)
        .map((p) => p.trim())
        .filter(Boolean),
);

const details = computed(() =>
    [
        ['Category', props.product.category?.name],
        ['Colors', props.product.colors?.map((c) => c.name).join(', ')],
        ['Sizes', props.product.sizes?.join(', ')],
        ['Rating', `${Number(props.product.rating).toFixed(1)} / 5`],
    ].filter(([, value]) => value),
);

const trigger =
    'text-icy-ink data-[state=active]:text-icy-pink data-[state=active]:after:bg-icy-pink relative cursor-pointer pb-4 text-[18px] leading-5 font-semibold transition-colors after:absolute after:inset-x-0 after:-bottom-px after:h-0.5 after:bg-transparent hover:text-icy-pink';
</script>

<template>
    <TabsRoot
        default-value="description"
        class="border-icy-line border-b pb-10"
    >
        <TabsList
            class="border-icy-line flex flex-wrap gap-x-10 gap-y-3 border-b"
            aria-label="Product information"
        >
            <TabsTrigger value="description" :class="trigger"
                >Description</TabsTrigger
            >
            <TabsTrigger value="info" :class="trigger"
                >Additional Information</TabsTrigger
            >
            <TabsTrigger value="reviews" :class="trigger"
                >Reviews ({{ reviews.total }})</TabsTrigger
            >
        </TabsList>

        <TabsContent
            value="description"
            class="text-icy-body mt-7 flex flex-col gap-5 text-[16px] leading-7"
        >
            <p v-for="(paragraph, index) in paragraphs" :key="index">
                {{ paragraph }}
            </p>
        </TabsContent>

        <TabsContent value="info" class="mt-7">
            <dl
                class="text-icy-body grid max-w-[560px] grid-cols-[140px_1fr] gap-y-3 text-[16px] leading-6"
            >
                <template v-for="[label, value] in details" :key="label">
                    <dt class="text-icy-ink font-semibold">{{ label }}</dt>
                    <dd>{{ value }}</dd>
                </template>
            </dl>
        </TabsContent>

        <TabsContent value="reviews" class="mt-7 text-[16px] leading-7">
            <ProductReviews :product="product" :reviews="reviews" />
        </TabsContent>
    </TabsRoot>
</template>
