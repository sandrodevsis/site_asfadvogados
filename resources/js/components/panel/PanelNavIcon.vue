<script setup lang="ts">
import type { PanelIconName } from '@/types/panel';

defineProps<{
    name: PanelIconName;
}>();
</script>

<template>
    <svg
        width="18"
        height="18"
        viewBox="0 0 24 24"
        fill="none"
        stroke="currentColor"
        stroke-width="1.6"
        stroke-linecap="round"
        stroke-linejoin="round"
        class="shrink-0"
        aria-hidden="true"
    >
        <template v-if="name === 'overview'">
            <rect x="3" y="3" width="7" height="7" rx="1.5" />
            <rect x="14" y="3" width="7" height="7" rx="1.5" />
            <rect x="3" y="14" width="7" height="7" rx="1.5" />
            <rect x="14" y="14" width="7" height="7" rx="1.5" />
        </template>
        <template v-else-if="name === 'mail'">
            <rect x="3" y="5" width="18" height="14" rx="2" />
            <path d="m3 7 9 6 9-6" />
        </template>
        <template v-else-if="name === 'info'">
            <circle cx="12" cy="12" r="9" />
            <path d="M12 16v-4M12 8h.01" />
        </template>
        <template v-else-if="name === 'partners'">
            <path
                d="M16 19v-1.5a3.5 3.5 0 0 0-3.5-3.5h-5A3.5 3.5 0 0 0 4 17.5V19"
            />
            <circle cx="10" cy="8" r="3.2" />
            <path d="M20 19v-1.5a3.5 3.5 0 0 0-2.6-3.4M15.5 5.2a3.2 3.2 0 0 1 0 5.6" />
        </template>
        <template v-else-if="name === 'briefcase'">
            <rect x="3" y="7" width="18" height="13" rx="2" />
            <path d="M8.5 7V5.5A1.5 1.5 0 0 1 10 4h4a1.5 1.5 0 0 1 1.5 1.5V7" />
        </template>
        <template v-else-if="name === 'shield-check'">
            <path
                d="M12 3.5 5 6v5.5c0 4.3 2.9 7.6 7 9 4.1-1.4 7-4.7 7-9V6l-7-2.5Z"
            />
            <path d="m9.2 12 2 2 3.6-3.8" />
        </template>
        <template v-else-if="name === 'team'">
            <circle cx="9" cy="8" r="3.2" />
            <circle cx="17" cy="9" r="2.4" />
            <path
                d="M3 19v-1.4A3.6 3.6 0 0 1 6.6 14h4.8a3.6 3.6 0 0 1 3.6 3.6V19M21 19v-1a3 3 0 0 0-2.4-2.9"
            />
        </template>
        <template v-else-if="name === 'star'">
            <path
                d="m12 4 2.5 5.1 5.6.8-4 3.9 1 5.6-5.1-2.7-5.1 2.7 1-5.6-4-3.9 5.6-.8L12 4Z"
            />
        </template>
        <template v-else-if="name === 'file'">
            <path d="M6 3h8l4 4v14H6z" />
            <path d="M14 3v4h4M9 12h6M9 16h6" />
        </template>
        <template v-else-if="name === 'shield-user'">
            <path
                d="M12 3.5 5 6v5.5c0 4.3 2.9 7.6 7 9 4.1-1.4 7-4.7 7-9V6l-7-2.5Z"
            />
            <circle cx="12" cy="10.5" r="2" />
            <path d="M8.8 16.4a3.4 3.4 0 0 1 6.4 0" />
        </template>
        <template v-else-if="name === 'settings'">
            <circle cx="12" cy="12" r="3" />
            <path
                d="M12 2.8v2.4M12 18.8v2.4M4.5 4.5l1.7 1.7M17.8 17.8l1.7 1.7M2.8 12h2.4M18.8 12h2.4M4.5 19.5l1.7-1.7M17.8 6.2l1.7-1.7"
            />
        </template>
    </svg>
</template>
