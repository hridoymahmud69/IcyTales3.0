<script setup>
import PillButton from '@/Components/Frontend/PillButton.vue';
import { useSiteLinks } from '@/Composables/useSiteLinks';

const { href } = useSiteLinks();
</script>

<template>
    <section class="relative overflow-hidden bg-white">
        <img
            src="/assets/frontend/home/relive-deco-02.png"
            alt=""
            aria-hidden="true"
            width="224"
            height="92"
            class="pointer-events-none absolute right-8 bottom-0 hidden xl:block"
        />
        <div
            class="relative mx-auto flex max-w-[1140px] flex-col-reverse px-5 pt-16 sm:px-[15px] xl:h-[732px] xl:flex-row xl:px-0 xl:pt-0"
        >
            <img
                src="/assets/frontend/common/deco-circle.png"
                alt=""
                aria-hidden="true"
                width="64"
                height="62"
                class="pointer-events-none absolute top-[466px] left-[-143px] hidden xl:block"
            />
            <img
                src="/assets/frontend/home/relive-deco-04.png"
                alt=""
                aria-hidden="true"
                width="84"
                height="23"
                class="pointer-events-none absolute top-[151px] left-[453px] z-10 hidden xl:block"
            />
            <img
                src="/assets/frontend/common/deco-triangle.png"
                alt=""
                aria-hidden="true"
                width="52"
                height="55"
                class="pointer-events-none absolute top-[302px] left-[1225px] hidden xl:block"
            />

            <!-- Figure -->
            <div
                class="relative mx-auto mt-12 w-full max-w-[460px] xl:mx-0 xl:mt-0 xl:w-[620px] xl:max-w-none"
            >
                <div
                    class="relative xl:absolute xl:bottom-0 xl:left-[-82px] xl:w-[619px]"
                >
                    <div
                        class="bg-icy-mist absolute bottom-[6.9%] left-[4.85%] aspect-square w-[93.4%] rounded-full"
                        aria-hidden="true"
                    />
                    <img
                        src="/assets/frontend/home/relive-image.png"
                        alt="Smiling girl enjoying an ice cream cone"
                        width="619"
                        height="724"
                        class="relative h-auto w-full"
                        loading="lazy"
                    />
                </div>
            </div>

            <!-- Copy -->
            <div class="xl:pt-[180px]">
                <h2
                    class="font-berkshire text-icy-ink text-[40px] leading-[1.07] md:text-[52px] xl:text-[60px] xl:leading-16"
                >
                    Relive the Sweet<br />Memories of Classic<br />
                    <span class="font-berkshire text-icy-pink">Ice Creams</span>
                </h2>
                <p
                    class="text-icy-body mt-6 max-w-[470px] text-[18px] leading-[30px] md:text-[20px] xl:mt-7"
                >
                    From rich chocolate fudge to creamy vanilla sundaes,
                    discover our menu of classic ice cream creations.
                </p>
                <PillButton :href="href('shop.index')" class="mt-8"
                    >Explore Our Menu</PillButton
                >
            </div>
        </div>
    </section>
</template>
