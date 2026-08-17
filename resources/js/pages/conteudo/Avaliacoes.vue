<script setup lang="ts">
import { Head, Link, router, useForm, usePage } from '@inertiajs/vue3';
import { computed, ref, watch } from 'vue';
import SiteSectionOrderField from '@/components/content/SiteSectionOrderField.vue';
import { index as siteIndex, update } from '@/routes/content/site';
import {
    create as createReview,
    edit as editReview,
    reorder as reorderReviews,
} from '@/routes/content/site-reviews';
import type { AvaliacoesForm } from '@/types/site-modules';

const props = defineProps<{
    av: AvaliacoesForm;
}>();

const page = usePage();
const saved = ref((page.props.status as string | undefined) ?? '');

const form = useForm({
    eyebrow: props.av.eyebrow,
    title: props.av.title,
    google_label: props.av.google_label,
    google_url: props.av.google_url,
});

const reviews = ref(props.av.reviews.map((item) => ({ ...item })));
const previewReviews = computed(() => reviews.value.filter((item) => item.is_enabled));

watch(
    () => [form.eyebrow, form.title, form.google_label, form.google_url],
    () => {
        if (saved.value && !form.processing) {
            saved.value = '';
        }
    },
);

watch(
    () => props.av.reviews,
    (value) => {
        reviews.value = value.map((item) => ({ ...item }));
    },
    { deep: true },
);

function starLabel(count = 5): string {
    return '★'.repeat(count) + '☆'.repeat(Math.max(0, 5 - count));
}

function onSave(): void {
    form.put(update.url(props.av.slug), {
        preserveScroll: true,
        onSuccess: () => {
            saved.value =
                (page.props.status as string | undefined) ||
                'Alterações salvas. A seção "Avaliações" foi atualizada no site.';
        },
    });
}

function moveItem(index: number, direction: -1 | 1): void {
    const next = index + direction;

    if (next < 0 || next >= reviews.value.length) {
        return;
    }

    const current = reviews.value[index];
    reviews.value[index] = reviews.value[next];
    reviews.value[next] = current;

    router.put(
        reorderReviews.url(),
        { ids: reviews.value.map((item) => item.id) },
        { preserveScroll: true },
    );
}
</script>

<template>
    <Head title='Editar seção "Avaliações"' />

    <div class="mb-6">
        <Link
            :href="siteIndex()"
            class="inline-flex items-center rounded-full border border-[#16140F]/22 bg-transparent px-[22px] py-3 text-[13px] font-bold text-[#16140F] no-underline"
        >
            ← Voltar
        </Link>
    </div>

    <SiteSectionOrderField
        :slug="props.av.slug"
        :sort-order="props.av.sort_order"
        :modules-count="props.av.modules_count"
    />

    <article class="mb-6 rounded-2xl border border-[#16140F]/10 bg-[#FBF8F2] p-7">
        <h2 class="m-0 font-[family-name:var(--font-asf-display)] text-xl font-semibold">
            Cabeçalho da seção
        </h2>
        <p class="mt-1.5 mb-6 text-sm text-[#6B6455]">
            Rótulo, título e o link para as avaliações no Google.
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
            <label class="flex flex-col gap-2">
                <span class="text-[11px] font-bold tracking-[0.12em] text-[#8B6B3D]">TEXTO DO LINK</span>
                <input
                    v-model="form.google_label"
                    type="text"
                    class="rounded-[10px] border border-[#16140F]/18 bg-[#F5EFE3] px-4 py-[13px] text-sm text-[#16140F] outline-none focus:border-[#A9834C]"
                />
            </label>
            <label class="flex flex-col gap-2">
                <span class="text-[11px] font-bold tracking-[0.12em] text-[#8B6B3D]">URL DO GOOGLE</span>
                <input
                    v-model="form.google_url"
                    type="text"
                    class="rounded-[10px] border border-[#16140F]/18 bg-[#F5EFE3] px-4 py-[13px] text-sm text-[#16140F] outline-none focus:border-[#A9834C]"
                />
            </label>
        </div>
    </article>

    <article class="mb-6 rounded-2xl border border-[#16140F]/10 bg-[#FBF8F2] p-7">
        <div class="mb-[22px] flex flex-wrap items-center justify-between gap-3.5">
            <div>
                <h2 class="m-0 font-[family-name:var(--font-asf-display)] text-xl font-semibold">
                    Avaliações
                </h2>
                <p class="m-0 text-[13px] text-[#6B6455]">
                    {{ reviews.length }} avaliações · a ordem aqui é a ordem no carrossel do site
                </p>
            </div>
            <Link
                :href="createReview()"
                class="asf-btn-dark inline-flex cursor-pointer items-center rounded-full bg-[#16140F] px-6 py-3 text-[13px] font-bold text-[#F5EFE3] no-underline"
            >
                + Adicionar avaliação
            </Link>
        </div>
        <div class="flex flex-col gap-4">
            <div
                v-for="(item, index) in reviews"
                :key="item.id"
                class="flex flex-wrap items-center gap-4 rounded-[14px] border border-[#16140F]/12 bg-[#F5EFE3] p-5"
                :class="{ 'opacity-55': !item.is_enabled }"
            >
                <span class="text-[15px] tracking-[2px] text-[#A9834C]">
                    {{ starLabel(item.stars) }}
                </span>
                <div class="min-w-0 flex-1">
                    <div class="flex flex-wrap items-center gap-2">
                        <p class="m-0 font-[family-name:var(--font-asf-display)] text-[17px] font-semibold">
                            {{ item.name }}
                        </p>
                        <span
                            v-if="!item.is_enabled"
                            class="rounded-full border border-[#16140F]/18 px-2.5 py-0.5 text-[10px] font-bold tracking-[0.08em] text-[#6B6455]"
                        >
                            DESABILITADO
                        </span>
                    </div>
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
                        :href="editReview(item.id)"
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
            <span class="text-xs text-[#6B6455]">Atualiza em tempo real</span>
        </div>
        <div class="px-8 py-11">
            <div class="mb-9 flex flex-wrap items-end justify-between gap-6">
                <div>
                    <p class="mb-3 text-[11px] font-bold tracking-[0.22em] text-[#8B6B3D]">{{ form.eyebrow }}</p>
                    <h2 class="m-0 max-w-[520px] font-[family-name:var(--font-asf-display)] text-[30px] font-medium">
                        {{ form.title }}
                    </h2>
                </div>
                <span class="text-sm font-bold text-[#16140F]">{{ form.google_label }}</span>
            </div>
            <div class="flex gap-5 overflow-x-auto pb-2">
                <div
                    v-for="review in previewReviews"
                    :key="review.id"
                    class="flex w-80 shrink-0 flex-col gap-3.5 rounded-2xl border border-[#16140F]/10 bg-[#FBF8F2] p-7"
                >
                    <span class="text-[15px] tracking-[2px] text-[#A9834C]">
                        {{ starLabel(review.stars) }}
                    </span>
                    <p class="m-0 flex-1 text-[15px] leading-[1.65] text-[#2A2620]">{{ review.text }}</p>
                    <p class="m-0 font-[family-name:var(--font-asf-display)] text-[15px] font-semibold">
                        {{ review.name }}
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
            :href="`/#${av.anchor}`"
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
