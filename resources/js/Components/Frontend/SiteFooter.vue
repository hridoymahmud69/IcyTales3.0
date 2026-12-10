<script setup>
import IcyLogo from '@/Components/Frontend/IcyLogo.vue';
import { telHref, useSite } from '@/Composables/useSite';
import { footerNav, useSiteLinks } from '@/Composables/useSiteLinks';
import { Link } from '@inertiajs/vue3';
import { MailOpen, MapPin, Phone } from 'lucide-vue-next';

const { href } = useSiteLinks();
// Site settings: the footer shows the first phone number and email address.
const { contact, socials, copyright, phones, emails } = useSite();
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
                                {{ contact.address }}
                            </p>
                        </div>
                    </li>
                    <li v-if="emails.length" class="flex gap-[22px]">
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
                                :href="`mailto:${emails[0]}`"
                                class="text-icy-lilac mt-2 block text-[14px] leading-5 break-all hover:text-white"
                            >
                                {{ emails[0] }}
                            </a>
                        </div>
                    </li>
                </ul>

                <!-- Phone & socials -->
                <div>
                    <div
                        v-if="phones.length"
                        class="flex items-center gap-[18px]"
                    >
                        <Phone
                            class="size-[30px] shrink-0 fill-white text-white"
                            :stroke-width="0"
                        />
                        <div>
                            <a
                                :href="telHref(phones[0])"
                                class="block text-[20px] leading-5 font-bold text-white"
                            >
                                {{ phones[0] }}
                            </a>
                            <p
                                v-if="contact.phone_note"
                                class="text-icy-lilac mt-1.5 text-[14px] leading-5"
                            >
                                {{ contact.phone_note }}
                            </p>
                        </div>
                    </div>
                    <ul
                        v-if="socials.length"
                        class="mt-[30px] flex flex-wrap gap-[15px]"
                    >
                        <li v-for="social in socials" :key="social.key">
                            <a
                                :href="social.url"
                                target="_blank"
                                rel="noopener noreferrer"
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

            <div
                v-if="copyright"
                class="border-t border-white/15 py-[18px] text-center"
            >
                <p class="text-icy-lilac text-[12px] leading-4">
                    {{ copyright }}
                </p>
            </div>
        </div>
    </div>
</template>
