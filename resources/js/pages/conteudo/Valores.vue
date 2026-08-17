<script setup lang="ts">
import { Head, Link, router, useForm, usePage } from '@inertiajs/vue3';
import { ref, watch } from 'vue';
import SiteSectionOrderField from '@/components/content/SiteSectionOrderField.vue';
import { index as siteIndex, update } from '@/routes/content/site';
import {
    create as createValue,
    edit as editValue,
    reorder as reorderValues,
} from '@/routes/content/site-values';
import type { ValoresForm } from '@/types/site-modules';

const props = defineProps<{
    vl: ValoresForm;
}>();

const page = usePage();
const saved = ref((page.props.status as string | undefined) ?? '');
const openValor = ref(0);

const form = useForm({
    eyebrow: props.vl.eyebrow,
    title: props.vl.title,
});

const items = ref(props.vl.items.map((item) => ({ ...item })));

watch(
    () => [form.eyebrow, form.title],
    () => {
        if (saved.value && !form.processing) {
            saved.value = '';
        }
    },
);

watch(
    () => props.vl.items,
    (value) => {
        items.value = value.map((item) => ({ ...item }));
    },
    { deep: true },
);

function onSave(): void {
    form.put(update.url(props.vl.slug), {
        preserveScroll: true,
        onSuccess: () => {
            saved.value =
                (page.props.status as string | undefined) ||
                'Alterações salvas. A seção "Valores inegociáveis" foi atualizada no site.';
        },
    });
}

function moveItem(index: number, direction: -1 | 1): void {
    const next = index + direction;

    if (next < 0 || next >= items.value.length) {
        return;
    }

    const current = items.value[index];
    items.value[index] = items.value[next];
    items.value[next] = current;

    router.put(
        reorderValues.url(),
        { ids: items.value.map((item) => item.id) },
        { preserveScroll: true },
    );
}
</script>

<template>
    <Head title='Editar seção "Valores inegociáveis"' />

    <div class="mb-6">
        <Link
            :href="siteIndex()"
            class="inline-flex items-center rounded-full border border-[#16140F]/22 bg-transparent px-[22px] py-3 text-[13px] font-bold text-[#16140F] no-underline"
        >
            ← Voltar
        </Link>
    </div>

    <SiteSectionOrderField
        :slug="props.vl.slug"
        :sort-order="props.vl.sort_order"
        :modules-count="props.vl.modules_count"
    />

    <article class="mb-6 rounded-2xl border border-[#16140F]/10 bg-[#FBF8F2] p-7">
        <h2 class="m-0 font-[family-name:var(--font-asf-display)] text-xl font-semibold">
            Cabeçalho da seção
        </h2>
        <p class="mt-1.5 mb-6 text-sm text-[#6B6455]">
            Rótulo e título exibidos acima da lista de valores.
        </p>
        <div class="grid grid-cols-[repeat(auto-fit,minmax(240px,1fr))] gap-[18px]">
            <label class="flex flex-col gap-2">
                <span class="text-[11px] font-bold tracking-[0.12em] text-[#8B6B3D]">
                    RÓTULO (SOBRETÍTULO)
                </span>
                <input
                    v-model="form.eyebrow"
                    type="text"
                    class="rounded-[10px] border border-[#16140F]/18 bg-[#F5EFE3] px-4 py-[13px] text-sm text-[#16140F] outline-none focus:border-[#A9834C]"
                />
            </label>
            <label class="flex flex-col gap-2">
                <span class="text-[11px] font-bold tracking-[0.12em] text-[#8B6B3D]">TÍTULO</span>
                <input
                    v-model="form.title"
                    type="text"
                    class="rounded-[10px] border border-[#16140F]/18 bg-[#F5EFE3] px-4 py-[13px] font-[family-name:var(--font-asf-display)] text-[17px] text-[#16140F] outline-none focus:border-[#A9834C]"
                />
            </label>
        </div>
    </article>

    <article class="mb-6 rounded-2xl border border-[#16140F]/10 bg-[#FBF8F2] p-7">
        <div class="mb-[22px] flex flex-wrap items-center justify-between gap-3.5">
            <div>
                <h2 class="m-0 font-[family-name:var(--font-asf-display)] text-xl font-semibold">Valores</h2>
                <p class="m-0 text-[13px] text-[#6B6455]">
                    {{ items.length }} valores · a numeração é gerada automaticamente
                </p>
            </div>
            <Link
                :href="createValue()"
                class="asf-btn-dark inline-flex cursor-pointer items-center rounded-full bg-[#16140F] px-6 py-3 text-[13px] font-bold text-[#F5EFE3] no-underline"
            >
                + Adicionar valor
            </Link>
        </div>
        <div class="flex flex-col gap-4">
            <div
                v-for="(item, index) in items"
                :key="item.id"
                class="flex flex-wrap items-center gap-4 rounded-[14px] border border-[#16140F]/12 bg-[#F5EFE3] p-5"
            >
                <span class="font-[family-name:var(--font-asf-display)] text-[15px] font-semibold text-[#A9834C]">
                    {{ item.num }}
                </span>
                <div class="min-w-0 flex-1">
                    <p class="m-0 font-[family-name:var(--font-asf-display)] text-[17px] font-semibold">
                        {{ item.title }}
                    </p>
                    <p class="m-0 line-clamp-2 text-[13px] text-[#6B6455]">{{ item.text }}</p>
                </div>
                <span class="flex items-center gap-2">
                    <button
                        type="button"
                        title="Mover para cima"
                        class="flex size-8 cursor-pointer items-center justify-center rounded-lg border border-[#16140F]/18 bg-transparent text-[13px] text-[#16140F]"
                        @click="moveItem(index, -1)"
                    >
                        ↑
                    </button>
                    <button
                        type="button"
                        title="Mover para baixo"
                        class="flex size-8 cursor-pointer items-center justify-center rounded-lg border border-[#16140F]/18 bg-transparent text-[13px] text-[#16140F]"
                        @click="moveItem(index, 1)"
                    >
                        ↓
                    </button>
                    <Link
                        :href="editValue(item.id)"
                        class="asf-btn-dark inline-flex items-center rounded-full bg-[#16140F] px-5 py-2.5 text-xs font-bold text-[#F5EFE3] no-underline"
                    >
                        Editar
                    </Link>
                </span>
            </div>
        </div>
    </article>

    <aside class="mb-6 overflow-hidden rounded-2xl border border-[#16140F]/14 bg-[#FBF8F2]">
        <div class="flex items-center justify-between gap-3 border-b border-[#16140F]/10 bg-[#F5EFE3] px-6 py-4">
            <span class="text-[11px] font-bold tracking-[0.14em] text-[#8B6B3D]">PRÉVIA NO SITE</span>
            <span class="text-xs text-[#6B6455]">Clique nos itens para expandir</span>
        </div>
        <div class="px-8 py-11">
            <div class="mb-9 text-center">
                <p class="mb-3 text-[11px] font-bold tracking-[0.22em] text-[#8B6B3D]">{{ form.eyebrow }}</p>
                <h2 class="m-0 font-[family-name:var(--font-asf-display)] text-[30px] font-medium">
                    {{ form.title }}
                </h2>
            </div>
            <div class="mx-auto max-w-[680px]">
                <div
                    v-for="(item, index) in items"
                    :key="item.id"
                    class="border-b border-[#16140F]/14"
                >
                    <button
                        type="button"
                        class="flex w-full cursor-pointer items-center gap-5 border-0 bg-transparent py-5 text-left"
                        @click="openValor = openValor === index ? -1 : index"
                    >
                        <span class="font-[family-name:var(--font-asf-display)] text-[13px] text-[#A9834C]">
                            {{ item.num }}
                        </span>
                        <span class="flex-1 font-[family-name:var(--font-asf-display)] text-[19px] font-medium">
                            {{ item.title }}
                        </span>
                        <span class="w-[22px] text-center text-[19px] text-[#8B6B3D]">
                            {{ openValor === index ? '−' : '+' }}
                        </span>
                    </button>
                    <p v-if="openValor === index" class="mt-0 mb-[22px] pr-[42px] text-sm leading-[1.7] text-[#6B6455]">
                        {{ item.text }}
                    </p>
                </div>
            </div>
        </div>
    </aside>

    <div class="flex flex-wrap items-center gap-3.5">
        <button
            type="button"
            class="asf-btn-dark cursor-pointer rounded-full border-0 bg-[#16140F] px-7 py-3.5 text-sm font-bold text-[#F5EFE3] hover:bg-[#2A2620] disabled:opacity-60"
            :disabled="form.processing"
            @click="onSave"
        >
            {{ form.processing ? 'Salvando...' : 'Salvar alterações' }}
        </button>
        <Link
            :href="`/#${vl.anchor}`"
            target="_blank"
            rel="noopener"
            class="text-[13px] font-bold text-[#8B6B3D] no-underline"
        >
            Ver no site →
        </Link>
    </div>
    <p
        v-if="saved"
        class="mt-[18px] mb-0 rounded-[10px] border border-[#4A7C59]/32 bg-[#4A7C59]/12 px-4 py-[13px] text-sm text-[#3D6B4C]"
    >
        {{ saved }}
    </p>
</template>
