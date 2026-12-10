<script setup>
import ApplicationLogo from '@/Components/ApplicationLogo.vue';
import { Button } from '@/Components/ui/button';
import {
    Collapsible,
    CollapsibleContent,
    CollapsibleTrigger,
} from '@/Components/ui/collapsible';
import {
    DropdownMenu,
    DropdownMenuContent,
    DropdownMenuItem,
    DropdownMenuLabel,
    DropdownMenuSeparator,
    DropdownMenuTrigger,
} from '@/Components/ui/dropdown-menu';
import { Separator } from '@/Components/ui/separator';
import {
    Sidebar,
    SidebarContent,
    SidebarGroup,
    SidebarGroupLabel,
    SidebarHeader,
    SidebarInset,
    SidebarMenu,
    SidebarMenuButton,
    SidebarMenuItem,
    SidebarMenuSub,
    SidebarMenuSubButton,
    SidebarMenuSubItem,
    SidebarProvider,
    SidebarRail,
    SidebarTrigger,
} from '@/Components/ui/sidebar';
import { Link, usePage } from '@inertiajs/vue3';
import {
    BadgeCheck,
    ChevronRight,
    CircleHelp,
    CircleUser,
    FileText,
    LayoutDashboard,
    LogOut,
    Package,
    Quote,
    Settings,
    ShieldCheck,
    ShoppingBag,
    SquareTerminal,
    Users,
} from 'lucide-vue-next';
import { computed, onMounted, watch } from 'vue';
import { toast, Toaster } from 'vue-sonner';
import 'vue-sonner/style.css';

const page = usePage();
const permissions = computed(() => page.props.auth.can ?? {});
const t = (key) => page.props.lang?.[key] ?? key;

// Controllers redirect with ->with('success'|'error', ...): show them as toasts.
// Admin pages wrap themselves in this layout, so it is created again on every
// visit: show the flash once mounted (after <Toaster> exists, or the toast is
// lost), then on later updates within the same page.
const showFlash = (flash) => {
    if (flash?.success) toast.success(flash.success);
    if (flash?.error) toast.error(flash.error);
};
onMounted(() => showFlash(page.props.flash));
watch(() => page.props.flash, showFlash);

/**
 * Sidebar menu. An item shows only when its route exists (screens are added
 * phase by phase) and the admin has its permission. `active` is a route
 * pattern; it defaults to the item's route with ".index" → ".*".
 */
const groups = [
    {
        label: 'Platform',
        items: [
            {
                title: 'Dashboard',
                route: 'super_admin.dashboard',
                icon: LayoutDashboard,
            },
            {
                title: 'Users',
                route: 'super_admin.users.index',
                icon: SquareTerminal,
                permission: 'manage role-permission',
            },
        ],
    },
    {
        label: 'Catalogue',
        items: [
            {
                title: 'Products',
                icon: Package,
                // Each child is shown only if its route exists and the admin may use it.
                children: [
                    {
                        title: 'All Products',
                        route: 'super_admin.products.index',
                        permission: 'manage catalogue',
                    },
                    {
                        title: 'Categories',
                        route: 'super_admin.categories.index',
                        permission: 'manage catalogue',
                    },
                    {
                        title: 'Coupons',
                        route: 'super_admin.coupons.index',
                        permission: 'manage catalogue',
                    },
                    {
                        title: 'Reviews',
                        route: 'super_admin.reviews.index',
                        permission: 'manage customers',
                        badge: 'pending_reviews',
                    },
                ],
            },
        ],
    },
    {
        label: 'Sales',
        items: [
            {
                title: 'Orders',
                route: 'super_admin.orders.index',
                icon: ShoppingBag,
                permission: 'manage orders',
            },
            {
                title: 'Customers',
                icon: Users,
                children: [
                    {
                        title: 'Messages',
                        route: 'super_admin.messages.index',
                        permission: 'manage customers',
                        // Key in page.props.admin_counts shown as a badge.
                        badge: 'unread_messages',
                    },
                    {
                        title: 'Subscribers',
                        route: 'super_admin.subscribers.index',
                        permission: 'manage customers',
                    },
                ],
            },
        ],
    },
    {
        label: 'Content',
        items: [
            {
                title: 'Pages',
                route: 'super_admin.pages.index',
                icon: FileText,
                permission: 'manage content',
            },
            {
                title: 'Testimonials',
                route: 'super_admin.testimonials.index',
                icon: Quote,
                permission: 'manage content',
            },
            {
                title: 'Team',
                route: 'super_admin.team.index',
                icon: Users,
                permission: 'manage content',
            },
            {
                title: 'FAQs',
                route: 'super_admin.faqs.index',
                icon: CircleHelp,
                permission: 'manage content',
            },
        ],
    },
    {
        label: 'Settings',
        items: [
            {
                title: 'Site Settings',
                route: 'super_admin.settings.index',
                icon: Settings,
                permission: 'manage setting',
            },
            {
                title: 'Roles & Permissions',
                icon: ShieldCheck,
                permission: 'manage role-permission',
                active: [
                    'super_admin.roles.index',
                    'super_admin.permissions.index',
                    'super_admin.role.assign-permission',
                    'super_admin.permission.assign-role',
                ],
                children: [
                    { title: 'Roles', route: 'super_admin.roles.index' },
                    {
                        title: 'Permissions',
                        route: 'super_admin.permissions.index',
                    },
                ],
            },
        ],
    },
];

// Route patterns that highlight an entry: `active`, or its route with ".index" → ".*"
// (so a record's show/edit pages highlight its list).
const patterns = (entry) =>
    [].concat(entry.active ?? entry.route.replace(/\.index$/, '.*'));

const isActive = (entry) =>
    entry.children && !entry.active
        ? entry.children.some(isActive)
        : patterns(entry).some((name) => route().current(name));

const allowed = (entry) =>
    !entry.permission || permissions.value[entry.permission] === true;

// A link shows only when its route exists (screens land phase by phase) and is allowed.
const shown = (entry) => route().has(entry.route) && allowed(entry);

const visibleChildren = (item) => item.children.filter(shown);

const visible = (item) =>
    item.children
        ? allowed(item) && visibleChildren(item).length > 0
        : shown(item);

const badgeFor = (entry) => page.props.admin_counts?.[entry.badge] || 0;

const navGroups = computed(() =>
    groups
        .map((group) => ({
            label: t(group.label),
            items: group.items.filter(visible).map((item) => ({
                ...item,
                title: t(item.title),
                url: item.route ? route(item.route) : null,
                isActive: isActive(item),
                children: item.children
                    ? visibleChildren(item).map((child) => ({
                          ...child,
                          title: t(child.title),
                          url: route(child.route),
                          isActive: isActive(child),
                          count: badgeFor(child),
                      }))
                    : undefined,
                // A parent shows its children's total, e.g. while collapsed.
                count: item.children
                    ? visibleChildren(item).reduce(
                          (sum, child) => sum + badgeFor(child),
                          0,
                      )
                    : badgeFor(item),
            })),
        }))
        .filter((group) => group.items.length),
);
</script>

<template>
    <div class="h-full w-full">
        <Toaster
            position="top-right"
            closeButton="true"
            closeButtonPosition="top-left"
            richColors
        />
        <SidebarProvider>
            <Sidebar collapsible="icon">
                <SidebarHeader>
                    <SidebarMenu>
                        <SidebarMenuItem>
                            <DropdownMenu>
                                <DropdownMenuTrigger as-child>
                                    <SidebarMenuButton
                                        size="lg"
                                        class="data-[state=open]:bg-sidebar-accent data-[state=open]:text-sidebar-accent-foreground"
                                    >
                                        <div
                                            class="bg-0wh bg-sidebar-primary text-sidebar-primary-foreground flex aspect-square size-8 w-100 items-center rounded-lg"
                                        >
                                            <Link
                                                :href="
                                                    route(
                                                        'super_admin.dashboard',
                                                    )
                                                "
                                            >
                                                <ApplicationLogo
                                                    class="text-xl"
                                                />
                                            </Link>
                                        </div>
                                        <!-- <div
                                            class="grid flex-1 text-left text-sm leading-tight"
                                        >
                                            <span class="truncate font-semibold"
                                                >Dental Match</span
                                            >
                                        </div> -->
                                    </SidebarMenuButton>
                                </DropdownMenuTrigger>
                            </DropdownMenu>
                        </SidebarMenuItem>
                    </SidebarMenu>
                </SidebarHeader>
                <SidebarContent>
                    <SidebarGroup v-for="group in navGroups" :key="group.label">
                        <SidebarGroupLabel>{{ group.label }}</SidebarGroupLabel>
                        <SidebarMenu>
                            <template
                                v-for="item in group.items"
                                :key="item.title"
                            >
                                <Collapsible
                                    v-if="item.children"
                                    :default-open="item.isActive"
                                    as-child
                                    class="group/collapsible"
                                >
                                    <SidebarMenuItem>
                                        <CollapsibleTrigger as-child>
                                            <SidebarMenuButton
                                                :tooltip="item.title"
                                                :is-active="item.isActive"
                                            >
                                                <component :is="item.icon" />
                                                <span>{{ item.title }}</span>
                                                <span
                                                    v-if="item.count"
                                                    class="bg-primary text-primary-foreground ml-auto rounded-full px-1.5 text-[11px] leading-5 font-semibold tabular-nums group-data-[state=open]/collapsible:hidden"
                                                    :aria-label="`${item.count} unread`"
                                                    >{{ item.count }}</span
                                                >
                                                <ChevronRight
                                                    :class="
                                                        item.count
                                                            ? 'ml-1 group-data-[state=open]/collapsible:ml-auto'
                                                            : 'ml-auto'
                                                    "
                                                    class="transition-transform duration-200 group-data-[state=open]/collapsible:rotate-90"
                                                />
                                            </SidebarMenuButton>
                                        </CollapsibleTrigger>
                                        <CollapsibleContent>
                                            <SidebarMenuSub>
                                                <SidebarMenuSubItem
                                                    v-for="child in item.children"
                                                    :key="child.title"
                                                >
                                                    <SidebarMenuSubButton
                                                        as-child
                                                        :is-active="
                                                            child.isActive
                                                        "
                                                    >
                                                        <Link :href="child.url">
                                                            <span>{{
                                                                child.title
                                                            }}</span>
                                                            <span
                                                                v-if="
                                                                    child.count
                                                                "
                                                                class="bg-primary text-primary-foreground ml-auto rounded-full px-1.5 text-[11px] leading-5 font-semibold tabular-nums"
                                                                :aria-label="`${child.count} unread`"
                                                                >{{
                                                                    child.count
                                                                }}</span
                                                            >
                                                        </Link>
                                                    </SidebarMenuSubButton>
                                                </SidebarMenuSubItem>
                                            </SidebarMenuSub>
                                        </CollapsibleContent>
                                    </SidebarMenuItem>
                                </Collapsible>

                                <SidebarMenuItem v-else>
                                    <SidebarMenuButton
                                        as-child
                                        :tooltip="item.title"
                                        :is-active="item.isActive"
                                    >
                                        <Link :href="item.url">
                                            <component :is="item.icon" />
                                            <span>{{ item.title }}</span>
                                        </Link>
                                    </SidebarMenuButton>
                                </SidebarMenuItem>
                            </template>
                        </SidebarMenu>
                    </SidebarGroup>
                </SidebarContent>
                <SidebarRail />
            </Sidebar>
            <SidebarInset>
                <header
                    class="bg-background relative top-2 z-30 flex h-14 items-center gap-2 border-b px-4 sm:h-auto sm:border-0 sm:bg-transparent"
                >
                    <SidebarTrigger class="-ml-1" />
                    <Separator orientation="vertical" class="mr-2 h-4" />
                    <div class="relative ml-auto flex-1 md:grow-0"></div>
                    <DropdownMenu>
                        <DropdownMenuTrigger as-child>
                            <Button
                                variant="secondary"
                                size="icon"
                                class="rounded-full"
                            >
                                <CircleUser class="h-5 w-5" />
                                <span class="sr-only">{{
                                    $page.props.lang['Toggle user menu']
                                }}</span>
                            </Button>
                        </DropdownMenuTrigger>
                        <DropdownMenuContent align="end">
                            <DropdownMenuLabel>
                                {{ $page.props.auth.user.name }}
                                <div class="text-muted-foreground text-xs">
                                    {{ $page.props.auth.user.email }}
                                </div>
                            </DropdownMenuLabel>
                            <DropdownMenuSeparator />
                            <DropdownMenuItem>
                                <Link
                                    :href="route('admin.profile.edit')"
                                    class="flex items-center"
                                >
                                    <BadgeCheck class="mr-2 h-4 w-4" />
                                    {{ $page.props.lang['Profile'] }}
                                </Link>
                            </DropdownMenuItem>
                            <DropdownMenuSeparator />
                            <DropdownMenuItem>
                                <Link
                                    :href="route('admin.logout')"
                                    method="post"
                                    class="flex items-center"
                                >
                                    <LogOut class="mr-2 h-4 w-4" />
                                    {{ $page.props.lang['Logout'] }}
                                </Link>
                            </DropdownMenuItem>
                        </DropdownMenuContent>
                    </DropdownMenu>
                </header>
                <div class="main-container">
                    <slot />
                </div>
            </SidebarInset>
        </SidebarProvider>
    </div>
</template>
