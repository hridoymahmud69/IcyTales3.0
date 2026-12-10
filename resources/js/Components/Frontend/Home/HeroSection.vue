<script setup>
import PillButton from '@/Components/Frontend/PillButton.vue';
import { emphasize, usePageContent } from '@/Composables/pageContent';
import { useSiteLinks } from '@/Composables/useSiteLinks';

const content = usePageContent();

const { href } = useSiteLinks();
</script>

<template>
    <!-- Pulled up under the transparent header so the wash covers it, as in the design. -->
    <section
        class="relative -mt-[90px] overflow-hidden pt-[90px] xl:-mt-[114px] xl:pt-[114px]"
    >
        <div class="bg-icy-wash absolute inset-0" aria-hidden="true" />
        <img
            src="/assets/frontend/home/hero-deco-cone.png"
            alt=""
            aria-hidden="true"
            class="pointer-events-none absolute top-[90px] left-0 hidden w-[244px] opacity-10 md:block xl:top-[114px]"
        />

        <div
            class="relative mx-auto max-w-[1447px] px-5 pb-28 sm:px-[15px] xl:h-[920px] xl:pb-0 2xl:px-0"
        >
            <div class="relative z-10 pt-12 md:pt-20 xl:pt-[182px]">
                <p class="flex items-center gap-3">
                    <span
                        class="bg-icy-purple h-[3px] w-10 md:w-16"
                        aria-hidden="true"
                    />
                    <span
                        class="font-berkshire text-icy-ink text-[28px] leading-10 md:text-[40px]"
                    >
                        {{ content.hero_eyebrow }}
                    </span>
                </p>
                <h1
                    class="font-berkshire text-icy-heading mt-3.5 text-[56px] leading-[1] md:text-[84px] xl:-ml-2.5 xl:max-w-[842px] xl:text-[112px] xl:leading-[108px]"
                    v-html="
                        emphasize(content.hero_heading, {
                            emClass: 'font-berkshire text-icy-pink not-italic',
                        })
                    "
                />
                <p
                    class="text-icy-ink mt-6 max-w-[560px] text-[18px] leading-[30px] md:text-[22px] xl:mt-[28.5px]"
                >
                    {{ content.hero_text }}
                </p>
                <PillButton
                    :href="href('shop.index')"
                    color="purple"
                    class="mt-8 px-[37px] xl:mt-[33.5px]"
                >
                    {{ content.hero_button }}
                </PillButton>
            </div>

            <!-- Figure: soft grey disc behind the dripping cone -->
            <div
                class="relative mx-auto mt-16 w-full max-w-[460px] xl:absolute xl:right-[-8px] xl:bottom-[85px] xl:mt-0 xl:w-[46.2%] xl:max-w-[669px]"
            >
                <div
                    class="absolute right-0 bottom-[11.75%] aspect-square w-[108.8%] rounded-full bg-gradient-to-b from-white from-10% via-[rgba(190,190,190,0.75)] via-[32.8%] to-transparent"
                    aria-hidden="true"
                />
                <img
                    src="/assets/frontend/home/hero-banner.png"
                    alt="Scoops of ice cream with colourful drips in a waffle cone"
                    width="669"
                    height="783"
                    class="relative h-auto w-full"
                />
            </div>
        </div>

        <img
            src="/assets/frontend/home/hero-wave.png"
            alt=""
            aria-hidden="true"
            class="pointer-events-none absolute bottom-0 left-0 h-[60px] w-full md:h-[125px]"
        />
    </section>
</template>
