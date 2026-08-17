<script setup lang="ts">
import { Head, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
import { whatsappLink } from '@/data/asf';

const page = usePage();
const user = computed(() => page.props.auth.user);

const firstName = computed(() => {
    const parts = (user.value?.name ?? '').trim().split(/\s+/).filter(Boolean);

    if (parts.length >= 2 && parts[1].length > 2) {
        return `${parts[0]} ${parts[1]}`;
    }

    return parts[0] ?? 'cliente';
});

const lawyerWhatsapp = whatsappLink(
    'Olá! Sou cliente da ASF e gostaria de falar sobre o meu processo.',
);

const summary = [
    { label: 'PROCESSOS ATIVOS', value: '2', hint: 'em acompanhamento' },
    { label: 'ANDAMENTOS NO MÊS', value: '7', hint: '2 exigem sua atenção' },
    { label: 'DOCUMENTOS', value: '9', hint: 'disponíveis para download' },
];

const cases = [
    {
        area: 'CONCURSOS',
        title: 'Reversão de eliminação no TAF',
        number: '0801234-56.2026.4.01.3400',
        court: 'TRF 1ª Região',
        status: 'Em andamento',
        statusTone: 'ok' as const,
        phase: 'Aguardando decisão em 2ª instância',
        progress: 65,
        lawyer: 'Dr. Bruno Gabriel',
        lastUpdate: '10 de agosto de 2026',
    },
    {
        area: 'SERVIDORES',
        title: 'Defesa em Processo Administrativo Disciplinar',
        number: '0009876-54.2026.8.07.0001',
        court: 'TJDFT',
        status: 'Aguardando prazo',
        statusTone: 'muted' as const,
        phase: 'Prazo para manifestação da comissão',
        progress: 30,
        lawyer: 'Dra. Nayara França',
        lastUpdate: '4 de agosto de 2026',
    },
];

const timeline = [
    { text: 'Petição de recurso protocolada no TRF 1ª Região.', date: '10 de agosto de 2026' },
    { text: 'Documentos complementares recebidos e anexados ao processo.', date: '6 de agosto de 2026' },
    { text: 'Manifestação enviada à comissão do PAD.', date: '4 de agosto de 2026' },
    { text: 'Reunião de alinhamento realizada com Dra. Nayara França.', date: '28 de julho de 2026' },
];

const documents = [
    { name: 'Procuração assinada.pdf', meta: 'PDF · 240 KB · 12/07/2026' },
    { name: 'Petição inicial — TAF.pdf', meta: 'PDF · 1,1 MB · 18/07/2026' },
    { name: 'Recurso administrativo.pdf', meta: 'PDF · 780 KB · 02/08/2026' },
    { name: 'Defesa PAD — manifestação.pdf', meta: 'PDF · 620 KB · 04/08/2026' },
];

function badgeClass(tone: 'gold' | 'ok' | 'muted') {
    if (tone === 'ok') {
        return 'border-[#4A7C59]/30 bg-[#4A7C59]/14 text-[#3D6B4C]';
    }

    if (tone === 'muted') {
        return 'border-[#16140F]/14 bg-[#16140F]/6 text-[#6B6455]';
    }

    return 'border-[#A9834C]/35 bg-[#A9834C]/14 text-[#7A5A28]';
}
</script>

<template>
    <Head title="Área do cliente" />

    <div>
            <div class="mb-9">
                <p class="mb-2.5 text-[11px] font-bold tracking-[0.2em] text-[#8B6B3D]">
                    BEM-VINDO(A)
                </p>
                <h1
                    class="mb-2.5 font-[family-name:var(--font-asf-display)] text-[clamp(28px,3.4vw,40px)] leading-[1.15] font-medium"
                >
                    Olá, {{ firstName }}.
                </h1>
                <p class="m-0 max-w-[560px] text-base leading-[1.7] text-[#6B6455]">
                    Aqui você acompanha cada etapa do seu processo. Clareza em
                    todas as fases é um dos nossos valores inegociáveis.
                </p>
            </div>

            <div class="mb-9 grid grid-cols-[repeat(auto-fit,minmax(220px,1fr))] gap-5">
                <article
                    v-for="item in summary"
                    :key="item.label"
                    class="rounded-2xl border border-[#16140F]/10 bg-[#FBF8F2] p-6"
                >
                    <p class="mb-3 text-[11px] font-bold tracking-[0.14em] text-[#8B6B3D]">
                        {{ item.label }}
                    </p>
                    <p class="mb-1.5 font-[family-name:var(--font-asf-display)] text-[32px] font-semibold">
                        {{ item.value }}
                    </p>
                    <p class="m-0 text-xs text-[#6B6455]">{{ item.hint }}</p>
                </article>
            </div>

            <section class="mb-9">
                <h2 class="mb-5 font-[family-name:var(--font-asf-display)] text-2xl font-semibold">
                    Meus processos
                </h2>
                <div class="flex flex-col gap-4">
                    <article
                        v-for="item in cases"
                        :key="item.number"
                        class="rounded-2xl border border-[#16140F]/10 bg-[#FBF8F2] p-7"
                    >
                        <div class="mb-5 flex flex-wrap items-start justify-between gap-4">
                            <div>
                                <span
                                    class="inline-block rounded-full border px-3.5 py-1.5 text-[11px] font-bold tracking-[0.08em] whitespace-nowrap"
                                    :class="badgeClass('gold')"
                                >
                                    {{ item.area }}
                                </span>
                                <h3
                                    class="mt-3 mb-1.5 font-[family-name:var(--font-asf-display)] text-[21px] font-semibold"
                                >
                                    {{ item.title }}
                                </h3>
                                <p class="m-0 text-[13px] text-[#6B6455]">
                                    Processo nº {{ item.number }} · {{ item.court }}
                                </p>
                            </div>
                            <span
                                class="inline-block rounded-full border px-3.5 py-1.5 text-[11px] font-bold tracking-[0.08em] whitespace-nowrap"
                                :class="badgeClass(item.statusTone)"
                            >
                                {{ item.status }}
                            </span>
                        </div>
                        <div class="mb-[18px]">
                            <div class="mb-2 flex justify-between text-xs text-[#6B6455]">
                                <span>{{ item.phase }}</span>
                                <span>{{ item.progress }}%</span>
                            </div>
                            <div class="h-2 overflow-hidden rounded-full bg-[#16140F]/9">
                                <div
                                    class="h-full rounded-full bg-[#A9834C]"
                                    :style="{ width: `${item.progress}%` }"
                                />
                            </div>
                        </div>
                        <div
                            class="flex flex-wrap gap-6 border-t border-[#16140F]/8 pt-[18px]"
                        >
                            <span class="flex flex-col gap-1">
                                <span class="text-[11px] font-bold tracking-[0.12em] text-[#8B6B3D]">
                                    ADVOGADO RESPONSÁVEL
                                </span>
                                <span class="text-sm">{{ item.lawyer }}</span>
                            </span>
                            <span class="flex flex-col gap-1">
                                <span class="text-[11px] font-bold tracking-[0.12em] text-[#8B6B3D]">
                                    ÚLTIMA MOVIMENTAÇÃO
                                </span>
                                <span class="text-sm">{{ item.lastUpdate }}</span>
                            </span>
                        </div>
                    </article>
                </div>
            </section>

            <div class="grid grid-cols-[repeat(auto-fit,minmax(320px,1fr))] gap-5">
                <section class="rounded-2xl border border-[#16140F]/10 bg-[#FBF8F2] p-7">
                    <h2 class="mb-5 font-[family-name:var(--font-asf-display)] text-xl font-semibold">
                        Andamentos recentes
                    </h2>
                    <div class="flex flex-col gap-[18px]">
                        <div
                            v-for="item in timeline"
                            :key="item.date + item.text"
                            class="flex items-start gap-3.5"
                        >
                            <span class="mt-[7px] size-2 shrink-0 rounded-full bg-[#A9834C]" />
                            <span class="flex flex-col gap-1">
                                <span class="text-sm leading-[1.55] text-[#2A2620]">{{ item.text }}</span>
                                <span class="text-xs text-[#6B6455]">{{ item.date }}</span>
                            </span>
                        </div>
                    </div>
                </section>

                <section class="rounded-2xl border border-[#16140F]/10 bg-[#FBF8F2] p-7">
                    <h2 class="mb-5 font-[family-name:var(--font-asf-display)] text-xl font-semibold">
                        Meus documentos
                    </h2>
                    <div class="flex flex-col">
                        <div
                            v-for="doc in documents"
                            :key="doc.name"
                            class="flex items-center justify-between gap-4 border-b border-[#16140F]/8 py-3.5 last:border-0"
                        >
                            <span class="flex flex-col leading-snug">
                                <span class="text-sm font-semibold">{{ doc.name }}</span>
                                <span class="text-xs text-[#6B6455]">{{ doc.meta }}</span>
                            </span>
                            <a
                                href="#baixar"
                                class="text-[13px] font-bold whitespace-nowrap text-[#8B6B3D] no-underline"
                                @click.prevent
                            >
                                Baixar
                            </a>
                        </div>
                    </div>
                </section>
            </div>

            <section
                class="mt-5 flex flex-wrap items-center justify-between gap-6 rounded-2xl bg-[#16140F] p-9"
            >
                <div class="max-w-[520px]">
                    <h2
                        class="mb-2.5 font-[family-name:var(--font-asf-display)] text-2xl font-medium text-[#F5EFE3]"
                    >
                        Ficou com alguma dúvida?
                    </h2>
                    <p class="m-0 text-[15px] leading-[1.7] text-[#F5EFE3]/70">
                        Nosso time responde em até 1 dia útil. Sua luta não é
                        solitária — estamos com você em cada etapa.
                    </p>
                </div>
                <a
                    :href="lawyerWhatsapp"
                    target="_blank"
                    rel="noopener"
                    class="rounded-full bg-[#A9834C] px-[30px] py-4 text-sm font-bold whitespace-nowrap text-[#16140F] no-underline"
                >
                    Falar no WhatsApp
                </a>
            </section>
    </div>
</template>
