<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { ASF } from '@/data/asf';

withDefaults(
    defineProps<{
        href?: string;
        size?: 'sm' | 'md' | 'lg';
        tone?: 'light' | 'dark';
        showWordmark?: boolean;
    }>(),
    {
        href: '/',
        size: 'md',
        tone: 'light',
        showWordmark: true,
    },
);

const sizes = {
    sm: { img: 'h-10 w-10 rounded-[9px]', title: 'text-2xl', sub: 'text-[9px]' },
    md: { img: 'h-11 w-11 rounded-[10px]', title: 'text-[26px]', sub: 'text-[9px]' },
    lg: { img: 'h-14 w-14 rounded-xl', title: 'text-2xl', sub: 'text-[9px]' },
};
</script>

<template>
    <Link
        :href="href"
        class="inline-flex items-center gap-3 no-underline"
        :class="tone === 'light' ? 'text-[#16140F]' : 'text-[#F5EFE3]'"
    >
        <img
            :src="ASF.images.logo"
            :alt="`Logo ${ASF.name}`"
            class="object-cover"
            :class="sizes[size].img"
        />
        <span
            v-if="showWordmark"
            class="flex flex-col leading-none"
        >
            <span
                class="font-[family-name:var(--font-asf-display)] font-semibold"
                :class="sizes[size].title"
            >
                ASF
            </span>
            <span
                class="font-[family-name:var(--font-asf-body)] font-bold tracking-[0.18em]"
                :class="[
                    sizes[size].sub,
                    tone === 'light' ? 'text-[#6B6455]' : 'text-[#F5EFE3]/60',
                ]"
            >
                ADVOGADOS ASSOCIADOS
            </span>
        </span>
    </Link>
</template>
