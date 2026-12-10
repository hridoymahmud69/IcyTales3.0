<script setup>
import PillButton from '@/Components/Frontend/PillButton.vue';
import { money } from '@/Composables/money';
import { emphasize, fill, useBlock } from '@/Composables/pageContent';
import { useSiteLinks } from '@/Composables/useSiteLinks';
import { computed } from 'vue';

/**
 * Promotion banner. Everything it advertises comes from the promoted coupon
 * (config shop.promo_coupon); pages hide the banner when there is no promo.
 */
const props = defineProps({
    // { code, badge: "15%" | "৳50", min_subtotal, ends_at }
    promo: { type: Object, required: true },
    // Where "Get This Deal" leads (the Special Offers page itself links on to the shop).
    ctaRoute: { type: String, default: 'special-offers' },
});

const { href } = useSiteLinks();

// Wording from admin > Content > Pages > Summer Special banner.
const banner = useBlock('promo');

// "Use code: SUMMER50 at checkout[ on orders over $30.00]. [Ends August 31, 2027.]"
const codeLine = computed(() => {
    const { code, min_subtotal: min, ends_at: ends } = props.promo;
    const minimum = min ? ` on orders over ${money(min)}` : '';
    return `Use code: ${code} at checkout${minimum}.${ends ? ` Ends ${ends}.` : ''}`;
});
</script>

<template>
    <section class="bg-icy-purple relative overflow-hidden">
        <img
            src="/assets/frontend/home/special-bg.png"
            alt=""
            aria-hidden="true"
            class="pointer-events-none absolute inset-y-0 right-0 hidden h-full w-[51%] object-fill lg:block"
        />
        <img
            src="/assets/frontend/common/cone-outline.png"
            alt=""
            aria-hidden="true"
            width="222"
            height="369"
            class="pointer-events-none absolute top-[150px] right-0 hidden opacity-40 min-[1500px]:block"
        />

        <div
            class="relative mx-auto grid max-w-[1140px] px-5 py-20 sm:px-[15px] lg:block lg:h-[716px] lg:pt-[154px] lg:pb-0"
        >
            <img
                src="/assets/frontend/home/special-deco-34.png"
                alt=""
                aria-hidden="true"
                width="47"
                height="52"
                class="pointer-events-none absolute top-[254px] left-[-158px] hidden xl:block"
            />
            <img
                src="/assets/frontend/home/special-deco-35.png"
                alt=""
                aria-hidden="true"
                width="84"
                height="23"
                class="pointer-events-none absolute top-[418px] left-[-222px] hidden xl:block"
            />

            <div class="relative z-10">
                <h2
                    class="font-berkshire text-[64px] leading-none text-white md:text-[88px] xl:text-[112px] xl:leading-[112px]"
                    v-html="emphasize(banner.heading)"
                />
                <p
                    class="mt-6 text-[22px] leading-[30px] text-white md:text-[30px] xl:mt-10"
                >
                    {{ fill(banner.text, { badge: promo.badge }) }}
                </p>
                <div class="mt-9 flex flex-wrap items-center gap-x-3.5 gap-y-4">
                    <PillButton
                        :href="href(ctaRoute)"
                        class="shadow-[0_3px_22px_3px_rgba(248,61,142,0.13)]"
                    >
                        {{ banner.button }}
                    </PillButton>
                    <p class="text-[16px] leading-6 text-white">
                        {{ codeLine }}
                    </p>
                </div>
            </div>

            <!-- Offer artwork -->
            <div
                class="relative mx-auto mt-14 aspect-[563/538] w-full max-w-[460px] lg:absolute lg:top-[154px] lg:left-[527px] lg:mt-0 lg:aspect-auto lg:h-[538px] lg:w-[658px] lg:max-w-none"
            >
                <img
                    src="/assets/frontend/home/special-deco-36.png"
                    alt=""
                    aria-hidden="true"
                    width="265"
                    height="133"
                    class="pointer-events-none absolute top-[-42px] left-[68px] hidden lg:block"
                />
                <img
                    src="/assets/frontend/home/special-bowl.png"
                    alt="Bowl of chocolate and strawberry ice cream with sprinkles"
                    width="563"
                    height="538"
                    class="absolute top-0 right-0 h-full w-auto lg:top-[-40px] lg:left-[95px]"
                    loading="lazy"
                />
                <div
                    class="absolute top-0 left-0 flex size-[104px] flex-col items-center justify-center rounded-full border-4 border-[#f69c0c] bg-gradient-to-b from-[#fbab2a] to-[#ffc972] text-white lg:top-10 lg:size-[138px]"
                >
                    <span
                        class="font-oswald text-[34px] leading-[34px] font-semibold lg:text-[44px] lg:leading-[44px]"
                        >{{ promo.badge }}</span
                    >
                    <span
                        class="font-oswald text-[20px] leading-[20px] font-medium lg:text-[26px] lg:leading-[26px]"
                        >OFF</span
                    >
                </div>
            </div>
        </div>
    </section>
</template>
