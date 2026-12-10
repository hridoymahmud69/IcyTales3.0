<script setup>
import HoneypotField from '@/Components/Frontend/HoneypotField.vue';
import PillButton from '@/Components/Frontend/PillButton.vue';
import { useSiteLinks } from '@/Composables/useSiteLinks';
import { router, useForm } from '@inertiajs/vue3';
import { Star } from 'lucide-vue-next';
import { ref } from 'vue';

/**
 * Reviews tab of the product page: approved reviews (paged) and the form to
 * write one. New reviews wait for an admin to approve them.
 */
const props = defineProps({
    product: { type: Object, required: true },
    // Laravel paginator: { data: [{ id, name, rating, body, date }], current_page, last_page, total }
    reviews: { type: Object, required: true },
});

const { href } = useSiteLinks();

const form = useForm({
    name: '',
    email: '',
    rating: 0,
    body: '',
    website: '', // honeypot
});

const hovered = ref(0);

const submit = () =>
    form.post(href('shop.reviews.store', props.product.slug), {
        preserveScroll: true,
        onSuccess: () => form.reset(),
    });

const goTo = (page) =>
    router.reload({
        only: ['reviews'],
        data: { reviews_page: page },
        preserveScroll: true,
    });

const inputClass =
    'border-icy-line text-icy-ink focus:border-icy-pink w-full rounded-[25px] border bg-white px-6 text-[16px] outline-none transition-colors';
</script>

<template>
    <div class="grid gap-12 lg:grid-cols-[minmax(0,1fr)_minmax(0,460px)]">
        <!-- Approved reviews -->
        <div>
            <p class="text-icy-ink text-[18px] font-semibold">
                <template v-if="reviews.total">
                    {{ reviews.total }}
                    {{ reviews.total === 1 ? 'review' : 'reviews' }} ·
                    {{ Number(product.rating).toFixed(1) }} out of 5
                </template>
                <template v-else>No reviews yet</template>
            </p>
            <p v-if="!reviews.total" class="text-icy-body mt-2">
                Be the first to tell others what you think of
                {{ product.name }}.
            </p>

            <ul class="mt-6 space-y-6">
                <li
                    v-for="review in reviews.data"
                    :key="review.id"
                    class="border-icy-line border-b pb-6 last:border-b-0"
                >
                    <div class="flex flex-wrap items-center gap-x-4 gap-y-1">
                        <span class="text-icy-ink font-semibold">{{
                            review.name
                        }}</span>
                        <span
                            class="flex gap-0.5"
                            role="img"
                            :aria-label="`Rated ${review.rating} out of 5`"
                        >
                            <Star
                                v-for="n in 5"
                                :key="n"
                                class="size-[14px]"
                                :class="
                                    n <= review.rating
                                        ? 'fill-icy-star text-icy-star'
                                        : 'text-icy-line'
                                "
                                :stroke-width="n <= review.rating ? 0 : 1.5"
                            />
                        </span>
                        <span class="text-icy-body text-[14px]">{{
                            review.date
                        }}</span>
                    </div>
                    <p
                        class="text-icy-body mt-2 whitespace-pre-line"
                        v-text="review.body"
                    />
                </li>
            </ul>

            <nav
                v-if="reviews.last_page > 1"
                class="mt-6 flex items-center gap-3"
                aria-label="Review pages"
            >
                <button
                    type="button"
                    class="hover:text-icy-pink cursor-pointer disabled:cursor-not-allowed disabled:opacity-40"
                    :disabled="reviews.current_page === 1"
                    @click="goTo(reviews.current_page - 1)"
                >
                    Newer
                </button>
                <span class="text-icy-body text-[14px]">
                    Page {{ reviews.current_page }} of {{ reviews.last_page }}
                </span>
                <button
                    type="button"
                    class="hover:text-icy-pink cursor-pointer disabled:cursor-not-allowed disabled:opacity-40"
                    :disabled="reviews.current_page === reviews.last_page"
                    @click="goTo(reviews.current_page + 1)"
                >
                    Older
                </button>
            </nav>
        </div>

        <!-- Write a review -->
        <form
            novalidate
            class="bg-icy-mist/40 relative rounded-[20px] p-6 sm:p-8"
            @submit.prevent="submit"
        >
            <HoneypotField v-model="form.website" />
            <h3 class="text-icy-ink text-[22px] font-semibold">
                Write a review
            </h3>
            <p class="text-icy-body mt-1 text-[14px]">
                Reviews are published after a quick check. Your email is never
                shown.
            </p>

            <fieldset class="mt-5">
                <legend class="text-icy-body text-[16px] font-medium">
                    Your rating
                </legend>
                <div class="relative mt-2 flex gap-1" @mouseleave="hovered = 0">
                    <label
                        v-for="n in 5"
                        :key="n"
                        class="cursor-pointer"
                        @mouseenter="hovered = n"
                    >
                        <input
                            v-model="form.rating"
                            type="radio"
                            name="rating"
                            :value="n"
                            class="peer sr-only"
                        />
                        <span class="sr-only"
                            >{{ n }} star{{ n === 1 ? '' : 's' }}</span
                        >
                        <Star
                            class="peer-focus-visible:ring-icy-pink size-7 rounded-sm transition-colors peer-focus-visible:ring-2"
                            :class="
                                n <= (hovered || form.rating)
                                    ? 'fill-icy-star text-icy-star'
                                    : 'text-icy-placeholder'
                            "
                            :stroke-width="1.5"
                            aria-hidden="true"
                        />
                    </label>
                </div>
                <p
                    v-if="form.errors.rating"
                    class="text-icy-pink mt-1.5 text-[14px]"
                >
                    {{ form.errors.rating }}
                </p>
            </fieldset>

            <div class="mt-5 grid gap-4 sm:grid-cols-2">
                <div>
                    <label
                        for="review-name"
                        class="text-icy-body block text-[16px] font-medium"
                        >Name</label
                    >
                    <input
                        id="review-name"
                        v-model="form.name"
                        type="text"
                        autocomplete="name"
                        :class="[inputClass, 'mt-2 h-[48px]']"
                        :aria-invalid="!!form.errors.name"
                    />
                    <p
                        v-if="form.errors.name"
                        class="text-icy-pink mt-1.5 text-[14px]"
                    >
                        {{ form.errors.name }}
                    </p>
                </div>
                <div>
                    <label
                        for="review-email"
                        class="text-icy-body block text-[16px] font-medium"
                        >Email</label
                    >
                    <input
                        id="review-email"
                        v-model="form.email"
                        type="email"
                        autocomplete="email"
                        :class="[inputClass, 'mt-2 h-[48px]']"
                        :aria-invalid="!!form.errors.email"
                    />
                    <p
                        v-if="form.errors.email"
                        class="text-icy-pink mt-1.5 text-[14px]"
                    >
                        {{ form.errors.email }}
                    </p>
                </div>
            </div>

            <div class="mt-4">
                <label
                    for="review-body"
                    class="text-icy-body block text-[16px] font-medium"
                    >Your review</label
                >
                <textarea
                    id="review-body"
                    v-model="form.body"
                    rows="4"
                    :class="[inputClass, 'mt-2 resize-y py-3']"
                    :aria-invalid="!!form.errors.body"
                />
                <p
                    v-if="form.errors.body"
                    class="text-icy-pink mt-1.5 text-[14px]"
                >
                    {{ form.errors.body }}
                </p>
            </div>

            <PillButton
                type="submit"
                size="sm"
                class="mt-6"
                :disabled="form.processing"
            >
                Submit Review
            </PillButton>
        </form>
    </div>
</template>
