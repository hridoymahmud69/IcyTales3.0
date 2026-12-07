<script setup>
const cards = [
    {
        title: 'Our Location',
        icon: 'icon-location.png',
        size: 35,
        lines: [{ text: '121 King Street, Melbourne Victoria 3000 Australia' }],
    },
    {
        title: 'Phone Number',
        icon: 'icon-phone.png',
        size: 35,
        lines: [
            { text: '(+61 3 8376 6284)', href: 'tel:+61383766284' },
            { text: '(+800 2345 6789)', href: 'tel:+80023456789' },
        ],
    },
    {
        title: 'Email us at',
        icon: 'icon-email.png',
        size: 32,
        lines: [
            {
                text: 'info@icedelights.com',
                href: 'mailto:info@icedelights.com',
            },
            {
                text: 'icedelights@gmail.com',
                href: 'mailto:icedelights@gmail.com',
            },
        ],
    },
];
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
                <img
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
                        <p v-else class="max-w-[198px]">{{ line.text }}</p>
                    </template>
                </div>
            </div>
        </li>
    </ul>
</template>
