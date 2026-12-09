<script setup>
import HoneypotField from '@/Components/Frontend/HoneypotField.vue';
import IcyLogo from '@/Components/Frontend/IcyLogo.vue';
import { useSiteLinks } from '@/Composables/useSiteLinks';
import { Head, useForm, usePage } from '@inertiajs/vue3';
import { Facebook, Instagram, Linkedin, Pin, Twitter } from 'lucide-vue-next';
import { computed } from 'vue';

/**
 * Coming Soon (Figma "coming-soon", 1:3997): a full-screen page with no header
 * or footer, like the 404. The form joins the newsletter list, so subscribers
 * get the same welcome email and unsubscribe link as the main signup.
 */
const { href } = useSiteLinks();
const page = usePage();

// Submitting this "notify me" form is the consent the main form asks for with its checkbox.
const form = useForm({ email: '', agree: true, website: '' }); // website: honeypot

const submit = () =>
    form.post(href('newsletter.subscribe'), {
        preserveScroll: true,
        onSuccess: () => form.reset('email'),
    });

// There is no layout (and so no toaster) here: show the server's flash message inline.
const notice = computed(() => page.props.flash?.success ?? null);

// Font Awesome glyphs in the design → closest lucide icons (no Pinterest icon in lucide).
const socials = [
    { label: 'Facebook', icon: Facebook },
    { label: 'X (Twitter)', icon: Twitter },
    { label: 'Instagram', icon: Instagram },
    { label: 'LinkedIn', icon: Linkedin },
    { label: 'Pinterest', icon: Pin },
];
</script>

<template>
    <Head title="Coming Soon" />

    <main
        class="icy-site text-icy-ink bg-icy-wash-reverse flex min-h-screen items-center justify-center bg-white px-5 py-20 text-center antialiased sm:px-[15px]"
    >
        <div class="flex w-full max-w-[545px] flex-col items-center">
            <IcyLogo />

            <h1
                class="font-berkshire mt-12 text-[60px] leading-none sm:mt-[78px] sm:text-[90px] sm:whitespace-nowrap"
            >
                Coming Soon
            </h1>
            <p class="text-icy-body mt-6 text-[16px] leading-6">
                Be the first to know when our new site is live.
            </p>

            <form
                class="relative mt-4 w-full"
                novalidate
                @submit.prevent="submit"
            >
                <HoneypotField v-model="form.website" />
                <div
                    class="shadow-icy-soft focus-within:ring-icy-pink/40 flex h-[50px] w-full overflow-hidden rounded-full bg-white focus-within:ring-2"
                >
                    <label for="coming-soon-email" class="sr-only"
                        >Email address</label
                    >
                    <input
                        id="coming-soon-email"
                        v-model="form.email"
                        type="email"
                        autocomplete="email"
                        placeholder="Email Address"
                        :aria-invalid="!!form.errors.email"
                        aria-describedby="coming-soon-feedback"
                        class="placeholder:text-icy-placeholder text-icy-ink min-w-0 flex-1 border-none bg-transparent px-6 text-[14px] outline-none focus:ring-0"
                    />
                    <button
                        type="submit"
                        :disabled="form.processing"
                        class="bg-icy-pink hover:bg-icy-pink-hover w-[120px] shrink-0 cursor-pointer rounded-r-full text-[15px] font-normal text-white transition-colors disabled:opacity-70"
                    >
                        Submit
                    </button>
                </div>
                <p
                    id="coming-soon-feedback"
                    class="text-[14px] leading-5"
                    :class="
                        form.errors.email ? 'text-red-600' : 'text-icy-purple'
                    "
                    role="status"
                >
                    <span
                        v-if="form.errors.email || notice"
                        class="mt-3 block"
                        >{{ form.errors.email ?? notice }}</span
                    >
                </p>
            </form>

            <ul class="mt-[30px] flex gap-2.5">
                <li v-for="social in socials" :key="social.label">
                    <a
                        href="#"
                        class="border-icy-pink text-icy-pink hover:bg-icy-pink flex size-10 items-center justify-center rounded-full border transition-colors hover:text-white"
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
    </main>
</template>
