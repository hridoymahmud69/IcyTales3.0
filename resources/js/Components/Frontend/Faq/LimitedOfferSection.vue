<script setup>
import PillButton from '@/Components/Frontend/PillButton.vue';
import { emphasize, fill, usePageContent } from '@/Composables/pageContent';
import { useSiteLinks } from '@/Composables/useSiteLinks';

const content = usePageContent();

defineProps({
    // { code, badge } of the FAQ offer coupon (Site settings > Store).
    offer: { type: Object, required: true },
});

const { href } = useSiteLinks();
</script>

<template>
    <section class="bg-icy-pink relative overflow-hidden">
        <img
            src="/assets/frontend/faq/offer-bg.jpg"
            alt=""
            aria-hidden="true"
            class="pointer-events-none absolute inset-0 size-full object-cover"
        />

        <div
            class="relative mx-auto max-w-[1140px] px-5 py-20 text-center text-white sm:px-[15px] xl:pt-[124px] xl:pb-[140px]"
        >
            <img
                src="/assets/frontend/faq/offer-left.png"
                alt=""
                aria-hidden="true"
                width="599"
                height="464"
                class="pointer-events-none absolute top-[134px] left-[-315px] hidden xl:block"
            />
            <img
                src="/assets/frontend/faq/offer-right.png"
                alt=""
                aria-hidden="true"
                width="492"
                height="549"
                class="pointer-events-none absolute top-[84px] left-[948px] hidden xl:block"
            />
            <img
                src="/assets/frontend/faq/offer-squiggle.png"
                alt=""
                aria-hidden="true"
                width="134"
                height="54"
                class="pointer-events-none absolute top-[152px] left-[170.5px] hidden xl:block"
            />
            <img
                src="/assets/frontend/faq/offer-wave.png"
                alt=""
                aria-hidden="true"
                width="78"
                height="70"
                class="pointer-events-none absolute top-[424px] left-[879.5px] hidden xl:block"
            />

            <div class="relative">
                <h2
                    class="font-berkshire text-[64px] leading-none md:text-[88px] xl:text-[112px] xl:leading-[112px]"
                    v-html="emphasize(content.offer_heading)"
                />
                <p
                    class="mt-8 text-[22px] leading-[30px] md:text-[30px] xl:mt-10"
                    v-html="
                        emphasize(
                            fill(content.offer_text, { badge: offer.badge }),
                            {
                                emClass: 'text-[#ffd800] not-italic',
                            },
                        )
                    "
                />
                <PillButton
                    :href="href('shop.index')"
                    color="purple"
                    class="shadow-icy-pink mt-9"
                >
                    {{ content.offer_button }}
                </PillButton>
                <p class="mt-6 text-[16px] leading-4">
                    Use code: {{ offer.code }} at checkout.
                </p>
            </div>
        </div>
    </section>
</template>
