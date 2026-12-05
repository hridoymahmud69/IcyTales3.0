<script setup>
defineProps({
    count: { type: Number, required: true },
    active: { type: Number, required: true },
});

const emit = defineEmits(['select']);
</script>

<template>
    <div v-if="count > 1" class="flex items-center justify-center gap-2.5">
        <button
            v-for="index in count"
            :key="index"
            type="button"
            class="cursor-pointer rounded-full transition-all duration-300"
            :class="
                index - 1 === active
                    ? 'bg-icy-pink size-[19px]'
                    : 'bg-icy-dot hover:bg-icy-pink/50 size-[13px]'
            "
            :aria-label="`Go to slide ${index}`"
            :aria-current="index - 1 === active"
            @click="emit('select', index - 1)"
        />
    </div>
</template>
