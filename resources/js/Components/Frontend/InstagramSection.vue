<script setup>
import SectionHeading from '@/Components/Frontend/SectionHeading.vue';
import { useBlock } from '@/Composables/pageContent';
import { useSite } from '@/Composables/useSite';
import { computed } from 'vue';

const instagram = useBlock('instagram');

const { site } = useSite();
// Posts link to the Instagram profile from Site settings; without one they are plain images.
const profile = computed(() => site.value.social?.instagram || null);

const posts = [1, 2, 3, 4, 5].map(
    (n) => `/assets/frontend/common/instagram-${n}.jpg`,
);
</script>

<template>
    <section
        class="bg-icy-wash-reverse overflow-hidden pt-20 pb-24 xl:pt-[142px] xl:pb-[185px]"
    >
        <div class="relative mx-auto max-w-[1447px] px-5 sm:px-[15px]">
            <SectionHeading
                :text="instagram.heading"
                :subtitle="instagram.subtitle"
                subtitle-class="xl:mt-7"
            />

            <div class="relative mt-10 xl:mt-[50px]">
                <span
                    class="bg-icy-pink absolute top-[-46px] left-[-40px] hidden size-[129px] rounded-full xl:block"
                    aria-hidden="true"
                />
                <span
                    class="bg-icy-purple absolute right-[-43px] bottom-[-47px] hidden size-[129px] rounded-full xl:block"
                    aria-hidden="true"
                />
                <ul
                    class="relative grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-5 xl:gap-[25.36px]"
                >
                    <li
                        v-for="(src, i) in posts"
                        :key="src"
                        :class="i === 4 ? 'hidden sm:block' : ''"
                    >
                        <component
                            :is="profile ? 'a' : 'div'"
                            :href="profile"
                            :target="profile ? '_blank' : null"
                            :rel="profile ? 'noopener noreferrer' : null"
                            class="group block aspect-[263/326] overflow-hidden rounded-[22px] bg-black"
                            :aria-label="profile ? 'View on Instagram' : null"
                        >
                            <img
                                :src="src"
                                alt=""
                                class="size-full rounded-[20px] object-cover transition-transform duration-500 group-hover:scale-105"
                                loading="lazy"
                            />
                        </component>
                    </li>
                </ul>
            </div>
        </div>
    </section>
</template>
