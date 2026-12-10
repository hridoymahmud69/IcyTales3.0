<script setup>
import SectionHeading from '@/Components/Frontend/SectionHeading.vue';
import TeamMemberCard from '@/Components/Frontend/TeamMemberCard.vue';
import { usePageContent } from '@/Composables/pageContent';
import { ArrowLeft, ArrowRight } from 'lucide-vue-next';
import { ref } from 'vue';

const content = usePageContent();

defineProps({
    // Active team members (admin > Content > Team).
    team: { type: Array, required: true },
});

const track = ref(null);

// Scroll one card at a time, wrapping around at either end.
const step = (direction) => {
    const el = track.value;
    if (!el) return;
    const card = el.firstElementChild?.offsetWidth ?? el.clientWidth;
    const max = el.scrollWidth - el.clientWidth;
    let left = el.scrollLeft + direction * card;
    if (left > max + 2) left = 0;
    if (left < -2) left = max;
    el.scrollTo({ left, behavior: 'smooth' });
};
</script>

<template>
    <section
        class="bg-icy-wash-reverse pt-20 pb-20 xl:pt-[142px] xl:pb-[142px]"
    >
        <div class="mx-auto max-w-[1140px] px-5 sm:px-[15px]">
            <SectionHeading
                :text="content.team_heading"
                :subtitle="content.team_subtitle"
            />

            <div class="relative mt-10 xl:mt-[50px]">
                <div
                    ref="track"
                    class="icy-carousel -mx-[15px] flex snap-x snap-mandatory overflow-x-auto scroll-smooth"
                >
                    <div
                        v-for="member in team"
                        :key="member.id"
                        class="w-full shrink-0 snap-start px-[15px] sm:w-1/2 lg:w-1/3"
                    >
                        <TeamMemberCard :member="member" />
                    </div>
                </div>

                <button
                    type="button"
                    class="text-icy-ink hover:text-icy-pink absolute top-[141px] left-0 flex size-10 cursor-pointer items-center justify-center rounded-full bg-white/80 transition-colors xl:-left-[60px] xl:bg-transparent"
                    aria-label="Previous team member"
                    @click="step(-1)"
                >
                    <ArrowLeft class="size-5" :stroke-width="2.5" />
                </button>
                <button
                    type="button"
                    class="text-icy-ink hover:text-icy-pink absolute top-[141px] right-0 flex size-10 cursor-pointer items-center justify-center rounded-full bg-white/80 transition-colors xl:-right-[60px] xl:bg-transparent"
                    aria-label="Next team member"
                    @click="step(1)"
                >
                    <ArrowRight class="size-5" :stroke-width="2.5" />
                </button>
            </div>
        </div>
    </section>
</template>

<style scoped>
.icy-carousel {
    scrollbar-width: none;
}
.icy-carousel::-webkit-scrollbar {
    display: none;
}
</style>
