<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { index as processosIndex } from '@/routes/processos';

type Complemento = {
    codigo: number | null;
    descricao: string | null;
    descricao_label: string;
    valor: string | null;
    nome: string | null;
};

type Movimento = {
    codigo: number | null;
    nome: string | null;
    data_hora: string | null;
    data_hora_label: string | null;
    orgao_julgador: string | null;
    complementos: Complemento[];
};

type Assunto = {
    codigo: number | null;
    nome: string | null;
};

defineProps<{
    processo: {
        numero_processo: string;
        numero_formatado: string;
        tribunal: string | null;
        grau: string | null;
        classe_codigo: number | null;
        classe_nome: string | null;
        orgao_julgador: string | null;
        sistema_nome: string | null;
        formato_nome: string | null;
        nivel_sigilo: number | null;
        nivel_sigilo_label: string;
        datajud_id: string | null;
        data_ajuizamento_label: string | null;
        atualizado_em_label: string | null;
        datajud_atualizado_em_label: string | null;
        normalizado_em_label: string | null;
        assuntos: Assunto[];
        movimentos: Movimento[];
    };
}>();
</script>

<template>
    <Head :title="`Processo ${processo.numero_formatado}`" />

    <div class="mb-6">
        <Link
            :href="processosIndex()"
            class="inline-flex items-center rounded-full border border-[#16140F]/22 bg-transparent px-[22px] py-3 text-[13px] font-bold text-[#16140F] no-underline"
        >
            ← Voltar para processos
        </Link>
    </div>

    <article class="mb-6 rounded-2xl border border-[#16140F]/10 bg-[#FBF8F2] p-7">
        <p class="mb-2 text-xs font-bold tracking-[0.22em] text-[#8B6B3D]">
            {{ processo.tribunal }} · {{ processo.grau || '—' }}
        </p>
        <h1 class="m-0 font-[family-name:var(--font-asf-display)] text-[clamp(26px,3vw,36px)] font-medium">
            {{ processo.numero_formatado }}
        </h1>
        <p class="mt-3 mb-0 text-[17px] text-[#2A2620]">
            {{ processo.classe_nome || 'Classe não informada' }}
            <span v-if="processo.classe_codigo" class="text-sm text-[#6B6455]">
                · {{ processo.classe_codigo }}
            </span>
        </p>
        <p class="mt-2 mb-0 text-sm text-[#6B6455]">
            {{ processo.orgao_julgador || 'Órgão julgador não informado' }}
        </p>
        <div class="mt-4 flex flex-wrap gap-2">
            <span class="rounded-full border border-[#16140F]/12 bg-[#F5EFE3] px-3 py-1 text-[11px] font-bold tracking-[0.08em] text-[#8B6B3D]">
                {{ processo.nivel_sigilo_label }}
            </span>
            <span
                v-if="processo.sistema_nome"
                class="rounded-full border border-[#16140F]/12 bg-[#F5EFE3] px-3 py-1 text-[11px] font-bold tracking-[0.08em] text-[#8B6B3D]"
            >
                {{ processo.sistema_nome }}
            </span>
            <span
                v-if="processo.formato_nome"
                class="rounded-full border border-[#16140F]/12 bg-[#F5EFE3] px-3 py-1 text-[11px] font-bold tracking-[0.08em] text-[#8B6B3D]"
            >
                {{ processo.formato_nome }}
            </span>
        </div>
        <div class="mt-6 grid grid-cols-[repeat(auto-fit,minmax(180px,1fr))] gap-4 text-[13px] text-[#6B6455]">
            <div>
                <span class="block text-[11px] font-bold tracking-[0.12em] text-[#8B6B3D]">AJUIZAMENTO</span>
                <span class="mt-1 block text-[#16140F]">{{ processo.data_ajuizamento_label || '—' }}</span>
            </div>
            <div>
                <span class="block text-[11px] font-bold tracking-[0.12em] text-[#8B6B3D]">DATAJUD</span>
                <span class="mt-1 block text-[#16140F]">{{ processo.datajud_atualizado_em_label || '—' }}</span>
            </div>
            <div>
                <span class="block text-[11px] font-bold tracking-[0.12em] text-[#8B6B3D]">ATUALIZADO</span>
                <span class="mt-1 block text-[#16140F]">{{ processo.atualizado_em_label || '—' }}</span>
            </div>
            <div>
                <span class="block text-[11px] font-bold tracking-[0.12em] text-[#8B6B3D]">NORMALIZADO</span>
                <span class="mt-1 block text-[#16140F]">{{ processo.normalizado_em_label || '—' }}</span>
            </div>
            <div v-if="processo.datajud_id">
                <span class="block text-[11px] font-bold tracking-[0.12em] text-[#8B6B3D]">ID DATAJUD</span>
                <span class="mt-1 block break-all text-[#16140F]">{{ processo.datajud_id }}</span>
            </div>
        </div>
    </article>

    <article class="mb-6 rounded-2xl border border-[#16140F]/10 bg-[#FBF8F2] p-7">
        <h2 class="m-0 font-[family-name:var(--font-asf-display)] text-xl font-semibold">Assuntos</h2>
        <div v-if="processo.assuntos.length === 0" class="mt-4 text-sm text-[#6B6455]">
            Nenhum assunto informado.
        </div>
        <div class="mt-4 flex flex-col gap-2">
            <p
                v-for="(assunto, index) in processo.assuntos"
                :key="`${assunto.codigo}-${index}`"
                class="m-0 rounded-xl border border-[#16140F]/10 bg-[#F5EFE3] px-4 py-3 text-sm"
            >
                {{ assunto.nome || 'Assunto' }}
                <span v-if="assunto.codigo" class="text-[#6B6455]"> · {{ assunto.codigo }}</span>
            </p>
        </div>
    </article>

    <article class="rounded-2xl border border-[#16140F]/10 bg-[#FBF8F2] p-7">
        <h2 class="m-0 font-[family-name:var(--font-asf-display)] text-xl font-semibold">
            Movimentações
        </h2>
        <p class="mt-1.5 mb-5 text-sm text-[#6B6455]">
            {{ processo.movimentos.length }} andamento{{ processo.movimentos.length === 1 ? '' : 's' }} extraído{{ processo.movimentos.length === 1 ? '' : 's' }} da API.
        </p>
        <div v-if="processo.movimentos.length === 0" class="text-sm text-[#6B6455]">
            Nenhum movimento registrado.
        </div>
        <ol class="m-0 flex list-none flex-col gap-0 p-0">
            <li
                v-for="(movimento, index) in processo.movimentos"
                :key="`${movimento.codigo}-${movimento.data_hora}-${index}`"
                class="relative border-l border-[#16140F]/14 py-4 pl-6 first:pt-0 last:pb-0"
            >
                <span class="absolute top-5 -left-[5px] size-2.5 rounded-full bg-[#A9834C] first:top-1" />
                <p class="m-0 text-[15px] font-bold">{{ movimento.nome || 'Movimento' }}</p>
                <p class="mt-1 mb-0 text-[13px] text-[#6B6455]">
                    {{ movimento.data_hora_label || 'Data não informada' }}
                    <template v-if="movimento.codigo"> · código {{ movimento.codigo }}</template>
                </p>
                <p v-if="movimento.orgao_julgador" class="mt-1 mb-0 text-[12px] text-[#6B6455]">
                    {{ movimento.orgao_julgador }}
                </p>
                <ul
                    v-if="movimento.complementos.length"
                    class="mt-3 mb-0 flex list-none flex-col gap-1.5 p-0"
                >
                    <li
                        v-for="(complemento, complementoIndex) in movimento.complementos"
                        :key="`${complemento.codigo}-${complementoIndex}`"
                        class="rounded-lg border border-[#16140F]/10 bg-[#F5EFE3] px-3 py-2 text-[13px]"
                    >
                        <span class="block text-[10px] font-bold tracking-[0.08em] text-[#8B6B3D]">
                            {{ complemento.descricao_label }}
                        </span>
                        <span class="mt-0.5 block text-[#16140F]">
                            {{ complemento.nome || complemento.valor || '—' }}
                        </span>
                    </li>
                </ul>
            </li>
        </ol>
    </article>
</template>
