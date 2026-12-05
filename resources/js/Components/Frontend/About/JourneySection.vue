<script setup>
import PillButton from '@/Components/Frontend/PillButton.vue';
import SectionHeading from '@/Components/Frontend/SectionHeading.vue';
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
                <SectionHeading align="left">
                    Our <em>Journey</em> Began<br />
                    With a Simple Dream
                </SectionHeading>
                <p
                    class="text-icy-body mt-6 text-[17px] leading-[30px] md:text-[20px] md:leading-8 xl:mt-9"
                >
                    Our goal is to make the best ice cream using only the
                    finest, natural ingredients. From rich, creamy classics to
                    adventurous new creations, every flavor is meticulously
                    crafted in-house to ensure the highest quality and
                    freshness.
                </p>
                <p
                    class="text-icy-body mt-[18px] text-[17px] leading-[30px] md:text-[20px] md:leading-8"
                >
                    We take pride in offering a diverse range of options,
                    including dairy-free, vegan, and gluten-free choices, so
                    everyone can find their perfect scoop.
                </p>
                <PillButton href="#" class="mt-[38px]">Read More</PillButton>
            </div>
        </div>
    </section>
</template>
