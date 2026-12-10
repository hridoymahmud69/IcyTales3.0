<script setup>
import { Star } from 'lucide-vue-next';

defineProps({
    review: { type: Object, required: true },
});
</script>

<template>
    <figure
        class="border-icy-pink flex h-full min-h-[343px] flex-col rounded-[20px] border-b-2 bg-white px-[35px] pt-[51px] pb-[46px] shadow-[inset_0_2px_73px_2px_rgba(0,0,0,0.05)]"
    >
        <img
            src="/assets/frontend/review/quote-mark.png"
            alt=""
            aria-hidden="true"
            width="41"
            height="28"
        />
        <blockquote class="text-icy-body mt-[22px] text-[16px] leading-6">
            {{ review.quote }}
        </blockquote>
        <figcaption class="mt-auto flex items-start gap-[15px] pt-[21px]">
            <img
                v-if="review.avatar"
                :src="review.avatar"
                :alt="review.name"
                width="54"
                height="54"
                class="mt-[3px] ml-px size-[54px] shrink-0 rounded-full object-cover"
                loading="lazy"
            />
            <span
                v-else
                class="bg-icy-pink mt-[3px] ml-px flex size-[54px] shrink-0 items-center justify-center rounded-full text-[22px] font-bold text-white"
                aria-hidden="true"
                >{{ review.name.charAt(0) }}</span
            >
            <div>
                <div
                    class="flex h-6 items-center gap-[3px]"
                    role="img"
                    :aria-label="`Rated ${review.rating} out of 5`"
                >
                    <Star
                        v-for="n in review.rating"
                        :key="n"
                        class="size-[13px] fill-[#ffc045] text-[#ffc045]"
                        :stroke-width="0"
                    />
                </div>
                <p
                    class="text-icy-pink mt-[5px] text-[18px] leading-6 font-bold"
                >
                    {{ review.name }}
                </p>
                <p
                    v-if="review.role"
                    class="text-icy-body mt-[3px] text-[14px] leading-5"
                >
                    {{ review.role }}
                </p>
            </div>
        </figcaption>
    </figure>
</template>
