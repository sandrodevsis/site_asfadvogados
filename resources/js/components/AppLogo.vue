<script setup lang="ts">
import { usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
import { ASF } from '@/data/asf';
import type { UserRole } from '@/types';

const page = usePage();
const role = computed(() => page.props.auth.user?.role as UserRole | undefined);

const subtitle = computed(() => {
    if (role.value === 'administrador' || role.value === 'desenvolvedor') {
        return 'Painel admin';
    }

    if (role.value === 'cliente') {
        return 'Área do cliente';
    }

    return 'Painel da equipe';
});
</script>

<template>
    <div class="flex aspect-square size-8 items-center justify-center overflow-hidden rounded-[10px]">
        <img
            :src="ASF.images.logo"
            :alt="ASF.name"
            class="size-8 object-cover"
        />
    </div>
    <div class="ml-1 grid flex-1 text-left text-sm">
        <span
            class="truncate font-[family-name:var(--font-asf-display,Newsreader,serif)] text-base leading-tight font-semibold"
        >
            ASF
        </span>
        <span
            class="truncate text-[9px] font-bold tracking-[0.14em] text-sidebar-foreground/55 uppercase"
        >
            {{ subtitle }}
        </span>
    </div>
</template>
