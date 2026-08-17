<script setup lang="ts">
import { Head, Link, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
import {
    create as createArticle,
    edit as editArticle,
} from '@/routes/content/articles';

export type ArticleListItem = {
    id: number;
    slug: string;
    tag: string;
    title: string;
    excerpt: string;
    is_enabled: boolean;
    disabled_at_label: string | null;
    created_at_label: string | null;
    updated_at_label: string | null;
    creator_name: string | null;
};

defineProps<{
    articles: ArticleListItem[];
}>();

const page = usePage();
const saved = computed(() => (page.props.status as string | undefined) ?? '');
</script>

<template>
    <Head title="Artigos" />

    <article class="overflow-hidden rounded-2xl border border-[#16140F]/10 bg-[#FBF8F2]">
        <div
            class="flex flex-wrap items-center justify-between gap-3.5 border-b border-[#16140F]/10 px-7 py-6"
        >
            <div>
                <h2 class="m-0 font-[family-name:var(--font-asf-display)] text-xl font-semibold">
                    Artigos
                </h2>
                <p v-if="saved" class="mt-1.5 mb-0 text-sm text-[#3D6B4C]">
                    {{ saved }}
                </p>
            </div>
            <div class="flex flex-wrap items-center gap-2.5">
                <a
                    href="/artigos"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="inline-flex items-center rounded-full border border-[#16140F]/22 bg-transparent px-[22px] py-3 text-[13px] font-bold text-[#16140F] no-underline"
                >
                    Ver no site
                </a>
                <Link
                    :href="createArticle()"
                    class="asf-btn-dark rounded-full bg-[#16140F] px-[22px] py-3 text-[13px] font-bold text-[#F5EFE3] no-underline"
                >
                    + Adicionar
                </Link>
            </div>
        </div>

        <div
            v-if="articles.length === 0"
            class="px-7 py-10 text-sm text-[#6B6455]"
        >
            Nenhum artigo cadastrado.
            <Link :href="createArticle()" class="ml-1 font-bold text-[#8B6B3D] no-underline">
                Criar o primeiro
            </Link>
        </div>

        <div
            v-for="item in articles"
            :key="item.id"
            class="flex flex-wrap items-center gap-4 border-b border-[#16140F]/7 px-7 py-[18px] last:border-0"
        >
            <span class="flex min-w-[220px] flex-1 flex-col leading-snug">
                <span class="text-[15px] font-bold">{{ item.title }}</span>
                <span class="text-xs text-[#6B6455]">
                    /artigos#{{ item.slug }} · {{ item.tag }}
                    <template v-if="item.creator_name">
                        · por {{ item.creator_name }}
                    </template>
                </span>
                <span class="mt-1 text-[11px] text-[#6B6455]/80">
                    Criado {{ item.created_at_label }} · Editado {{ item.updated_at_label }}
                </span>
            </span>
            <span
                class="rounded-full px-3.5 py-1.5 text-xs font-bold"
                :class="
                    item.is_enabled
                        ? 'border border-[#4A7C59]/30 bg-[#4A7C59]/14 text-[#3D6B4C]'
                        : 'border border-[#16140F]/15 bg-[#16140F]/6 text-[#6B6455]'
                "
            >
                {{ item.is_enabled ? 'Publicado' : 'Desabilitado' }}
            </span>
            <Link
                :href="editArticle(item.id)"
                class="text-[13px] font-bold text-[#8B6B3D] no-underline"
            >
                Editar
            </Link>
        </div>
    </article>
</template>
