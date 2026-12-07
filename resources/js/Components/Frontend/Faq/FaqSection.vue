<script setup>
import SectionHeading from '@/Components/Frontend/SectionHeading.vue';
import { ArrowRight } from 'lucide-vue-next';
import {
    AccordionContent,
    AccordionHeader,
    AccordionItem,
    AccordionRoot,
    AccordionTrigger,
} from 'reka-ui';

// Questions from the design; the answers are our own copy (the design only shows collapsed items).
const columns = [
    [
        {
            q: 'Do you offer dairy-free or vegan options?',
            a: 'Yes! We always have a rotating selection of dairy-free sorbets and vegan ice creams made with coconut, oat and almond milk, so everyone can enjoy a scoop.',
        },
        {
            q: 'What ingredients do you use in your ice cream?',
            a: 'We use fresh milk and cream, real fruit, natural sweeteners and premium chocolate. No artificial colours or flavours — every batch is made in-house.',
        },
        {
            q: 'Do you have gluten-free ice cream?',
            a: 'Most of our flavours are naturally gluten-free. Flavours containing cookies, brownies or cones are clearly labelled in store and online.',
        },
    ],
    [
        {
            q: 'Can I order ice cream online?',
            a: 'Absolutely. Browse the shop, add your favourites to the cart and choose delivery or in-store pickup at checkout.',
        },
        {
            q: 'Do you have nutritional information available?',
            a: 'Yes, nutritional and allergen information for every flavour is available on request in store, or just send us a message through the contact page.',
        },
        {
            q: 'Can I book your store for private events?',
            a: 'We love a party! Our store is available for birthdays, team events and celebrations — get in touch and we will put together a sweet package for you.',
        },
    ],
];
</script>

<template>
    <section class="pt-20 pb-20 xl:pt-[142px] xl:pb-[150px]">
        <div class="mx-auto max-w-[1140px] px-5 sm:px-[15px]">
            <SectionHeading
                subtitle="Some of the queries you want to know about us."
                subtitle-class="xl:mt-6"
            >
                Frequently Asked <em>Questions</em>
            </SectionHeading>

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
                        :key="item.q"
                        :value="item.q"
                        class="rounded-[10px] border border-white bg-white shadow-[0_2px_73px_2px_rgba(0,0,0,0.04)]"
                    >
                        <AccordionHeader as="h3">
                            <AccordionTrigger
                                class="group text-icy-ink hover:text-icy-pink data-[state=open]:text-icy-pink flex min-h-[60px] w-full cursor-pointer items-center justify-between gap-4 px-[27px] py-[18px] text-left text-[18px] leading-[22px] font-bold transition-colors"
                            >
                                {{ item.q }}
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
                                class="text-icy-body px-[27px] pb-5 text-[16px] leading-6"
                            >
                                {{ item.a }}
                            </p>
                        </AccordionContent>
                    </AccordionItem>
                </div>
            </AccordionRoot>
        </div>
    </section>
</template>
