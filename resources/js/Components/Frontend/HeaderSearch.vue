<script setup>
import {
    Dialog,
    DialogContent,
    DialogDescription,
    DialogTitle,
    DialogTrigger,
} from '@/Components/ui/dialog';
import { useSiteLinks } from '@/Composables/useSiteLinks';
import { router } from '@inertiajs/vue3';
import { Search } from 'lucide-vue-next';
import { ref } from 'vue';

/**
 * Header search: a dialog whose form opens the shop filtered by the term
 * (shop.index?q=…, the same search as the shop sidebar).
 */
const { href } = useSiteLinks();

const open = ref(false);
const term = ref('');

const submit = () => {
    const q = term.value.trim();
    if (!q) return;
    open.value = false;
    router.get(href('shop.index'), { q });
};
</script>

<template>
    <Dialog v-model:open="open">
        <DialogTrigger as-child>
            <button type="button" class="cursor-pointer" aria-label="Search">
                <img
                    src="/assets/frontend/common/search.png"
                    alt=""
                    width="20"
                    height="20"
                />
            </button>
        </DialogTrigger>
        <!-- Portalled out of the layout: icy-site restores the storefront fonts. -->
        <DialogContent
            class="icy-site top-[18%] translate-y-0 sm:max-w-[620px]"
        >
            <DialogTitle class="font-berkshire text-icy-ink text-[32px]">
                Search our treats
            </DialogTitle>
            <DialogDescription class="text-icy-body text-[16px]">
                Find a flavour, sundae or shake by name or description.
            </DialogDescription>
            <form role="search" class="relative mt-2" @submit.prevent="submit">
                <label for="header-search" class="sr-only"
                    >Search products</label
                >
                <input
                    id="header-search"
                    v-model="term"
                    type="search"
                    placeholder="e.g. strawberry sundae"
                    maxlength="100"
                    class="border-icy-line text-icy-ink focus:border-icy-pink h-[56px] w-full rounded-[30px] border bg-white pr-16 pl-6 text-[16px] outline-none"
                />
                <button
                    type="submit"
                    class="bg-icy-pink hover:bg-icy-pink-hover absolute top-1.5 right-1.5 flex size-11 cursor-pointer items-center justify-center rounded-full text-white transition-colors"
                    aria-label="Search"
                >
                    <Search class="size-5" :stroke-width="2.5" />
                </button>
            </form>
        </DialogContent>
    </Dialog>
</template>
