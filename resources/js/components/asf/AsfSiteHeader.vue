<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { onMounted, onUnmounted, ref } from 'vue';
import AsfLogo from '@/components/asf/AsfLogo.vue';
import { defaultWhatsappMessage, whatsappLink } from '@/data/asf';
import { login } from '@/routes';

withDefaults(
    defineProps<{
        variant?: 'home' | 'inner';
    }>(),
    { variant: 'home' },
);

const mobileOpen = ref(false);
const isMobile = ref(false);

function onResize() {
    isMobile.value = window.innerWidth < 900;
    if (!isMobile.value) {
        mobileOpen.value = false;
    }
}

onMounted(() => {
    onResize();
    window.addEventListener('resize', onResize);
});

onUnmounted(() => {
    window.removeEventListener('resize', onResize);
});

const homeLinks = [
    { href: '#sobre', label: 'Sobre' },
    { href: '#socios', label: 'Sócios' },
    { href: '#areas', label: 'Áreas' },
    { href: '#valores', label: 'Valores' },
    { href: '#equipe', label: 'Equipe' },
    { href: '/artigos', label: 'Artigos', inertia: true },
    { href: '#contato', label: 'Contato' },
];

function closeMobile() {
    mobileOpen.value = false;
}
</script>

<template>
    <header
        class="sticky top-0 z-50 border-b border-[#16140F]/12 bg-[#F5EFE3]/94 backdrop-blur-[10px]"
    >
        <div
            class="mx-auto flex items-center justify-between gap-6 px-8 py-4"
            :class="variant === 'inner' ? 'max-w-[960px]' : 'max-w-[1280px]'"
        >
            <AsfLogo :size="variant === 'inner' ? 'sm' : 'md'" />

            <nav
                v-if="variant === 'home' && !isMobile"
                class="flex items-center gap-[30px]"
            >
                <template
                    v-for="link in homeLinks"
                    :key="link.href"
                >
                    <Link
                        v-if="link.inertia"
                        :href="link.href"
                        class="text-sm font-semibold text-[#16140F] no-underline"
                    >
                        {{ link.label }}
                    </Link>
                    <a
                        v-else
                        :href="link.href"
                        class="text-sm font-semibold text-[#16140F] no-underline"
                    >
                        {{ link.label }}
                    </a>
                </template>
            </nav>

            <div class="flex items-center gap-2.5">
                <Link
                    v-if="variant === 'inner'"
                    href="/"
                    class="border-b border-[#16140F] pb-0.5 text-sm font-bold text-[#16140F] no-underline"
                >
                    ← Voltar ao site
                </Link>
                <template v-else-if="!isMobile">
                    <Link
                        :href="login()"
                        class="asf-btn-login inline-flex items-center gap-2 rounded-full border border-[#16140F]/20 bg-transparent px-5 py-3 text-[13px] font-bold whitespace-nowrap text-[#16140F] no-underline transition-colors hover:border-[#16140F] hover:bg-[#16140F]/5"
                    >
                        Área do cliente
                    </Link>
                    <a
                        :href="whatsappLink(defaultWhatsappMessage)"
                        target="_blank"
                        rel="noopener"
                        class="asf-btn-dark inline-flex items-center gap-2 rounded-full bg-[#16140F] px-[22px] py-3 text-[13px] font-bold whitespace-nowrap text-white no-underline transition-colors hover:bg-[#2A2620]"
                    >
                        <svg
                            viewBox="0 0 24 24"
                            aria-hidden="true"
                            class="h-4 w-4 fill-current"
                        >
                            <path
                                d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.435 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"
                            />
                        </svg>
                        Fale no WhatsApp
                    </a>
                </template>
                <button
                    v-if="variant === 'home' && isMobile"
                    type="button"
                    class="flex cursor-pointer flex-col gap-[5px] border-0 bg-transparent p-2"
                    aria-label="Menu"
                    @click="mobileOpen = !mobileOpen"
                >
                    <span class="h-0.5 w-[22px] bg-[#16140F]" />
                    <span class="h-0.5 w-[22px] bg-[#16140F]" />
                    <span class="h-0.5 w-[22px] bg-[#16140F]" />
                </button>
            </div>
        </div>

        <div
            v-if="variant === 'home' && isMobile && mobileOpen"
            class="fixed inset-0 z-[100] flex flex-col gap-2 overflow-y-auto bg-[#16140F] px-8 py-7"
        >
            <div class="mb-3 flex items-center justify-between">
                <AsfLogo tone="dark" :show-wordmark="false" />
                <button
                    type="button"
                    class="cursor-pointer border-0 bg-transparent text-[28px] leading-none text-[#F5EFE3]"
                    aria-label="Fechar"
                    @click="closeMobile"
                >
                    ×
                </button>
            </div>
            <a
                href="#sobre"
                class="border-b border-[#F5EFE3]/15 py-3 font-[family-name:var(--font-asf-display)] text-[26px] text-[#F5EFE3] no-underline"
                @click="closeMobile"
            >
                Sobre
            </a>
            <a
                href="#socios"
                class="border-b border-[#F5EFE3]/15 py-3 font-[family-name:var(--font-asf-display)] text-[26px] text-[#F5EFE3] no-underline"
                @click="closeMobile"
            >
                Sócios
            </a>
            <a
                href="#areas"
                class="border-b border-[#F5EFE3]/15 py-3 font-[family-name:var(--font-asf-display)] text-[26px] text-[#F5EFE3] no-underline"
                @click="closeMobile"
            >
                Áreas
            </a>
            <a
                href="#valores"
                class="border-b border-[#F5EFE3]/15 py-3 font-[family-name:var(--font-asf-display)] text-[26px] text-[#F5EFE3] no-underline"
                @click="closeMobile"
            >
                Valores
            </a>
            <a
                href="#equipe"
                class="border-b border-[#F5EFE3]/15 py-3 font-[family-name:var(--font-asf-display)] text-[26px] text-[#F5EFE3] no-underline"
                @click="closeMobile"
            >
                Equipe
            </a>
            <Link
                href="/artigos"
                class="border-b border-[#F5EFE3]/15 py-3 font-[family-name:var(--font-asf-display)] text-[26px] text-[#F5EFE3] no-underline"
                @click="closeMobile"
            >
                Artigos
            </Link>
            <a
                href="#contato"
                class="border-b border-[#F5EFE3]/15 py-3 font-[family-name:var(--font-asf-display)] text-[26px] text-[#F5EFE3] no-underline"
                @click="closeMobile"
            >
                Contato
            </a>
            <Link
                :href="login()"
                class="mt-6 rounded-full border border-[#F5EFE3]/35 py-3.5 text-center font-bold text-[#F5EFE3] no-underline"
                @click="closeMobile"
            >
                Área do cliente
            </Link>
            <a
                :href="whatsappLink(defaultWhatsappMessage)"
                target="_blank"
                rel="noopener"
                class="inline-flex items-center justify-center gap-2 rounded-full bg-[#A9834C] py-3.5 text-center font-bold text-[#16140F] no-underline"
            >
                <svg
                    viewBox="0 0 24 24"
                    aria-hidden="true"
                    class="h-4 w-4 fill-current"
                >
                    <path
                        d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.435 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"
                    />
                </svg>
                Fale no WhatsApp
            </a>
        </div>
    </header>
</template>

<style scoped>
.asf-btn-dark,
.asf-btn-dark:visited,
.asf-btn-dark:hover,
.asf-btn-dark:active {
    color: #fff !important;
}

.asf-btn-login,
.asf-btn-login:visited,
.asf-btn-login:hover,
.asf-btn-login:active {
    color: #16140f !important;
}
</style>
