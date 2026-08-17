<script setup lang="ts">
import { Head, Link, useForm, usePage } from '@inertiajs/vue3';
import { computed, ref, watch } from 'vue';
import SiteSectionOrderField from '@/components/content/SiteSectionOrderField.vue';
import { index as siteIndex, update } from '@/routes/content/site';
import type { QuemSomosForm } from '@/types/site-modules';

const props = defineProps<{
    qs: QuemSomosForm;
}>();

const page = usePage();
const qsSaved = ref((page.props.status as string | undefined) ?? '');

const qs = useForm({
    eyebrow: props.qs.eyebrow,
    title: props.qs.title,
    body: props.qs.body,
    stat1Value: props.qs.stat1Value,
    stat1Label: props.qs.stat1Label,
    stat2Value: props.qs.stat2Value,
    stat2Label: props.qs.stat2Label,
    stat3Value: props.qs.stat3Value,
    stat3Label: props.qs.stat3Label,
});

const qsTitlePreview = computed(() => (qs.title || '').split('\n'));
const qsBodyPreview = computed(() =>
    (qs.body || '')
        .split('\n\n')
        .filter((paragraph) => paragraph.trim()),
);
const qsBodyChars = computed(() => `${(qs.body || '').length} caracteres`);

watch(
    () => [
        qs.eyebrow,
        qs.title,
        qs.body,
        qs.stat1Value,
        qs.stat1Label,
        qs.stat2Value,
        qs.stat2Label,
        qs.stat3Value,
        qs.stat3Label,
    ],
    () => {
        if (qsSaved.value && !qs.processing) {
            qsSaved.value = '';
        }
    },
);

function onQsSave(): void {
    qs.clearErrors();
    qs.put(update.url(props.qs.slug), {
        preserveScroll: true,
        onSuccess: () => {
            qsSaved.value =
                (page.props.status as string | undefined) ||
                'Alterações salvas. A seção "Quem somos" foi atualizada no site.';
        },
    });
}
</script>

<template>
    <Head title='Editar seção "Quem somos"' />

    <div class="mb-6">
        <Link
            :href="siteIndex()"
            class="inline-flex items-center rounded-full border border-[#16140F]/22 bg-transparent px-[22px] py-3 text-[13px] font-bold text-[#16140F] no-underline"
        >
            ← Voltar
        </Link>
    </div>

    <div class="flex flex-col gap-6">
        <SiteSectionOrderField
            :slug="props.qs.slug"
            :sort-order="props.qs.sort_order"
            :modules-count="props.qs.modules_count"
        />
        <div class="rounded-2xl border border-[#16140F]/10 bg-[#FBF8F2] p-7">
            <h2 class="m-0 mb-1.5 font-[family-name:var(--font-asf-display)] text-xl font-semibold">
                Conteúdo da seção
            </h2>
            <p class="m-0 mb-[26px] text-sm text-[#6B6455]">
                Estes campos alimentam a seção "Quem somos" da página inicial.
            </p>

            <div class="flex flex-col gap-[22px]">
                <div class="grid grid-cols-1 gap-[18px] md:grid-cols-2">
                    <label class="flex flex-col gap-2">
                        <span class="text-[11px] font-bold tracking-[0.12em] text-[#8B6B3D]">
                            RÓTULO (SOBRETÍTULO)
                        </span>
                        <input
                            v-model="qs.eyebrow"
                            type="text"
                            class="rounded-[10px] border border-[#16140F]/18 bg-[#F5EFE3] px-4 py-[13px] text-sm text-[#16140F] outline-none focus:border-[#A9834C]"
                            :class="{ 'border-[#9E4A3C]': qs.errors.eyebrow }"
                        />
                        <span v-if="qs.errors.eyebrow" class="text-xs text-[#8C4234]">
                            {{ qs.errors.eyebrow }}
                        </span>
                        <span v-else class="text-xs text-[#6B6455]">
                            Aparece em caixa alta acima do título.
                        </span>
                    </label>

                    <label class="flex flex-col gap-2">
                        <span class="text-[11px] font-bold tracking-[0.12em] text-[#8B6B3D]">
                            TÍTULO
                        </span>
                        <textarea
                            v-model="qs.title"
                            rows="2"
                            class="resize-y rounded-[10px] border border-[#16140F]/18 bg-[#F5EFE3] px-4 py-[13px] font-[family-name:var(--font-asf-display)] text-lg leading-[1.35] text-[#16140F] outline-none focus:border-[#A9834C]"
                            :class="{ 'border-[#9E4A3C]': qs.errors.title }"
                        />
                        <span v-if="qs.errors.title" class="text-xs text-[#8C4234]">
                            {{ qs.errors.title }}
                        </span>
                        <span v-else class="text-xs text-[#6B6455]">
                            Quebre a linha com Enter para dividir o título em duas linhas.
                        </span>
                    </label>
                </div>

                <label class="flex flex-col gap-2">
                    <span class="text-[11px] font-bold tracking-[0.12em] text-[#8B6B3D]">
                        DESCRIÇÃO
                    </span>
                    <textarea
                        v-model="qs.body"
                        rows="8"
                        class="resize-y rounded-[10px] border border-[#16140F]/18 bg-[#F5EFE3] px-4 py-3.5 text-sm leading-[1.7] text-[#16140F] outline-none focus:border-[#A9834C]"
                        :class="{ 'border-[#9E4A3C]': qs.errors.body }"
                    />
                    <span v-if="qs.errors.body" class="text-xs text-[#8C4234]">
                        {{ qs.errors.body }}
                    </span>
                    <span v-else class="text-xs text-[#6B6455]">
                        Deixe uma linha em branco entre parágrafos. {{ qsBodyChars }}
                    </span>
                </label>

                <div class="border-t border-[#16140F]/10 pt-2">
                    <p class="m-0 mb-1 text-[11px] font-bold tracking-[0.12em] text-[#8B6B3D]">
                        NÚMEROS EM DESTAQUE
                    </p>
                    <p class="m-0 mb-[18px] text-[13px] text-[#6B6455]">
                        Os três indicadores exibidos abaixo da descrição.
                    </p>
                    <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
                        <div class="grid grid-cols-[110px_1fr] gap-3">
                            <input
                                v-model="qs.stat1Value"
                                type="text"
                                placeholder="24"
                                class="rounded-[10px] border border-[#16140F]/18 bg-[#F5EFE3] px-3.5 py-3 font-[family-name:var(--font-asf-display)] text-[17px] font-semibold text-[#16140F] outline-none focus:border-[#A9834C]"
                            />
                            <input
                                v-model="qs.stat1Label"
                                type="text"
                                placeholder="Estados atendidos"
                                class="rounded-[10px] border border-[#16140F]/18 bg-[#F5EFE3] px-3.5 py-3 text-sm text-[#16140F] outline-none focus:border-[#A9834C]"
                            />
                        </div>
                        <div class="grid grid-cols-[110px_1fr] gap-3">
                            <input
                                v-model="qs.stat2Value"
                                type="text"
                                placeholder="3.000+"
                                class="rounded-[10px] border border-[#16140F]/18 bg-[#F5EFE3] px-3.5 py-3 font-[family-name:var(--font-asf-display)] text-[17px] font-semibold text-[#16140F] outline-none focus:border-[#A9834C]"
                            />
                            <input
                                v-model="qs.stat2Label"
                                type="text"
                                placeholder="Clientes atendidos"
                                class="rounded-[10px] border border-[#16140F]/18 bg-[#F5EFE3] px-3.5 py-3 text-sm text-[#16140F] outline-none focus:border-[#A9834C]"
                            />
                        </div>
                        <div class="grid grid-cols-[110px_1fr] gap-3">
                            <input
                                v-model="qs.stat3Value"
                                type="text"
                                placeholder="2"
                                class="rounded-[10px] border border-[#16140F]/18 bg-[#F5EFE3] px-3.5 py-3 font-[family-name:var(--font-asf-display)] text-[17px] font-semibold text-[#16140F] outline-none focus:border-[#A9834C]"
                            />
                            <input
                                v-model="qs.stat3Label"
                                type="text"
                                placeholder="Áreas de atuação nacional"
                                class="rounded-[10px] border border-[#16140F]/18 bg-[#F5EFE3] px-3.5 py-3 text-sm text-[#16140F] outline-none focus:border-[#A9834C]"
                            />
                        </div>
                    </div>
                </div>

                <div class="flex flex-wrap items-center gap-3.5 pt-2">
                    <button
                        type="button"
                        class="asf-btn-dark cursor-pointer rounded-full border-0 bg-[#16140F] px-7 py-3.5 text-sm font-bold text-[#F5EFE3] hover:bg-[#2A2620] disabled:opacity-60"
                        :disabled="qs.processing"
                        @click="onQsSave"
                    >
                        {{ qs.processing ? 'Salvando...' : 'Salvar alterações' }}
                    </button>
                    <Link
                        :href="`/#${props.qs.anchor}`"
                        target="_blank"
                        rel="noopener"
                        class="text-[13px] font-bold text-[#8B6B3D] no-underline"
                    >
                        Ver no site →
                    </Link>
                </div>

                <p
                    v-if="Object.keys(qs.errors).length"
                    class="m-0 rounded-[10px] border border-[#9E4A3C]/35 bg-[#9E4A3C]/10 px-4 py-[13px] text-sm text-[#8C4234]"
                >
                    Não foi possível salvar. Verifique os campos e tente novamente.
                </p>

                <p
                    v-if="qsSaved"
                    class="m-0 rounded-[10px] border border-[#4A7C59]/32 bg-[#4A7C59]/12 px-4 py-[13px] text-sm text-[#3D6B4C]"
                >
                    {{ qsSaved }}
                </p>
            </div>
        </div>

        <div class="overflow-hidden rounded-2xl border border-[#16140F]/14 bg-[#F5EFE3]">
            <div
                class="flex items-center justify-between gap-3 border-b border-[#16140F]/10 bg-[#FBF8F2] px-6 py-4"
            >
                <span class="text-[11px] font-bold tracking-[0.14em] text-[#8B6B3D]">
                    PRÉVIA NO SITE
                </span>
                <span class="text-xs text-[#6B6455]">Atualiza em tempo real</span>
            </div>
            <div class="flex flex-wrap gap-8 px-8 py-10">
                <div class="min-w-[170px] flex-[1_1_180px]">
                    <p class="mb-3.5 text-[11px] font-bold tracking-[0.22em] text-[#8B6B3D]">
                        {{ qs.eyebrow }}
                    </p>
                    <h2
                        class="m-0 font-[family-name:var(--font-asf-display)] text-[30px] leading-[1.15] font-medium"
                    >
                        <span
                            v-for="(line, index) in qsTitlePreview"
                            :key="`${index}-${line}`"
                            class="block"
                        >
                            {{ line }}
                        </span>
                    </h2>
                </div>
                <div class="flex min-w-[240px] flex-[2_1_260px] flex-col gap-3.5">
                    <p
                        v-for="(para, index) in qsBodyPreview"
                        :key="`${index}-${para.slice(0, 24)}`"
                        class="m-0 text-sm leading-[1.7] text-[#2A2620]"
                    >
                        {{ para }}
                    </p>
                    <div class="mt-2 flex flex-wrap gap-7 border-t border-[#16140F]/12 pt-6">
                        <div>
                            <p
                                class="m-0 font-[family-name:var(--font-asf-display)] text-[28px] font-semibold text-[#16140F]"
                            >
                                {{ qs.stat1Value }}
                            </p>
                            <p class="mt-1.5 mb-0 text-xs text-[#6B6455]">
                                {{ qs.stat1Label }}
                            </p>
                        </div>
                        <div>
                            <p
                                class="m-0 font-[family-name:var(--font-asf-display)] text-[28px] font-semibold text-[#16140F]"
                            >
                                {{ qs.stat2Value }}
                            </p>
                            <p class="mt-1.5 mb-0 text-xs text-[#6B6455]">
                                {{ qs.stat2Label }}
                            </p>
                        </div>
                        <div>
                            <p
                                class="m-0 font-[family-name:var(--font-asf-display)] text-[28px] font-semibold text-[#16140F]"
                            >
                                {{ qs.stat3Value }}
                            </p>
                            <p class="mt-1.5 mb-0 text-xs text-[#6B6455]">
                                {{ qs.stat3Label }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
