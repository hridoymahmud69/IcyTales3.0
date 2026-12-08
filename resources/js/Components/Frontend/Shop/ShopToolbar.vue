<script setup>
import { ChevronDown, LayoutGrid, List } from 'lucide-vue-next';

defineProps({
    view: { type: String, required: true },
    sort: { type: String, required: true },
    sorts: { type: Object, required: true },
    from: { type: Number, default: null },
    to: { type: Number, default: null },
    total: { type: Number, required: true },
});

const emit = defineEmits(['change']);

const viewButton =
    'flex size-11 cursor-pointer items-center justify-center rounded-[4px] transition-colors';
</script>

<template>
    <div class="flex flex-wrap items-center gap-x-5 gap-y-4">
        <div
            class="flex items-center gap-[11px]"
            role="group"
            aria-label="Layout"
        >
            <button
                type="button"
                :class="[
                    viewButton,
                    view === 'grid'
                        ? 'bg-icy-pink text-white'
                        : 'bg-icy-mist text-icy-body hover:text-icy-pink',
                ]"
                aria-label="Grid view"
                :aria-pressed="view === 'grid'"
                @click="emit('change', { view: null })"
            >
                <LayoutGrid class="size-5" :stroke-width="2.5" />
            </button>
            <button
                type="button"
                :class="[
                    viewButton,
                    view === 'list'
                        ? 'bg-icy-pink text-white'
                        : 'bg-icy-mist text-icy-body hover:text-icy-pink',
                ]"
                aria-label="List view"
                :aria-pressed="view === 'list'"
                @click="emit('change', { view: 'list' })"
            >
                <List class="size-5" :stroke-width="2.5" />
            </button>
        </div>

        <p class="text-icy-body text-[15px] leading-5" aria-live="polite">
            <template v-if="total"
                >Showing {{ from }}–{{ to }} of {{ total }} results</template
            >
            <template v-else>No products found</template>
        </p>

        <div class="relative ml-auto">
            <label for="shop-sort" class="sr-only">Sort products</label>
            <select
                id="shop-sort"
                :value="sort"
                class="border-icy-line text-icy-ink focus:border-icy-pink h-[46px] w-[204px] cursor-pointer appearance-none rounded-full border bg-white pr-10 pl-[26px] text-[15px] transition-colors outline-none"
                @change="
                    emit('change', {
                        sort:
                            $event.target.value === 'default'
                                ? null
                                : $event.target.value,
                    })
                "
            >
                <option
                    v-for="(label, value) in sorts"
                    :key="value"
                    :value="value"
                >
                    {{ label }}
                </option>
            </select>
            <ChevronDown
                class="text-icy-ink pointer-events-none absolute top-1/2 right-5 size-4 -translate-y-1/2"
                :stroke-width="2.5"
                aria-hidden="true"
            />
        </div>
    </div>
</template>
