<script setup lang="ts">
import { ASF } from '@/data/asf';
</script>

<template>
    <div class="inline-flex items-center gap-3">
        <img
            :src="ASF.images.logo"
            :alt="ASF.name"
            class="h-11 w-11 rounded-[10px] object-cover"
        />
        <span class="flex flex-col leading-none">
            <span
                class="font-[family-name:var(--font-asf-display,Newsreader,serif)] text-2xl font-semibold text-[#F5EFE3]"
            >
                ASF
            </span>
            <span
                class="text-[9px] font-bold tracking-[0.18em] text-[#F5EFE3]/60"
            >
                ADVOGADOS ASSOCIADOS
            </span>
        </span>
    </div>
</template>
