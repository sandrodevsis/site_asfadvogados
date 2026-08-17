<script setup lang="ts">
import AsfLogo from '@/components/asf/AsfLogo.vue';
import { ASF, defaultWhatsappMessage, whatsappLink } from '@/data/asf';

withDefaults(
    defineProps<{
        showWhatsapp?: boolean;
        compact?: boolean;
    }>(),
    {
        showWhatsapp: false,
        compact: false,
    },
);

const year = new Date().getFullYear();
</script>

<template>
    <footer class="bg-[#0F0D0A] px-8 py-9">
        <div
            class="mx-auto flex max-w-[1280px] flex-wrap items-center justify-between gap-4"
            :class="compact ? 'max-w-[960px]' : ''"
        >
            <div class="flex items-center gap-3.5">
                <AsfLogo tone="dark" :show-wordmark="false" />
                <p
                    class="m-0 font-[family-name:var(--font-asf-display)] text-base text-[#F5EFE3]"
                >
                    {{ ASF.name }}
                </p>
            </div>

            <a
                v-if="showWhatsapp"
                :href="whatsappLink(defaultWhatsappMessage)"
                target="_blank"
                rel="noopener"
                class="rounded-full bg-[#A9834C] px-[22px] py-3 text-[13px] font-bold text-[#16140F] no-underline"
            >
                Fale no WhatsApp
            </a>
            <p
                v-else
                class="m-0 text-xs text-[#6B6455]"
            >
                © {{ year }} {{ ASF.name }}. Todos os direitos reservados.
            </p>
        </div>
    </footer>
</template>
