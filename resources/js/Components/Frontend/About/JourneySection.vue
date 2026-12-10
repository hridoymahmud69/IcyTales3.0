<script setup>
import PillButton from '@/Components/Frontend/PillButton.vue';
import SectionHeading from '@/Components/Frontend/SectionHeading.vue';
import {
    isExternal,
    paragraphs,
    usePageContent,
} from '@/Composables/pageContent';

const content = usePageContent();
</script>

<template>
    <section class="relative overflow-hidden py-20 xl:pt-[147px] xl:pb-[149px]">
        <img
            src="/assets/frontend/common/cone-outline.png"
            alt=""
            aria-hidden="true"
            width="222"
            height="369"
            class="pointer-events-none absolute top-[calc(50%-26.5px)] right-0 hidden -translate-y-1/2 opacity-10 min-[1500px]:block"
        />

        <div
            class="relative mx-auto flex max-w-[1140px] flex-col items-center gap-12 px-5 sm:px-[15px] lg:flex-row lg:gap-10 xl:gap-0"
        >
            <img
                src="/assets/frontend/about/journey.jpg"
                alt="Smiling staff member serving ice cream cones to a customer"
                width="590"
                height="590"
                class="aspect-square w-full max-w-[420px] shrink-0 rounded-full object-cover lg:max-w-[460px] xl:-ml-[146px] xl:max-w-[590px]"
            />

            <div class="lg:ml-auto lg:w-[565px]">
                <SectionHeading :text="content.journey_heading" align="left" />
                <p
                    v-for="(text, index) in paragraphs(content.journey_text)"
                    :key="index"
                    :class="[
                        'text-icy-body text-[17px] leading-[30px] md:text-[20px] md:leading-8',
                        index === 0 ? 'mt-6 xl:mt-9' : 'mt-[18px]',
                    ]"
                >
                    {{ text }}
                </p>
                <PillButton
                    v-if="content.journey_link"
                    :href="content.journey_link"
                    :external="isExternal(content.journey_link)"
                    class="mt-[38px]"
                    >{{ content.journey_button }}</PillButton
                >
            </div>
        </div>
    </section>
</template>
