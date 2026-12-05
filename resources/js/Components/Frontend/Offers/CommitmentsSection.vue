<script setup>
import SectionHeading from '@/Components/Frontend/SectionHeading.vue';

const columns = [
    [
        {
            title: 'Free Shipping',
            text: 'Enjoy the convenience of free shipping on all orders!',
            icon: 'commitment-icon-1.png',
            size: [35, 35],
            color: 'bg-icy-pink',
        },
        {
            title: 'Unique Packaging',
            text: 'Experience our commitment to uniqueness with every order.',
            icon: 'commitment-icon-2.png',
            size: [31, 31],
            color: 'bg-icy-purple',
        },
    ],
    [
        {
            title: '100% Money Back',
            text: 'Rest assured with our money-back guarantee at any time.',
            icon: 'commitment-icon-3.png',
            size: [38, 30],
            color: 'bg-icy-purple',
        },
        {
            title: 'Fast Delivery',
            text: 'Experience swift and efficiently reliable delivery with us',
            icon: 'commitment-icon-4.png',
            size: [32, 32],
            color: 'bg-icy-pink',
        },
    ],
];
</script>

<template>
    <section
        class="bg-icy-wash-reverse pt-20 pb-20 xl:pt-[142px] xl:pb-[146px]"
    >
        <div class="mx-auto max-w-[1140px] px-5 sm:px-[15px]">
            <SectionHeading
                subtitle="Exceeding expectations with every promise we make."
            >
                Our <em>Commitments</em> to You
            </SectionHeading>

            <div
                class="mt-10 grid gap-[28px] sm:grid-cols-2 lg:grid-cols-[255px_1fr_255px] lg:items-center xl:mt-[58px]"
            >
                <template v-for="(column, index) in columns" :key="index">
                    <ul
                        class="flex flex-col gap-[28px]"
                        :class="index === 1 ? 'lg:order-3' : ''"
                    >
                        <li
                            v-for="item in column"
                            :key="item.title"
                            class="flex h-[261px] flex-col items-center rounded-[20px] border border-white bg-white px-[27px] pt-[30px] text-center"
                        >
                            <span
                                class="flex size-[75px] shrink-0 items-center justify-center rounded-full pt-[2.6px]"
                                :class="item.color"
                            >
                                <img
                                    :src="`/assets/frontend/offers/${item.icon}`"
                                    alt=""
                                    aria-hidden="true"
                                    :width="item.size[0]"
                                    :height="item.size[1]"
                                />
                            </span>
                            <h3
                                class="text-icy-ink mt-5 text-[20px] leading-6 font-bold"
                            >
                                {{ item.title }}
                            </h3>
                            <p
                                class="text-icy-body mt-2 max-w-[201px] text-[16px] leading-6"
                            >
                                {{ item.text }}
                            </p>
                        </li>
                    </ul>
                </template>

                <div
                    class="relative hidden justify-center lg:order-2 lg:flex xl:-translate-x-[13px]"
                >
                    <span
                        aria-hidden="true"
                        class="absolute top-[70px] left-1/2 size-[456px] -translate-x-1/2 rounded-full bg-[#faebe1] max-xl:top-1/2 max-xl:size-[340px] max-xl:-translate-y-1/2"
                    />
                    <img
                        src="/assets/frontend/offers/commitment-image.png"
                        alt="Ice cream cone with strawberries and chocolate drizzle"
                        width="389"
                        height="644"
                        class="relative h-auto w-full max-w-[389px]"
                    />
                </div>
            </div>
        </div>
    </section>
</template>
