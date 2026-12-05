<script setup>
import IcyLogo from '@/Components/Frontend/IcyLogo.vue';
import { footerNav, useSiteLinks } from '@/Composables/useSiteLinks';
import { Link } from '@inertiajs/vue3';
import {
    Facebook,
    Instagram,
    MailOpen,
    MapPin,
    Phone,
    Twitter,
} from 'lucide-vue-next';

const { href } = useSiteLinks();

const socials = [
    { label: 'Facebook', icon: Facebook, url: '#' },
    { label: 'X (Twitter)', icon: Twitter, url: '#' },
    { label: 'Instagram', icon: Instagram, url: '#' },
];
</script>

<template>
    <div class="bg-icy-purple relative overflow-hidden">
        <img
            src="/assets/frontend/common/footer-deco.png"
            alt=""
            aria-hidden="true"
            class="pointer-events-none absolute top-[93px] left-0 hidden w-[244px] opacity-10 md:block"
        />
        <div class="relative mx-auto max-w-[1140px] px-5 sm:px-[15px]">
            <div
                class="grid gap-10 pt-16 pb-12 sm:grid-cols-2 lg:flex lg:gap-0 lg:pt-[100px] lg:pb-[100px]"
            >
                <!-- Brand -->
                <div class="lg:mt-[16.5px] lg:w-[244px]">
                    <IcyLogo variant="footer" />
                </div>

                <!-- Navigation -->
                <div class="lg:w-[287px]">
                    <h3
                        class="text-[22px] leading-[22px] font-semibold text-white"
                    >
                        Navigation
                    </h3>
                    <div class="mt-[25px] flex">
                        <ul
                            v-for="(column, i) in footerNav"
                            :key="i"
                            class="space-y-3.5"
                            :class="i === 0 ? 'w-[104px]' : ''"
                        >
                            <li
                                v-for="link in column"
                                :key="link.label"
                                class="flex h-6 items-center"
                            >
                                <span
                                    class="bg-icy-pink size-[5px] rounded-full"
                                    aria-hidden="true"
                                />
                                <Link
                                    :href="href(link.route)"
                                    class="text-icy-lilac ml-[13px] text-[14px] leading-[14px] transition-colors hover:text-white"
                                >
                                    {{ link.label }}
                                </Link>
                            </li>
                        </ul>
                    </div>
                </div>

                <!-- Address & email -->
                <ul class="space-y-6 lg:w-[344px]">
                    <li class="flex gap-[22px]">
                        <span
                            class="flex size-[46px] shrink-0 items-center justify-center rounded-full bg-white/10 text-white"
                        >
                            <MapPin
                                class="text-icy-purple size-4 fill-white"
                                :stroke-width="2"
                            />
                        </span>
                        <div>
                            <p
                                class="pt-0.5 text-[16px] leading-4 font-semibold text-white"
                            >
                                Address:
                            </p>
                            <p
                                class="text-icy-lilac mt-2 max-w-[226px] text-[14px] leading-5"
                            >
                                121 King Street Melbourne, 3000, Australia
                            </p>
                        </div>
                    </li>
                    <li class="flex gap-[22px]">
                        <span
                            class="flex size-[46px] shrink-0 items-center justify-center rounded-full bg-white/10 text-white"
                        >
                            <MailOpen class="size-4" :stroke-width="2.4" />
                        </span>
                        <div>
                            <p
                                class="pt-0.5 text-[16px] leading-4 font-semibold text-white"
                            >
                                Email:
                            </p>
                            <a
                                href="mailto:info@example.com"
                                class="text-icy-lilac mt-2 block text-[14px] leading-5 hover:text-white"
                            >
                                info@example.com
                            </a>
                        </div>
                    </li>
                </ul>

                <!-- Phone & socials -->
                <div>
                    <div class="flex items-center gap-[18px]">
                        <Phone
                            class="size-[30px] shrink-0 fill-white text-white"
                            :stroke-width="0"
                        />
                        <div>
                            <a
                                href="tel:+123456780123"
                                class="block text-[20px] leading-5 font-bold text-white"
                            >
                                +123456780123
                            </a>
                            <p
                                class="text-icy-lilac mt-1.5 text-[14px] leading-5"
                            >
                                Got Questions? Call us 24/7
                            </p>
                        </div>
                    </div>
                    <ul class="mt-[30px] flex gap-[15px]">
                        <li v-for="social in socials" :key="social.label">
                            <a
                                :href="social.url"
                                class="hover:bg-icy-pink flex size-[46px] items-center justify-center rounded-full bg-white/10 text-white transition-colors"
                                :aria-label="social.label"
                            >
                                <component
                                    :is="social.icon"
                                    class="size-4"
                                    :stroke-width="2"
                                />
                            </a>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="border-t border-white/15 py-[18px] text-center">
                <p class="text-icy-lilac text-[12px] leading-3">
                    Copyright © {{ new Date().getFullYear() }} BlackRise Themes
                    Inc All rights reserved.
                </p>
            </div>
        </div>
    </div>
</template>
