<script setup>
import PageBanner from '@/Components/Frontend/PageBanner.vue';
import PillButton from '@/Components/Frontend/PillButton.vue';
import { useSiteLinks } from '@/Composables/useSiteLinks';
import FrontendLayout from '@/Layouts/FrontendLayout.vue';
import { Head, useForm } from '@inertiajs/vue3';

defineOptions({ layout: FrontendLayout });

const props = defineProps({
    email: { type: String, default: null },
    action: { type: String, default: null },
});

const { href } = useSiteLinks();
const form = useForm({});

const confirm = () => form.post(props.action);
</script>

<template>
    <Head title="Unsubscribe" />
    <PageBanner title="Newsletter" current="Unsubscribe" />

    <section class="px-5 py-20 sm:px-[15px] xl:py-[130px]">
        <div
            class="mx-auto flex max-w-[640px] flex-col items-center rounded-[20px] px-6 py-12 text-center shadow-[inset_0_2px_73px_2px_rgba(0,0,0,0.05)] sm:px-12"
        >
            <template v-if="email">
                <h2
                    class="font-berkshire text-icy-ink text-[36px] leading-tight"
                >
                    Leaving so soon?
                </h2>
                <p class="text-icy-body mt-4 text-[18px] leading-7">
                    Confirm below and
                    <strong class="text-icy-ink font-semibold">{{
                        email
                    }}</strong>
                    will no longer receive the IcyTales newsletter.
                </p>
                <div class="mt-8 flex flex-wrap justify-center gap-4">
                    <PillButton
                        size="sm"
                        :arrow="false"
                        :disabled="form.processing"
                        @click="confirm"
                    >
                        Yes, unsubscribe me
                    </PillButton>
                    <PillButton
                        :href="href('home')"
                        size="sm"
                        color="purple"
                        :arrow="false"
                    >
                        Keep me subscribed
                    </PillButton>
                </div>
            </template>
            <template v-else>
                <h2
                    class="font-berkshire text-icy-ink text-[36px] leading-tight"
                >
                    You're already unsubscribed
                </h2>
                <p class="text-icy-body mt-4 text-[18px] leading-7">
                    This email address is not on our newsletter list.
                </p>
                <PillButton :href="href('home')" size="sm" class="mt-8">
                    Back to Home
                </PillButton>
            </template>
        </div>
    </section>
</template>
