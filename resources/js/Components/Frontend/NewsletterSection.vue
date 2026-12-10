<script setup>
import HoneypotField from '@/Components/Frontend/HoneypotField.vue';
import PillButton from '@/Components/Frontend/PillButton.vue';
import SectionHeading from '@/Components/Frontend/SectionHeading.vue';
import { fill, useBlock } from '@/Composables/pageContent';
import { useSite } from '@/Composables/useSite';
import { useSiteLinks } from '@/Composables/useSiteLinks';
import { Link, useForm } from '@inertiajs/vue3';
import { Check } from 'lucide-vue-next';
import { CheckboxIndicator, CheckboxRoot } from 'radix-vue';

const newsletter = useBlock('newsletter');

const { href } = useSiteLinks();
const { newsletterOffer } = useSite();

const form = useForm({ email: '', agree: false, website: '' }); // website: honeypot

const submit = () =>
    form.post(href('newsletter.subscribe'), {
        preserveScroll: true,
        onSuccess: () => form.reset(),
    });
</script>

<template>
    <section
        class="relative mx-auto max-w-[1140px] px-5 pt-20 pb-20 sm:px-[15px] xl:px-0 xl:pt-[142px] xl:pb-[152px]"
    >
        <div class="relative">
            <img
                src="/assets/frontend/common/deco-circle.png"
                alt=""
                aria-hidden="true"
                width="64"
                height="62"
                class="pointer-events-none absolute top-[245px] -left-7 hidden xl:block"
            />
            <img
                src="/assets/frontend/common/deco-triangle.png"
                alt=""
                aria-hidden="true"
                width="52"
                height="55"
                class="pointer-events-none absolute top-12 left-[1116px] hidden xl:block"
            />

            <SectionHeading
                :text="newsletter.heading"
                :subtitle="
                    newsletterOffer
                        ? fill(newsletter.subtitle_offer, {
                              offer: newsletterOffer,
                          })
                        : newsletter.subtitle
                "
                subtitle-class="xl:mt-7"
                break-class="hidden md:block"
            />

            <form
                class="relative mt-10 xl:mt-[55px]"
                novalidate
                @submit.prevent="submit"
            >
                <HoneypotField v-model="form.website" />
                <div
                    class="mx-auto flex max-w-[730px] flex-col gap-2.5 sm:flex-row"
                >
                    <label for="newsletter-email" class="sr-only"
                        >Email address</label
                    >
                    <input
                        id="newsletter-email"
                        v-model="form.email"
                        type="email"
                        autocomplete="email"
                        placeholder="Enter Your Email Address"
                        class="text-icy-ink shadow-icy-soft placeholder:text-icy-placeholder focus:ring-icy-pink/40 h-[62px] w-full rounded-[30px] border-none bg-white px-[27px] text-[14px] outline-none focus:ring-2 sm:w-[520px]"
                    />
                    <PillButton
                        type="submit"
                        weight="regular"
                        :disabled="form.processing"
                        class="w-full sm:w-[200px]"
                    >
                        Subscribe
                    </PillButton>
                </div>

                <div
                    class="text-icy-body mt-[37px] flex items-center justify-center gap-[9px] text-[14px] leading-5"
                >
                    <CheckboxRoot
                        id="newsletter-agree"
                        v-model:checked="form.agree"
                        class="bg-icy-check focus-visible:ring-icy-pink/40 data-[state=checked]:bg-icy-pink flex size-5 shrink-0 cursor-pointer items-center justify-center rounded-full text-white outline-none focus-visible:ring-2"
                    >
                        <CheckboxIndicator>
                            <Check class="size-3" :stroke-width="3.5" />
                        </CheckboxIndicator>
                    </CheckboxRoot>
                    <label for="newsletter-agree" class="cursor-pointer">
                        I agree to the
                        <Link
                            :href="href('privacy')"
                            class="border-icy-pink text-icy-pink border-b"
                            >Privacy Policy</Link
                        >.
                    </label>
                </div>

                <p
                    v-if="form.errors.email || form.errors.agree"
                    class="text-icy-pink mt-3 text-center text-[14px]"
                    role="alert"
                >
                    {{ form.errors.email ?? form.errors.agree }}
                </p>
            </form>
        </div>
    </section>
</template>
