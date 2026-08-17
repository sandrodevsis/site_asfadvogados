<script setup lang="ts">
import { Form, Head, Link, router, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
import InputError from '@/components/InputError.vue';
import { index as processosIndex, show as showProcesso, store as storeProcesso } from '@/routes/processos';

type UltimoMovimento = {
    nome: string | null;
    codigo: number | string | null;
    data_hora: string | null;
    data_hora_label: string | null;
};

export type ProcessoListItem = {
    numero_processo: string;
    numero_formatado: string;
    tribunal: string | null;
    grau: string | null;
    classe_nome: string | null;
    orgao_julgador: string | null;
    sistema_nome: string | null;
    formato_nome: string | null;
    nivel_sigilo: number | null;
    nivel_sigilo_label: string;
    data_ajuizamento_label: string | null;
    atualizado_em_label: string | null;
    ultimo_movimento: UltimoMovimento | null;
};

type FilaItem = {
    id: number;
    numero_processo: string;
    numero_formatado: string;
    tribunal: string;
    status: string;
    status_label: string;
    mensagem_erro: string | null;
    criado_em_label: string | null;
    processado_em_label: string | null;
};

const props = defineProps<{
    filters: { q: string; tribunal: string };
    stats: { extraidos: number; pendentes: number; nao_encontrados: number };
    tribunais: string[];
    processos: {
        data: ProcessoListItem[];
        from: number | null;
        to: number | null;
        total: number;
        prev_url: string | null;
        next_url: string | null;
    };
    fila: FilaItem[];
}>();

const page = usePage();
const saved = computed(() => (page.props.status as string | undefined) ?? '');

function statusClass(status: string): string {
    if (status === 'sucesso') {
        return 'border-[#4A7C59]/30 bg-[#4A7C59]/14 text-[#3D6B4C]';
    }

    if (status === 'nao_encontrado' || status === 'erro') {
        return 'border-[#8B3D3D]/25 bg-[#8B3D3D]/10 text-[#8B3D3D]';
    }

    return 'border-[#A9834C]/30 bg-[#A9834C]/14 text-[#8B6B3D]';
}

function onFilter(event: Event): void {
    const form = event.target as HTMLFormElement;
    const data = new FormData(form);
    const q = String(data.get('q') ?? '');
    const tribunal = String(data.get('tribunal') ?? '');

    router.get(
        processosIndex.url({
            query: {
                ...(q !== '' ? { q } : {}),
                ...(tribunal !== '' ? { tribunal } : {}),
            },
        }),
        {},
        { preserveState: true },
    );
}
</script>

<template>
    <Head title="Processos CNJ" />

    <div class="flex flex-col gap-6">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div>
                <p class="mb-2 text-xs font-bold tracking-[0.22em] text-[#8B6B3D]">
                    API DO CNJ
                </p>
                <h1 class="m-0 font-[family-name:var(--font-asf-display)] text-[clamp(28px,3vw,36px)] font-medium">
                    Acompanhamento de processos
                </h1>
                <p class="mt-3 mb-0 max-w-[560px] text-[15px] leading-relaxed text-[#6B6455]">
                    Processos extraídos da API pública do DataJud, com movimentos, classe e órgão julgador.
                </p>
                <p v-if="saved" class="mt-2 mb-0 text-sm text-[#3D6B4C]">
                    {{ saved }}
                </p>
            </div>
        </div>

        <div class="grid grid-cols-[repeat(auto-fit,minmax(180px,1fr))] gap-4">
            <article class="rounded-2xl border border-[#16140F]/10 bg-[#FBF8F2] p-5">
                <p class="m-0 text-[11px] font-bold tracking-[0.14em] text-[#8B6B3D]">EXTRAÍDOS</p>
                <p class="mt-2 mb-0 font-[family-name:var(--font-asf-display)] text-[32px] font-semibold">
                    {{ stats.extraidos }}
                </p>
            </article>
            <article class="rounded-2xl border border-[#16140F]/10 bg-[#FBF8F2] p-5">
                <p class="m-0 text-[11px] font-bold tracking-[0.14em] text-[#8B6B3D]">FILA PENDENTE</p>
                <p class="mt-2 mb-0 font-[family-name:var(--font-asf-display)] text-[32px] font-semibold">
                    {{ stats.pendentes }}
                </p>
            </article>
            <article class="rounded-2xl border border-[#16140F]/10 bg-[#FBF8F2] p-5">
                <p class="m-0 text-[11px] font-bold tracking-[0.14em] text-[#8B6B3D]">NÃO ENCONTRADOS</p>
                <p class="mt-2 mb-0 font-[family-name:var(--font-asf-display)] text-[32px] font-semibold">
                    {{ stats.nao_encontrados }}
                </p>
            </article>
        </div>

        <article class="rounded-2xl border border-[#16140F]/10 bg-[#FBF8F2] p-7">
            <h2 class="m-0 font-[family-name:var(--font-asf-display)] text-xl font-semibold">
                Solicitar extração
            </h2>
            <p class="mt-1.5 mb-5 text-sm text-[#6B6455]">
                Inclui o número na fila para a API do CNJ buscar os andamentos.
            </p>
            <Form
                v-bind="storeProcesso.form()"
                class="grid grid-cols-[repeat(auto-fit,minmax(180px,1fr))] items-end gap-4"
                v-slot="{ errors, processing }"
            >
                <label class="flex flex-col gap-2">
                    <span class="text-[11px] font-bold tracking-[0.12em] text-[#8B6B3D]">NÚMERO CNJ</span>
                    <input
                        type="text"
                        name="numero_processo"
                        required
                        placeholder="0714565-85.2026.8.07.0020"
                        class="rounded-[10px] border border-[#16140F]/18 bg-[#F5EFE3] px-4 py-[13px] text-sm text-[#16140F] outline-none focus:border-[#A9834C]"
                    />
                    <InputError :message="errors.numero_processo" />
                </label>
                <label class="flex flex-col gap-2">
                    <span class="text-[11px] font-bold tracking-[0.12em] text-[#8B6B3D]">TRIBUNAL</span>
                    <input
                        type="text"
                        name="tribunal"
                        value="tjdft"
                        required
                        class="rounded-[10px] border border-[#16140F]/18 bg-[#F5EFE3] px-4 py-[13px] text-sm text-[#16140F] outline-none focus:border-[#A9834C]"
                    />
                    <InputError :message="errors.tribunal" />
                </label>
                <button
                    type="submit"
                    class="asf-btn-dark cursor-pointer rounded-full border-0 bg-[#16140F] px-6 py-3.5 text-sm font-bold text-[#F5EFE3] disabled:opacity-60"
                    :disabled="processing"
                >
                    {{ processing ? 'Enviando...' : 'Adicionar à fila' }}
                </button>
            </Form>
        </article>

        <article class="overflow-hidden rounded-2xl border border-[#16140F]/10 bg-[#FBF8F2]">
            <div class="flex flex-wrap items-center justify-between gap-3.5 border-b border-[#16140F]/10 px-7 py-6">
                <div>
                    <h2 class="m-0 font-[family-name:var(--font-asf-display)] text-xl font-semibold">
                        Processos extraídos
                    </h2>
                    <p class="mt-1 mb-0 text-[13px] text-[#6B6455]">
                        {{ processos.total }} registro{{ processos.total === 1 ? '' : 's' }}
                    </p>
                </div>
                <form class="flex flex-wrap gap-2.5" @submit.prevent="onFilter">
                    <input
                        type="search"
                        name="q"
                        :value="filters.q"
                        placeholder="Número, classe ou tribunal"
                        class="rounded-full border border-[#16140F]/18 bg-[#F5EFE3] px-4 py-2.5 text-sm text-[#16140F] outline-none focus:border-[#A9834C]"
                    />
                    <select
                        name="tribunal"
                        :value="filters.tribunal"
                        class="cursor-pointer rounded-full border border-[#16140F]/18 bg-[#F5EFE3] px-4 py-2.5 text-sm text-[#16140F] outline-none focus:border-[#A9834C]"
                    >
                        <option value="">Todos os tribunais</option>
                        <option v-for="item in tribunais" :key="item" :value="item">
                            {{ item }}
                        </option>
                    </select>
                    <button
                        type="submit"
                        class="cursor-pointer rounded-full border-0 bg-[#16140F] px-5 py-2.5 text-[13px] font-bold text-[#F5EFE3]"
                    >
                        Filtrar
                    </button>
                </form>
            </div>

            <div v-if="processos.data.length === 0" class="px-7 py-10 text-sm text-[#6B6455]">
                Nenhum processo extraído encontrado.
            </div>

            <div class="overflow-x-auto">
                <table v-if="processos.data.length" class="w-full min-w-[860px] border-collapse text-left text-sm">
                    <thead>
                        <tr class="border-b border-[#16140F]/10 text-xs tracking-[0.08em] text-[#6B6455]">
                            <th class="px-5 py-4 font-bold">Processo</th>
                            <th class="px-5 py-4 font-bold">Classe</th>
                            <th class="px-5 py-4 font-bold">Órgão</th>
                            <th class="px-5 py-4 font-bold">Último movimento</th>
                            <th class="px-5 py-4 font-bold">Atualização</th>
                            <th class="px-5 py-4 font-bold"></th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr
                            v-for="item in processos.data"
                            :key="item.numero_processo"
                            class="border-b border-[#16140F]/8 last:border-0"
                        >
                            <td class="px-5 py-4">
                                <span class="block font-bold">{{ item.numero_formatado }}</span>
                                <span class="text-xs text-[#6B6455]">
                                    {{ item.tribunal }} · {{ item.grau || '—' }}
                                    <template v-if="item.data_ajuizamento_label">
                                        · ajuizado {{ item.data_ajuizamento_label }}
                                    </template>
                                </span>
                            </td>
                            <td class="px-5 py-4">
                                <span class="block">{{ item.classe_nome || '—' }}</span>
                                <span class="text-xs text-[#6B6455]">
                                    {{ item.sistema_nome || 'Sistema não informado' }}
                                    <template v-if="item.formato_nome"> · {{ item.formato_nome }}</template>
                                </span>
                            </td>
                            <td class="px-5 py-4 text-[#6B6455]">
                                <span class="block">{{ item.orgao_julgador || '—' }}</span>
                                <span class="mt-1 inline-block rounded-full border border-[#16140F]/12 px-2.5 py-0.5 text-[11px] font-bold tracking-[0.06em] text-[#8B6B3D]">
                                    {{ item.nivel_sigilo_label }}
                                </span>
                            </td>
                            <td class="px-5 py-4">
                                <span class="block">{{ item.ultimo_movimento?.nome || '—' }}</span>
                                <span class="text-xs text-[#6B6455]">
                                    {{ item.ultimo_movimento?.data_hora_label || '' }}
                                </span>
                            </td>
                            <td class="px-5 py-4 text-[#6B6455]">{{ item.atualizado_em_label || '—' }}</td>
                            <td class="px-5 py-4 text-right">
                                <Link
                                    :href="showProcesso(item.numero_processo)"
                                    class="text-[13px] font-bold text-[#8B6B3D] no-underline"
                                >
                                    Acompanhar
                                </Link>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div
                v-if="processos.total > 0"
                class="flex flex-wrap items-center justify-between gap-3 border-t border-[#16140F]/10 px-7 py-4 text-[13px] text-[#6B6455]"
            >
                <span>
                    {{ processos.from }}–{{ processos.to }} de {{ processos.total }}
                </span>
                <span class="flex gap-3">
                    <Link
                        v-if="processos.prev_url"
                        :href="processos.prev_url"
                        class="font-bold text-[#8B6B3D] no-underline"
                    >
                        ← Anterior
                    </Link>
                    <Link
                        v-if="processos.next_url"
                        :href="processos.next_url"
                        class="font-bold text-[#8B6B3D] no-underline"
                    >
                        Próxima →
                    </Link>
                </span>
            </div>
        </article>

        <article class="overflow-hidden rounded-2xl border border-[#16140F]/10 bg-[#FBF8F2]">
            <div class="border-b border-[#16140F]/10 px-7 py-6">
                <h2 class="m-0 font-[family-name:var(--font-asf-display)] text-xl font-semibold">
                    Fila de extração
                </h2>
                <p class="mt-1.5 mb-0 text-[13px] text-[#6B6455]">
                    Últimas solicitações enviadas à API do CNJ.
                </p>
            </div>
            <div v-if="fila.length === 0" class="px-7 py-10 text-sm text-[#6B6455]">
                Nenhuma solicitação na fila.
            </div>
            <div
                v-for="item in fila"
                :key="item.id"
                class="flex flex-wrap items-center gap-4 border-b border-[#16140F]/7 px-7 py-[16px] last:border-0"
            >
                <span class="flex min-w-[220px] flex-1 flex-col leading-snug">
                    <span class="text-[15px] font-bold">{{ item.numero_formatado }}</span>
                    <span class="text-xs text-[#6B6455]">
                        {{ item.tribunal }} · solicitado {{ item.criado_em_label }}
                    </span>
                </span>
                <span
                    class="rounded-full border px-3.5 py-1.5 text-xs font-bold"
                    :class="statusClass(item.status)"
                >
                    {{ item.status_label }}
                </span>
                <Link
                    v-if="item.status === 'sucesso'"
                    :href="showProcesso(item.numero_processo)"
                    class="text-[13px] font-bold text-[#8B6B3D] no-underline"
                >
                    Ver processo
                </Link>
            </div>
        </article>
    </div>
</template>
