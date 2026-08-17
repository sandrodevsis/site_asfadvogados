<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import AppearanceTabs from '@/components/AppearanceTabs.vue';
</script>

<template>
    <Head title="Aparência" />

    <div class="flex flex-col gap-6">
        <div>
            <p class="mb-2 text-[11px] font-bold tracking-[0.2em] text-[#8B6B3D]">
                MINHA CONTA
            </p>
            <h2 class="m-0 font-[family-name:var(--font-asf-display)] text-[22px] font-semibold text-[#16140F]">
                Aparência
            </h2>
            <p class="mt-2 mb-0 text-sm leading-relaxed text-[#6B6455]">
                Escolha o tema de exibição da sua conta.
            </p>
        </div>
        <AppearanceTabs />
    </div>
</template>
