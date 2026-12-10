<script setup>
import HeaderSearch from '@/Components/Frontend/HeaderSearch.vue';
import IcyLogo from '@/Components/Frontend/IcyLogo.vue';
import PillButton from '@/Components/Frontend/PillButton.vue';
import {
    DropdownMenu,
    DropdownMenuContent,
    DropdownMenuItem,
    DropdownMenuTrigger,
} from '@/Components/ui/dropdown-menu';
import {
    Sheet,
    SheetClose,
    SheetContent,
    SheetTitle,
    SheetTrigger,
} from '@/Components/ui/sheet';
import { primaryNav, useSiteLinks } from '@/Composables/useSiteLinks';
import { useWishlist } from '@/Composables/useWishlist';
import { Link, usePage } from '@inertiajs/vue3';
import { ChevronDown, Heart, Menu } from 'lucide-vue-next';
import { computed } from 'vue';

const page = usePage();
const { href, isCurrent } = useSiteLinks();

const cartCount = computed(() => page.props.cart_count ?? 0);
const { count: wishlistCount } = useWishlist();
</script>

<template>
    <div class="relative z-30 h-[90px] xl:h-[114px]">
        <div
            class="mx-auto flex h-full max-w-[1447px] items-center px-5 sm:px-[15px] xl:pt-[22px] xl:pb-[22px]"
        >
            <IcyLogo />

            <!-- Desktop navigation -->
            <nav
                class="ml-auto hidden items-center gap-12 xl:flex 2xl:gap-14"
                aria-label="Main"
            >
                <template v-for="item in primaryNav" :key="item.label">
                    <DropdownMenu v-if="item.children" :modal="false">
                        <DropdownMenuTrigger
                            class="hover:text-icy-pink flex cursor-pointer items-center gap-[7px] text-[16px] leading-4 outline-none"
                            :class="
                                isCurrent(item)
                                    ? 'text-icy-pink'
                                    : 'text-icy-ink'
                            "
                        >
                            {{ item.label }}
                            <span class="icy-caret" aria-hidden="true" />
                        </DropdownMenuTrigger>
                        <DropdownMenuContent
                            align="start"
                            :side-offset="14"
                            class="icy-site shadow-icy-soft min-w-[200px] rounded-xl border-none p-2"
                        >
                            <DropdownMenuItem
                                v-for="child in item.children"
                                :key="child.label"
                                as-child
                            >
                                <Link
                                    :href="href(child.route)"
                                    class="text-icy-ink focus:bg-icy-mist focus:text-icy-pink cursor-pointer rounded-lg px-3 py-2 text-[15px]"
                                >
                                    {{ child.label }}
                                </Link>
                            </DropdownMenuItem>
                        </DropdownMenuContent>
                    </DropdownMenu>
                    <Link
                        v-else
                        :href="href(item.route)"
                        class="hover:text-icy-pink flex items-center gap-[7px] text-[16px] leading-4"
                        :class="
                            isCurrent(item) ? 'text-icy-pink' : 'text-icy-ink'
                        "
                    >
                        {{ item.label }}
                        <span
                            v-if="item.caret"
                            class="icy-caret"
                            aria-hidden="true"
                        />
                    </Link>
                </template>
            </nav>

            <div class="ml-auto flex items-center xl:ml-[58px] 2xl:ml-[93px]">
                <HeaderSearch />
                <Link
                    :href="href('wishlist.index')"
                    class="text-icy-ink hover:text-icy-pink relative ml-6 block transition-colors sm:ml-8"
                    :aria-label="`Wishlist (${wishlistCount} items)`"
                >
                    <Heart class="size-[21px]" :stroke-width="2" />
                    <span
                        class="bg-icy-purple absolute -right-1.5 -bottom-1 flex size-[13px] items-center justify-center rounded-full text-[7px] leading-none text-white"
                    >
                        {{ wishlistCount }}
                    </span>
                </Link>
                <Link
                    :href="href('cart.index')"
                    class="relative ml-6 block sm:ml-8"
                    :aria-label="`Cart (${cartCount} items)`"
                >
                    <img
                        src="/assets/frontend/common/cart.png"
                        alt=""
                        width="20"
                        height="23"
                    />
                    <span
                        class="bg-icy-purple absolute -right-1.5 -bottom-1 flex size-[13px] items-center justify-center rounded-full text-[7px] leading-none text-white"
                    >
                        {{ cartCount }}
                    </span>
                </Link>
                <PillButton
                    :href="href('contact')"
                    size="sm"
                    weight="bold"
                    class="ml-[52px] hidden sm:inline-flex"
                >
                    Contact Us
                </PillButton>

                <!-- Mobile navigation -->
                <Sheet>
                    <SheetTrigger as-child>
                        <button
                            type="button"
                            class="text-icy-ink ml-6 cursor-pointer xl:hidden"
                            aria-label="Open menu"
                        >
                            <Menu class="size-7" />
                        </button>
                    </SheetTrigger>
                    <SheetContent
                        side="right"
                        class="icy-site w-[300px] overflow-y-auto"
                    >
                        <SheetTitle class="sr-only">Menu</SheetTitle>
                        <IcyLogo />
                        <ul class="mt-8 space-y-1">
                            <li v-for="item in primaryNav" :key="item.label">
                                <template v-if="item.children">
                                    <details class="group">
                                        <summary
                                            class="flex cursor-pointer list-none items-center justify-between py-2.5 text-[17px]"
                                            :class="
                                                isCurrent(item)
                                                    ? 'text-icy-pink'
                                                    : 'text-icy-ink'
                                            "
                                        >
                                            {{ item.label }}
                                            <ChevronDown
                                                class="size-4 transition-transform group-open:rotate-180"
                                            />
                                        </summary>
                                        <ul
                                            class="border-icy-mist mb-2 space-y-1 border-l-2 pl-4"
                                        >
                                            <li
                                                v-for="child in item.children"
                                                :key="child.label"
                                            >
                                                <SheetClose as-child>
                                                    <Link
                                                        :href="
                                                            href(child.route)
                                                        "
                                                        class="text-icy-body hover:text-icy-pink block py-1.5 text-[15px]"
                                                    >
                                                        {{ child.label }}
                                                    </Link>
                                                </SheetClose>
                                            </li>
                                        </ul>
                                    </details>
                                </template>
                                <SheetClose v-else as-child>
                                    <Link
                                        :href="href(item.route)"
                                        class="block py-2.5 text-[17px]"
                                        :class="
                                            isCurrent(item)
                                                ? 'text-icy-pink'
                                                : 'text-icy-ink'
                                        "
                                    >
                                        {{ item.label }}
                                    </Link>
                                </SheetClose>
                            </li>
                        </ul>
                        <PillButton
                            :href="href('contact')"
                            size="sm"
                            weight="bold"
                            class="mt-8"
                        >
                            Contact Us
                        </PillButton>
                    </SheetContent>
                </Sheet>
            </div>
        </div>
    </div>
</template>

<style scoped>
/* Solid 8×4 caret from the design */
.icy-caret {
    display: inline-block;
    width: 0;
    height: 0;
    border-left: 4px solid transparent;
    border-right: 4px solid transparent;
    border-top: 4px solid currentColor;
}
</style>
