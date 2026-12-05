<script setup>
import SectionHeading from '@/Components/Frontend/SectionHeading.vue';

const stats = [
    { value: 91, suffix: '+', label: 'Awards Win' },
    { value: 95, suffix: '%', label: 'Satisfied Clients' },
    { value: 48, suffix: '+', label: 'Years of Experience' },
    { value: 143, suffix: '+', label: 'Employees Working' },
];
</script>

<template>
    <section class="pt-20 pb-20 xl:pt-[140px] xl:pb-[150px]">
        <div class="mx-auto max-w-[1140px] px-5 sm:px-[15px]">
            <SectionHeading
                subtitle="What makes us special through our impressive statistics."
            >
                Our <em>Statistics</em>
            </SectionHeading>

            <dl
                class="mt-10 grid grid-cols-1 gap-[30px] sm:grid-cols-2 lg:grid-cols-4 xl:mt-[50px]"
            >
                <div
                    v-for="stat in stats"
                    :key="stat.label"
                    class="border-icy-pink flex h-[182px] flex-col-reverse items-center justify-end rounded-[15px] border-b-2 bg-white pt-[42px] text-center shadow-[0_12px_105px_12px_rgba(0,0,0,0.03)]"
                >
                    <dt class="text-icy-body mt-7 text-[16px] leading-4">
                        {{ stat.label }}
                    </dt>
                    <dd class="flex items-start">
                        <span
                            class="font-berkshire text-icy-ink text-[44px] leading-[44px]"
                            >{{ stat.value }}</span
                        >
                        <span
                            class="text-icy-pink mt-2 ml-[3px] text-[22px] leading-[22px] font-bold"
                            >{{ stat.suffix }}</span
                        >
                    </dd>
                </div>
            </dl>
        </div>
    </section>
</template>
