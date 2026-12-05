<script setup>
import { ArrowUp } from 'lucide-vue-next';
import { onBeforeUnmount, onMounted, ref } from 'vue';

const visible = ref(false);
const onScroll = () => (visible.value = window.scrollY > 600);
const toTop = () => window.scrollTo({ top: 0, behavior: 'smooth' });

onMounted(() => {
    onScroll();
    window.addEventListener('scroll', onScroll, { passive: true });
});
onBeforeUnmount(() => window.removeEventListener('scroll', onScroll));
</script>

<template>
    <Transition
        enter-from-class="opacity-0 translate-y-3"
        leave-to-class="opacity-0 translate-y-3"
        enter-active-class="transition duration-300"
        leave-active-class="transition duration-300"
    >
        <button
            v-show="visible"
            type="button"
            class="bg-icy-pink shadow-icy-pink hover:bg-icy-purple fixed right-5 bottom-5 z-40 flex size-12 cursor-pointer items-center justify-center rounded-lg text-white transition-colors md:right-20 md:bottom-[60px] md:size-16"
            aria-label="Back to top"
            @click="toTop"
        >
            <ArrowUp class="size-[18px]" :stroke-width="3" />
        </button>
    </Transition>
</template>
