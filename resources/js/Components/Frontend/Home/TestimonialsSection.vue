<script setup>
import CarouselDots from '@/Components/Frontend/CarouselDots.vue';
import SectionHeading from '@/Components/Frontend/SectionHeading.vue';
import { Star } from 'lucide-vue-next';
import { onBeforeUnmount, onMounted, ref } from 'vue';

const testimonials = [
    {
        quote: 'Nemo enim ipsam voluptatem quia voluptas sit aspernatur aut odit aut fugit, sed quia consequuntur magni dolores eos qui ratione voluptatem sequi nesciunt. Neque porro quisquam est, qui dolorem ipsum quia dolor sit amet, consectetur adipisci velit.',
        name: 'Sophia Turner',
        role: 'Happy Customer',
    },
    {
        quote: 'Beatae vitae dicta sunt explicabo. Nemo enim ipsam voluptatem quia voluptas as pernatur aut odit aut fugit, sed beatae vitae dicta ripiscing elit, sed do euismod tempor incidunt. Labore et dolore magna aliqua ut enim ad minim adipiscing elit, sed do euismod tempor incidunt aut labore.',
        name: 'Kevin Andrew',
        role: 'Happy Customer',
    },
    {
        quote: 'Ut enim ad minima veniam, quis nostrum exercitationem ullam corporis suscipit laboriosam, nisi ut aliquid ex ea commodi consequatur. Quis autem vel eum iure reprehenderit qui in ea voluptate velit esse quam nihil molestiae consequatur.',
        name: 'Emma Collins',
        role: 'Happy Customer',
    },
];

// Floating customer portraits around the quote (positions from the 1140px design grid).
const avatars = [
    { n: 1, w: 106, left: -125, top: 203 },
    { n: 2, w: 88, left: -182, top: 459 },
    { n: 3, w: 92, left: 35, top: 335 },
    { n: 4, w: 109, left: 76, top: 522 },
    { n: 5, w: 102, left: 975, top: 153 },
    { n: 6, w: 105, left: 1217, top: 270 },
    { n: 7, w: 83, left: 1035, top: 355 },
    { n: 8, w: 106, left: 925, top: 546 },
];

const active = ref(1);
let timer;
const start = () => {
    clearInterval(timer);
    timer = setInterval(
        () => (active.value = (active.value + 1) % testimonials.length),
        7000,
    );
};
const select = (index) => {
    active.value = index;
    start();
};

onMounted(start);
onBeforeUnmount(() => clearInterval(timer));
</script>

<template>
    <section
        class="bg-icy-wash relative overflow-hidden pt-20 pb-24 xl:pt-[152px] xl:pb-[197px]"
    >
        <div
            class="pointer-events-none absolute top-[152px] left-1/2 hidden h-[546px] w-[1140px] -translate-x-1/2 xl:block"
        >
            <img
                v-for="avatar in avatars"
                :key="avatar.n"
                :src="`/assets/frontend/common/avatar-${avatar.n}.png`"
                alt=""
                aria-hidden="true"
                class="absolute h-auto"
                :style="{
                    width: `${avatar.w}px`,
                    left: `${avatar.left}px`,
                    top: `${avatar.top}px`,
                }"
            />
        </div>

        <div class="relative mx-auto max-w-[950px] px-5 sm:px-[15px]">
            <SectionHeading>
                Hear from Our <em>Happy</em><br class="hidden md:block" />
                <em>Ice Cream</em> Lovers
            </SectionHeading>

            <div
                class="relative mx-auto mt-12 max-w-[840px] text-center xl:mt-[138px]"
            >
                <img
                    src="/assets/frontend/common/quote.png"
                    alt=""
                    aria-hidden="true"
                    width="221"
                    height="205"
                    class="pointer-events-none absolute top-[-41px] left-1/2 -translate-x-1/2 opacity-[0.06]"
                />
                <div class="relative grid">
                    <Transition
                        v-for="(item, index) in testimonials"
                        :key="item.name"
                        enter-from-class="opacity-0"
                        leave-to-class="opacity-0"
                        enter-active-class="transition-opacity duration-500"
                        leave-active-class="transition-opacity duration-500"
                    >
                        <figure
                            v-show="index === active"
                            class="col-start-1 row-start-1"
                            :aria-hidden="index !== active"
                        >
                            <blockquote
                                class="text-icy-ink text-[17px] leading-[30px] font-medium md:text-[20px] md:leading-[34px]"
                            >
                                {{ item.quote }}
                            </blockquote>
                            <figcaption class="mt-[66px]">
                                <p
                                    class="text-icy-pink text-[18px] leading-[18px] font-bold"
                                >
                                    {{ item.name }}
                                </p>
                                <p
                                    class="text-icy-body mt-2.5 text-[14px] leading-[14px]"
                                >
                                    {{ item.role }}
                                </p>
                                <div
                                    class="mt-[18px] flex justify-center gap-[3px]"
                                    aria-label="5 out of 5 stars"
                                >
                                    <Star
                                        v-for="s in 5"
                                        :key="s"
                                        class="fill-icy-star text-icy-star size-[13px]"
                                        :stroke-width="0"
                                    />
                                </div>
                            </figcaption>
                        </figure>
                    </Transition>
                </div>
            </div>

            <CarouselDots
                class="mt-[44px]"
                :count="testimonials.length"
                :active="active"
                @select="select"
            />
        </div>
    </section>
</template>
