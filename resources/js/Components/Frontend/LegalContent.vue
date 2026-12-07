<script setup>
/**
 * Plain document layout for Privacy Policy / Terms & Conditions.
 * sections: [{ heading, paragraphs: [] }]
 */
defineProps({
    heading: { type: String, required: true },
    intro: { type: Array, default: () => [] },
    sections: { type: Array, required: true },
    outro: { type: Array, default: () => [] },
});
</script>

<template>
    <section class="py-16 xl:py-[100px]">
        <article
            class="text-icy-body mx-auto max-w-[1140px] px-5 text-[16px] leading-6 sm:px-[15px]"
        >
            <h2
                class="text-icy-heading text-[26px] leading-[30px] font-semibold md:text-[30px]"
            >
                {{ heading }}
            </h2>
            <p v-for="text in intro" :key="text" class="mt-2">{{ text }}</p>

            <template v-for="section in sections" :key="section.heading">
                <h3
                    class="text-icy-heading mt-4 text-[20px] leading-[22px] font-bold md:text-[22px]"
                >
                    {{ section.heading }}
                </h3>
                <p v-for="text in section.paragraphs" :key="text" class="mt-2">
                    {{ text }}
                </p>
            </template>

            <p v-for="text in outro" :key="text" class="mt-4">{{ text }}</p>
        </article>
    </section>
</template>
