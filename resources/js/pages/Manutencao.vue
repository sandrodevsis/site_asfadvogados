<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import { ASF, whatsappLink } from '@/data/asf';

const year = new Date().getFullYear();
const message =
    'Olá! Vi que o site está em manutenção e gostaria de falar com a ASF Advogados.';
</script>

<template>
    <Head title="Em manutenção">
        <link rel="preconnect" href="https://fonts.googleapis.com" />
        <link
            rel="preconnect"
            href="https://fonts.gstatic.com"
            crossorigin=""
        />
        <link
            href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700&family=Newsreader:ital,opsz,wght@0,6..72,500;0,6..72,600;1,6..72,500&display=swap"
            rel="stylesheet"
        />
    </Head>

    <div
        class="asf-page flex min-h-dvh flex-col bg-[#16140F] text-[#F5EFE3] antialiased"
    >
        <main
            class="flex flex-1 items-center justify-center px-8 py-16"
        >
            <div
                class="asf-fade w-full max-w-[640px] text-center"
            >
                <img
                    :src="ASF.images.logo"
                    :alt="`Logo ${ASF.name}`"
                    class="mx-auto mb-7 block h-24 w-24 rounded-[20px] object-cover"
                />
                <p
                    class="mb-5 text-xs font-bold tracking-[0.24em] text-[#A9834C]"
                >
                    ASF ADVOGADOS ASSOCIADOS
                </p>
                <h1
                    class="mb-5 font-[family-name:var(--font-asf-display)] text-[clamp(34px,5vw,54px)] leading-[1.12] font-medium"
                >
                    Nosso site está
                    <em class="text-[#A9834C] italic">em manutenção</em>.
                </h1>
                <p
                    class="mx-auto mb-10 max-w-[460px] text-[17px] leading-[1.7] text-[#F5EFE3]/72"
                >
                    Estamos preparando uma nova experiência para você. Enquanto
                    isso, seguimos atendendo normalmente — fale com a gente pelo
                    WhatsApp.
                </p>

                <a
                    :href="whatsappLink(message)"
                    target="_blank"
                    rel="noopener"
                    class="inline-block rounded-full bg-[#A9834C] px-9 py-[17px] text-[15px] font-bold text-[#16140F] no-underline"
                >
                    Falar no WhatsApp
                </a>

                <div
                    class="mt-14 grid grid-cols-[repeat(auto-fit,minmax(200px,1fr))] gap-7 border-t border-[#F5EFE3]/15 pt-10 text-left"
                >
                    <div>
                        <p
                            class="mb-2 text-[11px] tracking-[0.15em] text-[#6B6455]"
                        >
                            TELEFONE
                        </p>
                        <p class="m-0 text-[15px] text-[#F5EFE3]">
                            {{ ASF.whatsappDisplay }}
                        </p>
                    </div>
                    <div>
                        <p
                            class="mb-2 text-[11px] tracking-[0.15em] text-[#6B6455]"
                        >
                            ENDEREÇO
                        </p>
                        <p
                            class="m-0 text-[15px] leading-relaxed text-[#F5EFE3]"
                        >
                            <template
                                v-for="(line, i) in ASF.addressLines"
                                :key="line"
                            >
                                {{ line
                                }}<br v-if="i < ASF.addressLines.length - 1" />
                            </template>
                        </p>
                    </div>
                    <div>
                        <p
                            class="mb-2 text-[11px] tracking-[0.15em] text-[#6B6455]"
                        >
                            INSTAGRAM
                        </p>
                        <p
                            v-for="ig in ASF.instagram"
                            :key="ig.handle"
                            class="mb-1.5 text-[15px] last:mb-0"
                        >
                            <a
                                :href="ig.href"
                                target="_blank"
                                rel="noopener"
                                class="text-[#F5EFE3] no-underline"
                            >
                                {{ ig.handle }}
                                <span class="text-xs text-[#6B6455]">
                                    · {{ ig.note }}
                                </span>
                            </a>
                        </p>
                    </div>
                </div>
            </div>
        </main>

        <footer class="bg-[#0F0D0A] px-8 py-7 text-center">
            <p class="m-0 text-xs text-[#6B6455]">
                © {{ year }} {{ ASF.name }}. Todos os direitos reservados.
            </p>
        </footer>
    </div>
</template>

<style>
.asf-page {
    --font-asf-body: 'Manrope', system-ui, sans-serif;
    --font-asf-display: 'Newsreader', Georgia, serif;
    font-family: var(--font-asf-body);
}

@keyframes asfFadeUp {
    from {
        opacity: 0;
        transform: translateY(24px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.asf-fade {
    animation: asfFadeUp 0.8s ease both;
}
</style>
