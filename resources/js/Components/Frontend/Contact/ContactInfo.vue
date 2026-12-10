<script setup>
import { telHref, useSite } from '@/Composables/useSite';
import { Clock } from 'lucide-vue-next';
import { computed } from 'vue';

// Site settings > Contact (the same values the footer shows).
const { contact, phones, emails } = useSite();

const cards = computed(() =>
    [
        {
            title: 'Our Location',
            icon: 'icon-location.png',
            size: 35,
            lines: [{ text: contact.value.address }],
        },
        {
            title: 'Phone Number',
            icon: 'icon-phone.png',
            size: 35,
            // The design shows numbers in brackets.
            lines: phones.value.map((number) => ({
                text: `(${number})`,
                href: telHref(number),
            })),
        },
        {
            title: 'Email us at',
            icon: 'icon-email.png',
            size: 32,
            lines: emails.value.map((address) => ({
                text: address,
                href: `mailto:${address}`,
            })),
        },
        {
            title: 'Opening Hours',
            iconComponent: Clock,
            lines: (contact.value.opening_hours ?? '')
                .split('\n')
                .map((text) => ({ text: text.trim() }))
                .filter((line) => line.text),
        },
    ].filter((card) => card.lines.some((line) => line.text)),
);
</script>

<template>
    <ul class="flex flex-col gap-[30px]">
        <li
            v-for="card in cards"
            :key="card.title"
            class="shadow-icy-soft flex min-h-[157px] gap-[30px] rounded-[20px] border border-white bg-white py-[35px] pr-5 pl-[30px]"
        >
            <span
                class="bg-icy-purple mt-[3px] flex size-[75px] shrink-0 items-center justify-center rounded-full pt-[2.6px]"
            >
                <component
                    :is="card.iconComponent"
                    v-if="card.iconComponent"
                    class="size-8 text-white"
                    :stroke-width="2.2"
                    aria-hidden="true"
                />
                <img
                    v-else
                    :src="`/assets/frontend/contact/${card.icon}`"
                    alt=""
                    aria-hidden="true"
                    :width="card.size"
                    :height="card.size"
                />
            </span>
            <div>
                <h3 class="text-icy-ink text-[20px] leading-6 font-bold">
                    {{ card.title }}
                </h3>
                <div class="text-icy-body mt-2 text-[16px] leading-6">
                    <template v-for="line in card.lines" :key="line.text">
                        <a
                            v-if="line.href"
                            :href="line.href"
                            class="hover:text-icy-pink block transition-colors"
                        >
                            {{ line.text }}
                        </a>
                        <p v-else class="max-w-[240px]">{{ line.text }}</p>
                    </template>
                </div>
            </div>
        </li>
    </ul>
</template>
