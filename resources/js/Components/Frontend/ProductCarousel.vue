<script setup>
import CarouselDots from '@/Components/Frontend/CarouselDots.vue';
import { onBeforeUnmount, onMounted, ref } from 'vue';

/**
 * Lightweight paged carousel built on CSS scroll-snap: one "page" is one
 * viewport of cards (4 on desktop), dots track the current page.
 */
defineProps({
    items: { type: Array, required: true },
    itemKey: { type: String, default: 'id' },
});

const track = ref(null);
const pages = ref(1);
const page = ref(0);

const measure = () => {
    const el = track.value;
    if (!el) return;
    pages.value = Math.max(1, Math.round(el.scrollWidth / el.clientWidth));
    page.value = Math.min(
        pages.value - 1,
        Math.round(el.scrollLeft / el.clientWidth),
    );
};

const goTo = (index) => {
    const el = track.value;
    if (!el) return;
    el.scrollTo({ left: index * el.clientWidth, behavior: 'smooth' });
};

let observer;
onMounted(() => {
    measure();
    observer = new ResizeObserver(measure);
    observer.observe(track.value);
});
onBeforeUnmount(() => observer?.disconnect());
</script>

<template>
    <div>
        <div
            ref="track"
            class="icy-carousel -mx-[15px] flex snap-x snap-mandatory overflow-x-auto scroll-smooth"
            @scroll.passive="measure"
        >
            <div
                v-for="item in items"
                :key="item[itemKey]"
                class="w-full shrink-0 snap-start px-[15px] sm:w-1/2 lg:w-1/3 xl:w-1/4"
            >
                <slot :item="item" />
            </div>
        </div>
        <CarouselDots
            class="mt-11"
            :count="pages"
            :active="page"
            @select="goTo"
        />
    </div>
</template>

<style scoped>
.icy-carousel {
    scrollbar-width: none;
}
.icy-carousel::-webkit-scrollbar {
    display: none;
}
</style>
