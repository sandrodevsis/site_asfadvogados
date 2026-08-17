<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { ASF } from '@/data/asf';

withDefaults(
    defineProps<{
        heightClass?: string;
    }>(),
    {
        heightClass: 'h-9',
    },
);
</script>

<template>
    <Link href="/" class="inline-flex items-center gap-2.5 no-underline">
        <img
            :src="ASF.images.logo"
            :alt="ASF.name"
            class="w-auto rounded-lg object-cover"
            :class="heightClass"
        />
        <span
            class="font-[family-name:var(--font-asf-display,Newsreader,serif)] text-xl font-semibold text-[#16140F]"
        >
            ASF
        </span>
    </Link>
</template>
