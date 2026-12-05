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
    // Width of one slide per breakpoint (4 per view on desktop by default).
    itemClass: { type: String, default: 'sm:w-1/2 lg:w-1/3 xl:w-1/4' },
    dotsClass: { type: String, default: 'mt-11' },
});

const track = ref(null);
const pages = ref(1);
const page = ref(0);

const measure = () => {
    const el = track.value;
    if (!el) return;
    // ceil so a partial last page (e.g. 4 cards, 3 per view) still gets a dot.
    pages.value = Math.max(
        1,
        Math.ceil(el.scrollWidth / el.clientWidth - 0.01),
    );
    const atEnd = el.scrollLeft >= el.scrollWidth - el.clientWidth - 2;
    page.value = atEnd
        ? pages.value - 1
        : Math.min(pages.value - 1, Math.round(el.scrollLeft / el.clientWidth));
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
                :class="['w-full shrink-0 snap-start px-[15px]', itemClass]"
            >
                <slot :item="item" />
            </div>
        </div>
        <CarouselDots
            :class="dotsClass"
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
