<script setup>
import { ref, watch } from 'vue';

const props = defineProps({
    images: { type: Array, required: true },
    name: { type: String, required: true },
    background: { type: String, default: '#FFF8F2' },
});

const active = ref(0);
watch(
    () => props.images,
    () => (active.value = 0),
);
</script>

<template>
    <div class="flex flex-col-reverse gap-[30px] sm:flex-row sm:items-center">
        <!-- Thumbnails only when there is more than one shot to choose from -->
        <ul
            v-if="images.length > 1"
            class="flex gap-[30px] sm:flex-col"
            aria-label="Product images"
        >
            <li v-for="(image, index) in images" :key="image">
                <button
                    type="button"
                    class="flex size-[90px] cursor-pointer items-center justify-center overflow-hidden rounded-[10px] border transition-colors"
                    :class="
                        index === active
                            ? 'border-icy-pink'
                            : 'hover:border-icy-pink/50 border-transparent'
                    "
                    :style="{ backgroundColor: background }"
                    :aria-label="`Show image ${index + 1}`"
                    :aria-current="index === active ? 'true' : undefined"
                    @click="active = index"
                >
                    <img
                        :src="image"
                        alt=""
                        class="max-h-[78px] w-auto object-contain"
                    />
                </button>
            </li>
        </ul>

        <div
            class="flex h-[360px] flex-1 items-center justify-center rounded-[10px] sm:h-[571px]"
            :style="{ backgroundColor: background }"
        >
            <img
                :src="images[active]"
                :alt="name"
                class="h-[260px] w-auto max-w-[80%] object-contain sm:h-[360px]"
            />
        </div>
    </div>
</template>
