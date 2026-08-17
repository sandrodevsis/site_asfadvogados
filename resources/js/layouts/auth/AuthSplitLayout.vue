<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { onMounted, onUnmounted, ref } from 'vue';
import { ASF } from '@/data/asf';

defineProps<{
    title?: string;
    description?: string;
}>();

const isNarrow = ref(false);

function onResize() {
    isNarrow.value = window.innerWidth < 900;
}

onMounted(() => {
    onResize();
    window.addEventListener('resize', onResize);
});

onUnmounted(() => {
    window.removeEventListener('resize', onResize);
});

const year = new Date().getFullYear();
</script>

<template>
    <div
        class="auth-page flex min-h-dvh w-full bg-[#16140F] font-[family-name:var(--font-asf-body)] text-[#F5EFE3] antialiased"
    >
        <aside
            v-show="!isNarrow"
            class="relative min-h-dvh flex-[1_1_46%] overflow-hidden"
        >
            <img
                :src="ASF.images.loginAside"
                alt="Recepção do escritório ASF Advogados Associados"
                class="absolute inset-0 h-full w-full object-cover opacity-50"
                loading="lazy"
            />
            <div
                class="absolute inset-0 bg-[linear-gradient(135deg,rgba(22,20,15,0.55)_0%,rgba(22,20,15,0.92)_100%)]"
            />
            <div
                class="relative z-[2] flex h-full flex-col justify-between p-14"
            >
                <Link
                    href="/"
                    class="inline-flex items-center gap-3 text-[#F5EFE3] no-underline"
                >
                    <img
                        :src="ASF.images.logo"
                        :alt="`Logo ${ASF.name}`"
                        class="h-11 w-11 rounded-[10px] object-cover"
                    />
                    <span class="flex flex-col leading-none">
                        <span
                            class="font-[family-name:var(--font-asf-display)] text-2xl font-semibold"
                        >
                            ASF
                        </span>
                        <span
                            class="text-[9px] font-bold tracking-[0.18em] text-[#F5EFE3]/60"
                        >
                            ADVOGADOS ASSOCIADOS
                        </span>
                    </span>
                </Link>

                <div>
                    <p
                        class="mb-5 text-xs font-bold tracking-[0.24em] text-[#A9834C]"
                    >
                        ÁREA DO CLIENTE
                    </p>
                    <h2
                        class="mb-[18px] max-w-[420px] font-[family-name:var(--font-asf-display)] text-[38px] leading-[1.15] font-medium"
                    >
                        Acompanhe seu processo
                        <em class="text-[#A9834C] italic">de perto</em>.
                    </h2>
                    <p
                        class="m-0 max-w-[400px] text-base leading-[1.7] text-[#F5EFE3]/70"
                    >
                        Clareza em cada etapa é um dos nossos valores
                        inegociáveis. Aqui você consulta andamentos, documentos
                        e prazos do seu caso.
                    </p>
                </div>

                <p class="m-0 text-xs text-[#6B6455]">
                    © {{ year }} {{ ASF.name }}
                </p>
            </div>
        </aside>

        <div
            class="flex flex-[1_1_480px] items-center justify-center px-8 py-14"
        >
            <div class="asf-auth-fade w-full max-w-[400px]">
                <Link
                    v-if="isNarrow"
                    href="/"
                    class="mb-7 inline-block"
                >
                    <img
                        :src="ASF.images.logo"
                        :alt="`Logo ${ASF.name}`"
                        class="h-14 w-14 rounded-xl object-cover"
                    />
                </Link>

                <div
                    v-if="title || description"
                    class="mb-9"
                >
                    <h1
                        v-if="title"
                        class="mb-2.5 font-[family-name:var(--font-asf-display)] text-[34px] leading-[1.15] font-medium"
                    >
                        {{ title }}
                    </h1>
                    <p
                        v-if="description"
                        class="m-0 text-[15px] leading-relaxed text-[#F5EFE3]/60"
                    >
                        {{ description }}
                    </p>
                </div>

                <slot />
            </div>
        </div>
    </div>
</template>

<style>
.auth-page {
    --font-asf-body: 'Manrope', system-ui, sans-serif;
    --font-asf-display: 'Newsreader', Georgia, serif;
    --font-auth-body: var(--font-asf-body);
    --font-auth-display: var(--font-asf-display);
}

@keyframes asfAuthFade {
    from {
        opacity: 0;
        transform: translateY(24px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.asf-auth-fade {
    animation: asfAuthFade 0.7s ease both;
}
</style>
