<script setup lang="ts">
import { Moon, Sun } from '@lucide/vue';
import { computed } from 'vue';
import { useAppearance } from '@/composables/useAppearance';

const { resolvedAppearance, updateAppearance } = useAppearance();

const isDark = computed(() => resolvedAppearance.value === 'dark');

function toggle(): void {
    updateAppearance(isDark.value ? 'light' : 'dark');
}
</script>

<template>
    <button
        type="button"
        class="inline-flex size-10 cursor-pointer items-center justify-center rounded-full border border-[#16140F]/18 bg-transparent text-[#16140F] transition-colors hover:border-[#A9834C] hover:bg-[#A9834C]/10"
        :aria-label="isDark ? 'Ativar modo claro' : 'Ativar modo escuro'"
        :aria-pressed="isDark"
        @click="toggle"
    >
        <Moon v-if="!isDark" class="size-4" />
        <Sun v-else class="size-4" />
    </button>
</template>
