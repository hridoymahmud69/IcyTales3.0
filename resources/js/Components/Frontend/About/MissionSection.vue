<script setup>
import PillButton from '@/Components/Frontend/PillButton.vue';
import {
    emphasize,
    isExternal,
    usePageContent,
} from '@/Composables/pageContent';

const content = usePageContent();
</script>

<template>
    <section class="bg-icy-purple relative overflow-hidden">
        <img
            src="/assets/frontend/about/mission.png"
            alt="Three friends laughing and holding ice cream cones"
            width="896"
            height="721"
            class="w-full object-cover object-left-top lg:absolute lg:inset-y-0 lg:right-0 lg:h-full lg:w-[48%]"
        />

        <div
            class="relative mx-auto max-w-[1140px] px-5 py-20 sm:px-[15px] lg:pt-[165px] lg:pb-[162px]"
        >
            <img
                src="/assets/frontend/about/mission-triangle.png"
                alt=""
                aria-hidden="true"
                width="47"
                height="52"
                class="pointer-events-none absolute top-[215px] left-[-220px] hidden min-[1500px]:block"
            />
            <img
                src="/assets/frontend/about/mission-cross.png"
                alt=""
                aria-hidden="true"
                width="44"
                height="46"
                class="pointer-events-none absolute top-[425px] left-[-255px] hidden min-[1500px]:block"
            />
            <img
                src="/assets/frontend/about/mission-wave.png"
                alt=""
                aria-hidden="true"
                width="78"
                height="70"
                class="pointer-events-none absolute top-[519px] left-[495px] hidden xl:block"
            />

            <div class="relative lg:w-[46%] xl:w-[510px]">
                <h2
                    class="font-berkshire text-[40px] leading-[1.07] text-white md:text-[52px] xl:text-[60px] xl:leading-16"
                    v-html="emphasize(content.mission_heading)"
                />
                <p
                    class="mt-6 text-[17px] leading-[30px] text-white md:text-[20px] md:leading-8 xl:mt-[37px]"
                >
                    {{ content.mission_text }}
                </p>
                <PillButton
                    v-if="content.mission_link"
                    :href="content.mission_link"
                    :external="isExternal(content.mission_link)"
                    class="mt-[42px] shadow-[0_3px_22px_3px_rgba(248,61,142,0.13)]"
                >
                    {{ content.mission_button }}
                </PillButton>
            </div>
        </div>
    </section>
</template>
