<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import { onMounted } from 'vue';
import AsfSiteFooter from '@/components/asf/AsfSiteFooter.vue';
import AsfSiteHeader from '@/components/asf/AsfSiteHeader.vue';

export type PublicArticle = {
    slug: string;
    tag: string;
    title: string;
    excerpt: string;
    paragraphs: string[];
};

withDefaults(
    defineProps<{
        articles?: PublicArticle[];
    }>(),
    {
        articles: () => [],
    },
);

function isCallout(paragraph: string): boolean {
    return paragraph.trimStart().startsWith('✓');
}

onMounted(() => {
    if (window.location.hash) {
        const el = document.querySelector(window.location.hash);
        el?.scrollIntoView({ behavior: 'smooth', block: 'start' });
    }
});
</script>

<template>
    <Head title="Artigos">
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
        id="topo"
        class="asf-page min-h-dvh bg-[#F5EFE3] text-[#16140F] antialiased"
    >
        <AsfSiteHeader variant="inner" />

        <section class="mx-auto max-w-[960px] px-8 pt-[90px] pb-[60px]">
            <p class="mb-4 text-xs font-bold tracking-[0.22em] text-[#8B6B3D]">
                ARTIGOS
            </p>
            <h1
                class="mb-5 font-[family-name:var(--font-asf-display)] text-[clamp(32px,4.5vw,52px)] leading-[1.1] font-medium"
            >
                Conteúdo jurídico para concurseiros, servidores e empresários.
            </h1>
            <p class="m-0 max-w-[640px] text-[17px] leading-[1.7] text-[#6B6455]">
                Análises técnicas e diretas sobre os temas que mais afetam quem
                enfrenta um concurso público ou administra um negócio.
            </p>
        </section>

        <section
            v-if="articles.length"
            class="mx-auto mb-10 grid max-w-[960px] grid-cols-[repeat(auto-fit,minmax(260px,1fr))] gap-5 px-8"
        >
            <a
                v-for="a in articles"
                :key="a.slug"
                :href="`#${a.slug}`"
                class="block rounded-2xl border border-[#16140F]/10 bg-[#FBF8F2] p-[26px] text-[#16140F] no-underline"
            >
                <span
                    class="mb-3.5 inline-block rounded-full bg-[#A9834C]/12 px-3 py-1.5 text-[11px] font-bold tracking-[0.1em] text-[#8B6B3D]"
                >
                    {{ a.tag }}
                </span>
                <h3
                    class="m-0 font-[family-name:var(--font-asf-display)] text-[19px] leading-snug font-semibold"
                >
                    {{ a.title }}
                </h3>
            </a>
        </section>

        <p
            v-else
            class="mx-auto mb-16 max-w-[960px] px-8 text-[17px] text-[#6B6455]"
        >
            Nenhum artigo publicado no momento.
        </p>

        <article
            v-for="(a, index) in articles"
            :id="a.slug"
            :key="a.slug"
            class="mx-auto max-w-[760px] border-t border-[#16140F]/12 px-8 py-[60px]"
            :class="index === articles.length - 1 ? 'pb-[100px]' : ''"
        >
            <span
                class="mb-5 inline-block rounded-full bg-[#A9834C]/12 px-3 py-1.5 text-[11px] font-bold tracking-[0.1em] text-[#8B6B3D]"
            >
                {{ a.tag }}
            </span>
            <h2
                class="mb-7 font-[family-name:var(--font-asf-display)] text-[clamp(28px,3.6vw,40px)] leading-snug font-medium"
            >
                {{ a.title }}
            </h2>
            <div
                class="flex flex-col gap-5 text-[17px] leading-[1.8] text-[#2A2620]"
            >
                <p
                    v-for="(paragraph, pIndex) in a.paragraphs"
                    :key="`${a.slug}-${pIndex}`"
                    class="m-0"
                    :class="
                        isCallout(paragraph)
                            ? 'rounded-xl border border-[#16140F]/10 bg-[#FBF8F2] px-6 py-5'
                            : ''
                    "
                >
                    {{ paragraph }}
                </p>
            </div>
            <a
                href="#topo"
                class="mt-8 inline-block border-b border-[#16140F] text-sm font-bold text-[#16140F] no-underline"
            >
                ↑ Voltar ao topo
            </a>
        </article>

        <AsfSiteFooter show-whatsapp compact />
    </div>
</template>

<style>
.asf-page {
    --font-asf-body: 'Manrope', system-ui, sans-serif;
    --font-asf-display: 'Newsreader', Georgia, serif;
    font-family: var(--font-asf-body);
    scroll-behavior: smooth;
}
</style>
