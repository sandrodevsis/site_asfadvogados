<script setup lang="ts">
import { Head, Link, router, useForm, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
import InputError from '@/components/InputError.vue';
import {
    destroy as destroyArticle,
    index as articlesIndex,
    store as storeArticle,
    update as updateArticle,
} from '@/routes/content/articles';

export type ArticleForm = {
    id: number;
    slug: string;
    tag: string;
    title: string;
    excerpt: string;
    body: string;
    sort_order: number;
    is_enabled: boolean;
    disabled_at: string | null;
    disabled_at_label: string | null;
    created_at: string | null;
    created_at_label: string | null;
    updated_at: string | null;
    updated_at_label: string | null;
    creator: { id: number; name: string } | null;
};

const props = defineProps<{
    article: ArticleForm | null;
    maxOrder: number;
}>();

const page = usePage();
const saved = computed(() => (page.props.status as string | undefined) ?? '');
const isCreate = computed(() => props.article === null);

const form = useForm({
    title: props.article?.title ?? '',
    slug: props.article?.slug ?? '',
    tag: props.article?.tag ?? '',
    excerpt: props.article?.excerpt ?? '',
    body: props.article?.body ?? '',
    sort_order: props.article?.sort_order ?? props.maxOrder,
    is_enabled: props.article?.is_enabled ?? true,
});

const fieldClass =
    'rounded-[10px] border border-[#16140F]/18 bg-[#F5EFE3] px-4 py-[13px] text-sm text-[#16140F] outline-none focus:border-[#A9834C]';
const labelClass = 'text-[11px] font-bold tracking-[0.12em] text-[#8B6B3D]';

function onSave(): void {
    if (isCreate.value) {
        form.post(storeArticle.url());

        return;
    }

    form.put(updateArticle.url(props.article!.id));
}

function onRemove(): void {
    if (!props.article) {
        return;
    }

    if (!window.confirm('Remover este artigo permanentemente?')) {
        return;
    }

    router.delete(destroyArticle.url(props.article.id));
}
</script>

<template>
    <Head :title="isCreate ? 'Novo artigo' : 'Editar artigo'" />

    <div class="mb-6">
        <Link
            :href="articlesIndex()"
            class="inline-flex items-center rounded-full border border-[#16140F]/22 bg-transparent px-[22px] py-3 text-[13px] font-bold text-[#16140F] no-underline"
        >
            ← Voltar para Artigos
        </Link>
    </div>

    <article class="rounded-2xl border border-[#16140F]/10 bg-[#FBF8F2] p-7">
        <form @submit.prevent="onSave">
            <div class="mb-6 border-b border-[#16140F]/10 pb-[18px]">
                <h2 class="m-0 font-[family-name:var(--font-asf-display)] text-xl font-semibold">
                    {{ isCreate ? 'Novo artigo' : article?.title }}
                </h2>
                <p class="mt-1.5 mb-0 text-sm text-[#6B6455]">
                    Conteúdo publicado na home e na página /artigos. Separe parágrafos com uma linha em branco.
                </p>
                <p v-if="saved" class="mt-2 mb-0 text-sm text-[#3D6B4C]">
                    {{ saved }}
                </p>
            </div>

            <label
                class="mb-6 flex cursor-pointer items-start gap-3 rounded-xl border border-[#16140F]/10 bg-[#F5EFE3] px-[18px] py-4"
            >
                <input
                    v-model="form.is_enabled"
                    type="checkbox"
                    class="mt-1 size-4 accent-[#A9834C]"
                />
                <span>
                    <span class="block text-xs font-bold tracking-[0.12em] text-[#8B6B3D]">
                        EXIBIR NO SITE
                    </span>
                    <span class="mt-1 block text-[13px] text-[#6B6455]">
                        Desmarque para desabilitar o artigo. A data de desabilitação é registrada automaticamente.
                    </span>
                    <span
                        v-if="article?.disabled_at_label"
                        class="mt-1 block text-[12px] text-[#6B6455]"
                    >
                        Desabilitado em {{ article.disabled_at_label }}
                    </span>
                </span>
            </label>
            <InputError class="mb-4" :message="form.errors.is_enabled" />

            <div
                v-if="article"
                class="mb-6 grid grid-cols-[repeat(auto-fit,minmax(180px,1fr))] gap-3 rounded-xl border border-[#16140F]/10 bg-[#F5EFE3]/60 px-[18px] py-4 text-[13px] text-[#6B6455]"
            >
                <div>
                    <span class="block text-[11px] font-bold tracking-[0.12em] text-[#8B6B3D]">
                        CRIADO POR
                    </span>
                    <span class="mt-1 block text-[#16140F]">
                        {{ article.creator?.name ?? '—' }}
                    </span>
                </div>
                <div>
                    <span class="block text-[11px] font-bold tracking-[0.12em] text-[#8B6B3D]">
                        CRIAÇÃO
                    </span>
                    <span class="mt-1 block text-[#16140F]">
                        {{ article.created_at_label ?? '—' }}
                    </span>
                </div>
                <div>
                    <span class="block text-[11px] font-bold tracking-[0.12em] text-[#8B6B3D]">
                        ÚLTIMA EDIÇÃO
                    </span>
                    <span class="mt-1 block text-[#16140F]">
                        {{ article.updated_at_label ?? '—' }}
                    </span>
                </div>
            </div>

            <div class="flex flex-col gap-4">
                <div class="grid grid-cols-[repeat(auto-fit,minmax(160px,1fr))] gap-4">
                    <label class="flex flex-col gap-2">
                        <span :class="labelClass">ORDEM</span>
                        <select
                            v-model.number="form.sort_order"
                            required
                            :class="[fieldClass, 'cursor-pointer font-[family-name:var(--font-asf-display)] font-semibold text-[#A9834C]']"
                        >
                            <option v-for="n in maxOrder" :key="n" :value="n">
                                {{ String(n).padStart(2, '0') }}
                            </option>
                        </select>
                        <InputError :message="form.errors.sort_order" />
                    </label>
                    <label class="flex flex-col gap-2">
                        <span :class="labelClass">TAG</span>
                        <input
                            v-model="form.tag"
                            type="text"
                            required
                            placeholder="Concursos"
                            :class="fieldClass"
                        />
                        <InputError :message="form.errors.tag" />
                    </label>
                    <label class="flex flex-col gap-2">
                        <span :class="labelClass">SLUG</span>
                        <input
                            v-model="form.slug"
                            type="text"
                            placeholder="gerado-do-titulo"
                            :class="fieldClass"
                        />
                        <span class="text-xs text-[#6B6455]">
                            Usado em /artigos#slug. Deixe em branco para gerar automaticamente.
                        </span>
                        <InputError :message="form.errors.slug" />
                    </label>
                </div>

                <label class="flex flex-col gap-2">
                    <span :class="labelClass">TÍTULO</span>
                    <input
                        v-model="form.title"
                        type="text"
                        required
                        class="rounded-[10px] border border-[#16140F]/18 bg-[#F5EFE3] px-3.5 py-3 font-[family-name:var(--font-asf-display)] text-[17px] font-semibold text-[#16140F] outline-none focus:border-[#A9834C]"
                    />
                    <InputError :message="form.errors.title" />
                </label>

                <label class="flex flex-col gap-2">
                    <span :class="labelClass">RESUMO</span>
                    <textarea
                        v-model="form.excerpt"
                        rows="3"
                        required
                        class="resize-y leading-[1.6]"
                        :class="fieldClass"
                    />
                    <span class="text-xs text-[#6B6455]">
                        {{ form.excerpt.length }}/500 · exibido nos cards da home
                    </span>
                    <InputError :message="form.errors.excerpt" />
                </label>

                <label class="flex flex-col gap-2">
                    <span :class="labelClass">CONTEÚDO</span>
                    <textarea
                        v-model="form.body"
                        rows="14"
                        required
                        class="resize-y leading-[1.7]"
                        :class="fieldClass"
                    />
                    <span class="text-xs text-[#6B6455]">
                        Parágrafos separados por linha em branco. Linhas que começam com ✓ viram destaque.
                    </span>
                    <InputError :message="form.errors.body" />
                </label>
            </div>

            <div class="mt-8 flex flex-wrap items-center gap-3.5">
                <button
                    type="submit"
                    class="asf-btn-dark cursor-pointer rounded-full border-0 bg-[#16140F] px-7 py-3.5 text-sm font-bold text-[#F5EFE3] disabled:opacity-60"
                    :disabled="form.processing"
                >
                    {{
                        form.processing
                            ? 'Salvando...'
                            : isCreate
                              ? 'Criar artigo'
                              : 'Salvar alterações'
                    }}
                </button>
                <Link
                    :href="articlesIndex()"
                    class="inline-flex items-center rounded-full border border-[#16140F]/22 bg-transparent px-7 py-3.5 text-sm font-bold text-[#16140F] no-underline"
                >
                    Voltar
                </Link>
                <a
                    v-if="article"
                    :href="`/artigos#${article.slug}`"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="inline-flex items-center rounded-full border border-[#16140F]/22 bg-transparent px-7 py-3.5 text-sm font-bold text-[#16140F] no-underline"
                >
                    Ver no site
                </a>
                <button
                    v-if="article"
                    type="button"
                    class="ml-auto cursor-pointer rounded-full border border-[#8B3D3D]/35 bg-transparent px-7 py-3.5 text-sm font-bold text-[#8B3D3D]"
                    @click="onRemove"
                >
                    Remover
                </button>
            </div>
        </form>
    </article>
</template>
