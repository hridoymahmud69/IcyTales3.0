<script setup>
import { Facebook, Instagram, Youtube } from 'lucide-vue-next';
import { computed } from 'vue';

const props = defineProps({
    member: { type: Object, required: true },
});

// Only the profiles the admin filled in (empty links are left out by the server).
const socials = computed(() =>
    [
        { key: 'facebook', label: 'Facebook', icon: Facebook },
        { key: 'instagram', label: 'Instagram', icon: Instagram },
        { key: 'youtube', label: 'YouTube', icon: Youtube },
    ].filter((social) => props.member.socials?.[social.key]),
);
</script>

<template>
    <article class="flex flex-col items-center text-center">
        <img
            :src="member.image"
            :alt="member.name"
            width="314"
            height="314"
            class="aspect-square w-full max-w-[314px] rounded-full object-cover"
            loading="lazy"
        />
        <h3 class="text-icy-heading mt-8 text-[22px] leading-[22px] font-bold">
            {{ member.name }}
        </h3>
        <p class="text-icy-body mt-2 text-[16px] leading-6">
            {{ member.role }}
        </p>
        <ul class="mt-4 flex items-center gap-[9px]">
            <li v-for="social in socials" :key="social.key">
                <a
                    :href="member.socials[social.key]"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="bg-icy-pink hover:bg-icy-purple flex size-[45px] items-center justify-center rounded-full text-white transition-colors"
                    :aria-label="`${member.name} on ${social.label}`"
                >
                    <component
                        :is="social.icon"
                        class="size-4"
                        :stroke-width="2.25"
                    />
                </a>
            </li>
        </ul>
    </article>
</template>
