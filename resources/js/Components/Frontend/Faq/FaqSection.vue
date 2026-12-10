<script setup>
import SectionHeading from '@/Components/Frontend/SectionHeading.vue';
import { usePageContent } from '@/Composables/pageContent';
import { ArrowRight } from 'lucide-vue-next';
import {
    AccordionContent,
    AccordionHeader,
    AccordionItem,
    AccordionRoot,
    AccordionTrigger,
} from 'reka-ui';
import { computed } from 'vue';

const content = usePageContent();

const props = defineProps({
    // Active FAQs in display order (admin > Content > FAQs).
    faqs: { type: Array, required: true },
});

// Two columns: the first half on the left, the rest on the right.
const columns = computed(() => {
    const half = Math.ceil(props.faqs.length / 2);
    return [props.faqs.slice(0, half), props.faqs.slice(half)].filter(
        (column) => column.length,
    );
});
</script>

<template>
    <section class="pt-20 pb-20 xl:pt-[142px] xl:pb-[150px]">
        <div class="mx-auto max-w-[1140px] px-5 sm:px-[15px]">
            <SectionHeading
                :text="content.heading"
                :subtitle="content.subtitle"
                subtitle-class="xl:mt-6"
            />

            <AccordionRoot
                type="single"
                collapsible
                class="mt-10 grid gap-[30px] lg:grid-cols-2 lg:items-start xl:mt-[50px]"
            >
                <div
                    v-for="(column, index) in columns"
                    :key="index"
                    class="flex flex-col gap-[30px]"
                >
                    <AccordionItem
                        v-for="item in column"
                        :key="item.id"
                        :value="String(item.id)"
                        class="rounded-[10px] border border-white bg-white shadow-[0_2px_73px_2px_rgba(0,0,0,0.04)]"
                    >
                        <AccordionHeader as="h3">
                            <AccordionTrigger
                                class="group text-icy-ink hover:text-icy-pink data-[state=open]:text-icy-pink flex min-h-[60px] w-full cursor-pointer items-center justify-between gap-4 px-[27px] py-[18px] text-left text-[18px] leading-[22px] font-bold transition-colors"
                            >
                                {{ item.question }}
                                <ArrowRight
                                    class="size-[15px] shrink-0 transition-transform duration-200 group-data-[state=open]:rotate-90"
                                    :stroke-width="2.5"
                                />
                            </AccordionTrigger>
                        </AccordionHeader>
                        <AccordionContent
                            class="data-[state=closed]:animate-accordion-up data-[state=open]:animate-accordion-down overflow-hidden"
                        >
                            <p
                                class="text-icy-body px-[27px] pb-5 text-[16px] leading-6 whitespace-pre-line"
                                v-text="item.answer"
                            />
                        </AccordionContent>
                    </AccordionItem>
                </div>
            </AccordionRoot>
        </div>
    </section>
</template>
