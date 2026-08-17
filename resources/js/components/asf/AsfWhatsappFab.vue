<script setup lang="ts">
import { defaultWhatsappMessage, whatsappLink } from '@/data/asf';

defineProps<{
    message?: string;
}>();
</script>

<template>
    <a
        :href="whatsappLink(message ?? defaultWhatsappMessage)"
        target="_blank"
        rel="noopener"
        class="asf-fab-whatsapp fixed right-6 bottom-6 z-[60] inline-flex items-center gap-2.5 rounded-full border border-[#A9834C]/40 bg-[#16140F] px-6 py-4 font-[family-name:var(--font-asf-body)] text-sm font-bold text-[#F5EFE3] no-underline shadow-[0_12px_28px_rgba(22,20,15,0.35)]"
    >
        Fale no WhatsApp
    </a>
</template>

<style scoped>
.asf-fab-whatsapp,
.asf-fab-whatsapp:visited,
.asf-fab-whatsapp:hover,
.asf-fab-whatsapp:active {
    color: #f5efe3 !important;
}
</style>
