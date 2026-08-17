<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { computed, onMounted, onUnmounted, ref, watch } from 'vue';
import AsfSiteFooter from '@/components/asf/AsfSiteFooter.vue';
import AsfSiteHeader from '@/components/asf/AsfSiteHeader.vue';
import AsfWhatsappFab from '@/components/asf/AsfWhatsappFab.vue';
import {
    ASF,
    defaultWhatsappMessage,
    whatsappLink,
    type ArticleCard,
} from '@/data/asf';
import type { SiteModuleMap } from '@/types/site-modules';

const props = withDefaults(
    defineProps<{
        modules?: SiteModuleMap;
        moduleOrder?: string[];
        articles?: ArticleCard[];
    }>(),
    {
        modules: () => ({}),
        moduleOrder: () => [],
        articles: () => [],
    },
);

const sobre = computed(() => props.modules['quem-somos']);
const socios = computed(() => props.modules['socios']);
const areas = computed(() => props.modules['areas']);
const valoresMod = computed(() => props.modules['valores']);
const equipe = computed(() => props.modules['equipe']);
const avaliacoes = computed(() => props.modules['avaliacoes']);

const sectionOrder = computed(() => {
    const order =
        props.moduleOrder.length > 0
            ? [...props.moduleOrder]
            : Object.keys(props.modules);

    const sections: string[] = [];

    for (const slug of order) {
        sections.push(slug);

        if (slug === 'equipe') {
            sections.push('artigos');
        }
    }

    if (!sections.includes('artigos')) {
        const avaliacoesIndex = sections.indexOf('avaliacoes');

        if (avaliacoesIndex >= 0) {
            sections.splice(avaliacoesIndex, 0, 'artigos');
        } else {
            sections.push('artigos');
        }
    }

    return sections;
});

const sobreParagraphs = computed(() => {
    const content = sobre.value?.content;
    if (!content) {
        return [];
    }

    if (content.paragraphs?.length) {
        return content.paragraphs;
    }

    if (typeof content.body === 'string' && content.body.trim()) {
        return content.body
            .split(/\n\s*\n/)
            .map((paragraph) => paragraph.trim())
            .filter(Boolean);
    }

    return [];
});

const sobreStats = computed(() => {
    const content = sobre.value?.content;
    if (!content) {
        return [];
    }

    if (content.stats?.length) {
        return content.stats;
    }

    return [
        { value: content.stat1Value ?? '', label: content.stat1Label ?? '' },
        { value: content.stat2Value ?? '', label: content.stat2Label ?? '' },
        { value: content.stat3Value ?? '', label: content.stat3Label ?? '' },
    ].filter((stat) => stat.value || stat.label);
});

const areaTabs = computed(() => areas.value?.content.tabs ?? {});
const areaTabEntries = computed(() => Object.entries(areaTabs.value));
const activeTab = ref(Object.keys(areaTabs.value)[0] ?? 'concursos');
const currentArea = computed(() => areaTabs.value[activeTab.value]);
const partners = computed(() => socios.value?.content.partners ?? []);
const valores = computed(() => valoresMod.value?.content.items ?? []);
const team = computed(() => equipe.value?.content.members ?? []);
const reviews = computed(() =>
    (avaliacoes.value?.content.reviews ?? []).map((review) => ({
        ...review,
        stars: review.stars ?? 5,
    })),
);

watch(
    () => Object.keys(areaTabs.value),
    (keys) => {
        if (keys.length && !keys.includes(activeTab.value)) {
            activeTab.value = keys[0];
        }
    },
    { immediate: true },
);

const openValor = ref(0);
const reviewIndex = ref(0);
const teamIndex = ref(0);
const windowWidth = ref(1280);

function onResize() {
    windowWidth.value = window.innerWidth;
}

onMounted(() => {
    windowWidth.value = window.innerWidth;
    window.addEventListener('resize', onResize);
});

onUnmounted(() => {
    window.removeEventListener('resize', onResize);
});

function scrollToArea(tab: string) {
    activeTab.value = tab;
    const el = document.getElementById('areas');
    if (el) {
        const y = el.getBoundingClientRect().top + window.scrollY - 80;
        window.scrollTo({ top: y, behavior: 'smooth' });
    }
}

const reviewCardW = 320;
const reviewGap = 20;
const reviewVisible = computed(() => {
    const viewport = Math.max(280, Math.min(windowWidth.value, 1280) - 64);
    return Math.max(1, Math.floor((viewport + reviewGap) / (reviewCardW + reviewGap)));
});
const maxReviewIndex = computed(() =>
    Math.max(0, reviews.value.length - reviewVisible.value),
);
const clampedReviewIndex = computed(() =>
    Math.min(reviewIndex.value, maxReviewIndex.value),
);

const teamCardW = 240;
const teamGap = 24;
const teamVisible = computed(() => {
    const viewport = Math.max(240, Math.min(windowWidth.value, 1280) - 64);
    return Math.max(1, Math.floor((viewport + teamGap) / (teamCardW + teamGap)));
});
const maxTeamIndex = computed(() =>
    Math.max(0, team.value.length - teamVisible.value),
);
const clampedTeamIndex = computed(() =>
    Math.min(teamIndex.value, maxTeamIndex.value),
);

const tabClass = (tab: string) =>
    [
        'cursor-pointer rounded-full border px-[26px] py-[13px] font-[family-name:var(--font-asf-body)] text-[13px] font-bold tracking-[0.03em] transition-all',
        activeTab.value === tab
            ? 'asf-btn-dark border-[#16140F] bg-[#16140F] text-white'
            : 'border-[#16140F]/18 bg-transparent text-[#16140F]',
    ];
</script>

<template>
    <Head title="ASF Advogados Associados">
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

    <div class="asf-page min-h-dvh bg-[#F5EFE3] text-[#16140F] antialiased">
        <AsfSiteHeader />

        <!-- Hero -->
        <section
            id="hero"
            class="relative flex min-h-[88vh] items-end overflow-hidden bg-[#16140F]"
        >
            <img
                :src="ASF.images.hero"
                alt="Sócios ASF Advogados Associados"
                class="absolute inset-0 h-full w-full object-cover opacity-50"
            />
            <div
                class="absolute inset-0 bg-[linear-gradient(180deg,rgba(22,20,15,0.35)_0%,rgba(22,20,15,0.88)_68%,#16140F_100%)]"
            />
            <div
                class="relative z-[2] mx-auto w-full max-w-[1280px] px-8 pt-[180px] pb-[90px]"
            >
                <p
                    class="asf-fade mb-5 font-[family-name:var(--font-asf-body)] text-xs font-bold tracking-[0.24em] text-[#A9834C]"
                >
                    ASF ADVOGADOS ASSOCIADOS
                </p>
                <h1
                    class="asf-fade asf-fade-d1 mb-6 max-w-[760px] font-[family-name:var(--font-asf-display)] text-[clamp(38px,5.2vw,68px)] leading-[1.08] font-medium text-[#F5EFE3]"
                >
                    Da posse ao contrato:
                    <em class="text-[#A9834C] italic">defendemos</em>
                    cada conquista.
                </h1>
                <p
                    class="asf-fade asf-fade-d2 mb-10 max-w-[600px] text-lg leading-relaxed text-[#F5EFE3]/78"
                >
                    Especialistas em direito administrativo para concurseiros e
                    servidores públicos — e em proteção jurídica para
                    empresários que não podem parar de crescer.
                </p>
                <div class="asf-fade asf-fade-d3 flex flex-wrap gap-4">
                    <button
                        type="button"
                        class="cursor-pointer rounded-full border-0 bg-[#F5EFE3] px-[30px] py-4 font-[family-name:var(--font-asf-body)] text-sm font-bold text-[#16140F]"
                        @click="scrollToArea('concursos')"
                    >
                        Sou concurseiro
                    </button>
                    <button
                        type="button"
                        class="cursor-pointer rounded-full border border-[#F5EFE3]/40 bg-transparent px-[30px] py-4 font-[family-name:var(--font-asf-body)] text-sm font-bold text-[#F5EFE3]"
                        @click="scrollToArea('servidores')"
                    >
                        Sou servidor
                    </button>
                    <button
                        type="button"
                        class="cursor-pointer rounded-full border border-[#F5EFE3]/40 bg-transparent px-[30px] py-4 font-[family-name:var(--font-asf-body)] text-sm font-bold text-[#F5EFE3]"
                        @click="scrollToArea('empresarial')"
                    >
                        Sou empresário
                    </button>
                </div>
            </div>
        </section>

        <!-- Seções ordenáveis -->
        <template v-for="section in sectionOrder" :key="section">
        <!-- Sobre -->
        <section
            v-if="section === 'quem-somos' && sobre"
            :id="sobre.anchor"
            class="mx-auto flex max-w-[1280px] flex-wrap gap-16 px-8 py-[120px]"
        >
            <div class="min-w-[280px] flex-1">
                <p
                    class="mb-4 text-xs font-bold tracking-[0.22em] text-[#8B6B3D]"
                >
                    {{ sobre.eyebrow }}
                </p>
                <h2
                    class="m-0 whitespace-pre-line font-[family-name:var(--font-asf-display)] text-[clamp(30px,3.4vw,44px)] leading-[1.15] font-medium"
                >
                    {{ sobre.heading }}
                </h2>
            </div>
            <div class="flex min-w-[320px] flex-[2] flex-col gap-5">
                <p
                    v-for="paragraph in sobreParagraphs"
                    :key="paragraph"
                    class="m-0 text-[17px] leading-[1.75] text-[#2A2620]"
                >
                    {{ paragraph }}
                </p>
                <div
                    class="mt-4 flex flex-wrap gap-10 border-t border-[#16140F]/12 pt-8"
                >
                    <div
                        v-for="stat in sobreStats"
                        :key="stat.label"
                    >
                        <p
                            class="m-0 font-[family-name:var(--font-asf-display)] text-[38px] font-semibold text-[#16140F]"
                        >
                            {{ stat.value }}
                        </p>
                        <p class="mt-1.5 mb-0 text-[13px] text-[#6B6455]">
                            {{ stat.label }}
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Sócios -->
        <section
            v-else-if="section === 'socios' && socios"
            :id="socios.anchor"
            class="mx-auto max-w-[1280px] px-8 pb-[120px]"
        >
            <div class="mb-14 text-center">
                <p
                    class="mb-4 text-xs font-bold tracking-[0.22em] text-[#8B6B3D]"
                >
                    {{ socios.eyebrow }}
                </p>
                <h2
                    class="m-0 whitespace-pre-line font-[family-name:var(--font-asf-display)] text-[clamp(30px,3.4vw,44px)] font-medium"
                >
                    {{ socios.heading }}
                </h2>
            </div>
            <div class="flex flex-col gap-8">
                <div
                    v-for="partner in partners"
                    :key="partner.name"
                    class="flex flex-wrap overflow-hidden rounded-[20px] border border-[#16140F]/10 bg-[#F5EFE3]"
                    :class="partner.photo_position === 'right' ? 'flex-row-reverse' : ''"
                >
                    <img
                        v-if="partner.photo"
                        :src="partner.photo"
                        :alt="partner.name"
                        class="block h-[520px] min-w-0 flex-[1_1_340px] object-contain object-center"
                        :class="
                            partner.photo_position === 'right'
                                ? '[mask-image:radial-gradient(circle_at_bottom_right,transparent_0%,black_45%)]'
                                : '[mask-image:radial-gradient(circle_at_bottom_left,transparent_0%,black_45%)]'
                        "
                        loading="lazy"
                    />
                    <div
                        class="flex min-w-0 flex-[1_1_360px] flex-col justify-center p-10"
                    >
                        <h3
                            class="mb-1 font-[family-name:var(--font-asf-display)] text-[28px] font-semibold"
                        >
                            {{ partner.name }}
                        </h3>
                        <p
                            class="mb-5 text-[13px] font-bold tracking-[0.04em] text-[#8B6B3D]"
                        >
                            {{ partner.role }}
                        </p>
                        <p class="m-0 text-base leading-[1.75] text-[#6B6455]">
                            {{ partner.bio }}
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Áreas -->
        <section
            v-else-if="section === 'areas' && areas"
            :id="areas.anchor"
            class="border-y border-[#16140F]/10 bg-[#FBF8F2] px-8 py-[120px]"
        >
            <div class="mx-auto max-w-[1280px]">
                <div class="mb-12 text-center">
                    <p
                        class="mb-4 text-xs font-bold tracking-[0.22em] text-[#8B6B3D]"
                    >
                        {{ areas.eyebrow }}
                    </p>
                    <h2
                        class="mb-8 whitespace-pre-line font-[family-name:var(--font-asf-display)] text-[clamp(30px,3.4vw,44px)] font-medium"
                    >
                        {{ areas.heading }}
                    </h2>
                    <div
                        class="inline-flex flex-wrap justify-center gap-2.5 rounded-full border border-[#16140F]/10 bg-[#F5EFE3] p-1.5"
                    >
                        <button
                            v-for="[key, tab] in areaTabEntries"
                            :key="key"
                            type="button"
                            :class="tabClass(key)"
                            @click="activeTab = key"
                        >
                            {{ tab.label }}
                        </button>
                        <span
                            v-if="areas.content.coming_soon"
                            class="cursor-default rounded-full border border-dashed border-[#16140F]/25 bg-transparent px-[26px] py-[13px] text-[13px] font-bold text-[#6B6455]"
                        >
                            {{ areas.content.coming_soon }}
                        </span>
                    </div>
                </div>

                <template v-if="currentArea">
                    <p
                        class="mx-auto mb-11 max-w-[600px] text-center font-[family-name:var(--font-asf-display)] text-[19px] text-[#2A2620] italic"
                    >
                        {{ currentArea.tagline }}
                    </p>
                    <div
                        class="grid grid-cols-[repeat(auto-fit,minmax(270px,1fr))] gap-5"
                    >
                        <div
                            v-for="item in currentArea.items"
                            :key="item.num + item.title"
                            class="rounded-2xl border border-[#16140F]/10 bg-[#F5EFE3] p-7"
                        >
                            <p
                                class="mb-2.5 font-[family-name:var(--font-asf-display)] text-[13px] text-[#A9834C]"
                            >
                                {{ item.num }}
                            </p>
                            <h3
                                class="mb-2.5 font-[family-name:var(--font-asf-display)] text-[19px] font-semibold"
                            >
                                {{ item.title }}
                            </h3>
                            <p class="m-0 text-sm leading-relaxed text-[#6B6455]">
                                {{ item.desc }}
                            </p>
                        </div>
                    </div>
                    <div class="mt-9 text-center">
                        <a
                            :href="
                                whatsappLink(
                                    `Olá! Vim pelo site e gostaria de saber mais sobre a área de ${currentArea.area_label}.`,
                                )
                            "
                            target="_blank"
                            rel="noopener"
                            class="asf-btn-dark inline-block rounded-full bg-[#16140F] px-[30px] py-[15px] text-sm font-bold text-white no-underline"
                        >
                            {{ currentArea.cta }}
                        </a>
                    </div>
                </template>
            </div>
        </section>

        <!-- Valores -->
        <section
            v-else-if="section === 'valores' && valoresMod"
            :id="valoresMod.anchor"
            class="mx-auto max-w-[920px] px-8 py-[120px]"
        >
            <div class="mb-14 text-center">
                <p
                    class="mb-4 text-xs font-bold tracking-[0.22em] text-[#8B6B3D]"
                >
                    {{ valoresMod.eyebrow }}
                </p>
                <h2
                    class="m-0 whitespace-pre-line font-[family-name:var(--font-asf-display)] text-[clamp(30px,3.4vw,44px)] font-medium"
                >
                    {{ valoresMod.heading }}
                </h2>
            </div>
            <div
                v-for="(v, i) in valores"
                :key="v.num"
                class="border-b border-[#16140F]/14"
            >
                <button
                    type="button"
                    class="flex w-full cursor-pointer items-center gap-6 border-0 bg-transparent py-[26px] text-left"
                    @click="openValor = openValor === i ? -1 : i"
                >
                    <span
                        class="font-[family-name:var(--font-asf-display)] text-[15px] text-[#A9834C]"
                    >
                        {{ v.num }}
                    </span>
                    <span
                        class="flex-1 font-[family-name:var(--font-asf-display)] text-[22px] font-medium text-[#16140F]"
                    >
                        {{ v.title }}
                    </span>
                    <span class="w-6 text-center text-[22px] text-[#8B6B3D]">
                        {{ openValor === i ? '−' : '+' }}
                    </span>
                </button>
                <p
                    v-if="openValor === i"
                    class="mt-0 mb-7 pr-12 text-base leading-[1.7] text-[#6B6455]"
                >
                    {{ v.text }}
                </p>
            </div>
        </section>

        <!-- Equipe -->
        <section
            v-else-if="section === 'equipe' && equipe"
            :id="equipe.anchor"
            class="bg-[#16140F] px-8 py-[120px]"
        >
            <div class="mx-auto max-w-[1280px]">
                <div class="mb-14 text-center">
                    <p
                        class="mb-4 text-xs font-bold tracking-[0.22em] text-[#A9834C]"
                    >
                        {{ equipe.eyebrow }}
                    </p>
                    <h2
                        class="m-0 whitespace-pre-line font-[family-name:var(--font-asf-display)] text-[clamp(30px,3.4vw,44px)] font-medium text-[#F5EFE3]"
                    >
                        {{ equipe.heading }}
                    </h2>
                </div>
                <img
                    v-if="equipe.content.photo"
                    :src="equipe.content.photo"
                    alt="Equipe ASF Advogados Associados reunida"
                    class="mb-12 block max-h-[520px] w-full rounded-[20px] object-cover"
                />
                <div class="w-full overflow-hidden">
                    <div
                        class="flex gap-6 transition-transform duration-[450ms] ease-out"
                        :style="{
                            transform: `translateX(-${clampedTeamIndex * (teamCardW + teamGap)}px)`,
                        }"
                    >
                        <div
                            v-for="member in team"
                            :key="member.name"
                            class="w-60 shrink-0 overflow-hidden rounded-[20px] bg-[#2A2620]"
                        >
                            <img
                                v-if="member.photo"
                                :src="member.photo"
                                :alt="member.name"
                                class="block h-[300px] w-full object-cover object-top"
                                loading="lazy"
                            />
                            <div
                                v-else
                                class="flex h-[300px] w-full items-center justify-center bg-[linear-gradient(135deg,#3A342A,#22201A)]"
                            >
                                <span
                                    class="font-[family-name:var(--font-asf-display)] text-[56px] text-[#A9834C]"
                                >
                                    {{ member.initials }}
                                </span>
                            </div>
                            <div class="p-6">
                                <h3
                                    class="mb-1.5 font-[family-name:var(--font-asf-display)] text-[21px] font-semibold text-[#F5EFE3]"
                                >
                                    {{ member.name }}
                                </h3>
                                <p class="mb-1 text-sm text-[#A9834C]">
                                    {{ member.role }}
                                </p>
                                <p
                                    v-if="member.oab"
                                    class="m-0 text-xs text-[#F5EFE3]/50"
                                >
                                    {{ member.oab }}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="mt-8 flex justify-center gap-2.5">
                    <button
                        type="button"
                        aria-label="Anterior"
                        class="h-11 w-11 rounded-full border border-[#F5EFE3]/30 bg-transparent text-base"
                        :class="
                            clampedTeamIndex > 0
                                ? 'cursor-pointer text-[#F5EFE3]'
                                : 'cursor-default text-[#5A5648]'
                        "
                        @click="teamIndex = Math.max(0, teamIndex - 1)"
                    >
                        ←
                    </button>
                    <button
                        type="button"
                        aria-label="Próximo"
                        class="h-11 w-11 rounded-full border border-[#F5EFE3]/30 bg-transparent text-base"
                        :class="
                            clampedTeamIndex < maxTeamIndex
                                ? 'cursor-pointer text-[#F5EFE3]'
                                : 'cursor-default text-[#5A5648]'
                        "
                        @click="
                            teamIndex = Math.min(maxTeamIndex, teamIndex + 1)
                        "
                    >
                        →
                    </button>
                </div>
            </div>
        </section>

        <!-- Artigos -->
        <section
            v-else-if="section === 'artigos'"
            id="artigos"
            class="mx-auto max-w-[1280px] px-8 py-[120px]"
        >
            <div
                class="mb-12 flex flex-wrap items-end justify-between gap-6"
            >
                <div>
                    <p
                        class="mb-4 text-xs font-bold tracking-[0.22em] text-[#8B6B3D]"
                    >
                        ARTIGOS
                    </p>
                    <h2
                        class="m-0 font-[family-name:var(--font-asf-display)] text-[clamp(30px,3.4vw,44px)] font-medium"
                    >
                        Conteúdo jurídico direto ao ponto.
                    </h2>
                </div>
                <Link
                    href="/artigos"
                    class="border-b border-[#16140F] pb-0.5 text-sm font-bold text-[#16140F] no-underline"
                >
                    Ver todos os artigos →
                </Link>
            </div>
            <div
                class="grid grid-cols-[repeat(auto-fit,minmax(280px,1fr))] gap-6"
            >
                <Link
                    v-for="a in props.articles"
                    :key="a.slug"
                    :href="`/artigos#${a.slug}`"
                    class="block rounded-2xl border border-[#16140F]/10 bg-[#FBF8F2] p-7 text-[#16140F] no-underline"
                >
                    <span
                        class="mb-4 inline-block rounded-full bg-[#A9834C]/12 px-3 py-1.5 text-[11px] font-bold tracking-[0.1em] text-[#8B6B3D]"
                    >
                        {{ a.tag }}
                    </span>
                    <h3
                        class="mb-3 font-[family-name:var(--font-asf-display)] text-[21px] leading-snug font-semibold"
                    >
                        {{ a.title }}
                    </h3>
                    <p class="m-0 text-sm leading-relaxed text-[#6B6455]">
                        {{ a.excerpt }}
                    </p>
                </Link>
            </div>
        </section>

        <!-- Avaliações -->
        <section
            v-else-if="section === 'avaliacoes' && avaliacoes"
            :id="avaliacoes.anchor"
            class="mx-auto max-w-[1280px] px-8 pb-[120px]"
        >
            <div
                class="mb-9 flex flex-wrap items-end justify-between gap-6"
            >
                <div>
                    <p
                        class="mb-4 text-xs font-bold tracking-[0.22em] text-[#8B6B3D]"
                    >
                        {{ avaliacoes.eyebrow }}
                    </p>
                    <h2
                        class="m-0 whitespace-pre-line font-[family-name:var(--font-asf-display)] text-[clamp(30px,3.4vw,44px)] font-medium"
                    >
                        {{ avaliacoes.heading }}
                    </h2>
                </div>
                <a
                    v-if="avaliacoes.content.google_url"
                    :href="avaliacoes.content.google_url"
                    target="_blank"
                    rel="noopener"
                    class="whitespace-nowrap border-b border-[#16140F] pb-0.5 text-sm font-bold text-[#16140F] no-underline"
                >
                    {{ avaliacoes.content.google_label || 'Ver todas no Google →' }}
                </a>
            </div>
            <div class="w-full overflow-hidden">
                <div
                    class="flex gap-5 transition-transform duration-[450ms] ease-out"
                    :style="{
                        transform: `translateX(-${clampedReviewIndex * (reviewCardW + reviewGap)}px)`,
                    }"
                >
                    <div
                        v-for="r in reviews"
                        :key="r.name"
                        class="flex w-80 shrink-0 flex-col gap-3.5 rounded-2xl border border-[#16140F]/10 bg-[#FBF8F2] p-7"
                    >
                        <span
                            class="text-[15px] tracking-[2px] text-[#A9834C]"
                        >
                            {{ '★'.repeat(r.stars) }}{{ '☆'.repeat(5 - r.stars) }}
                        </span>
                        <p
                            class="m-0 flex-1 text-[15px] leading-[1.65] text-[#2A2620]"
                        >
                            {{ r.text }}
                        </p>
                        <p
                            class="m-0 font-[family-name:var(--font-asf-display)] text-[15px] font-semibold text-[#16140F]"
                        >
                            {{ r.name }}
                        </p>
                    </div>
                </div>
            </div>
            <div class="mt-6 flex justify-center gap-2.5">
                <button
                    type="button"
                    aria-label="Anterior"
                    class="h-11 w-11 rounded-full border border-[#16140F]/18 bg-[#F5EFE3] text-base"
                    :class="
                        clampedReviewIndex > 0
                            ? 'cursor-pointer text-[#16140F]'
                            : 'cursor-default text-[#C9C2B3]'
                    "
                    @click="reviewIndex = Math.max(0, reviewIndex - 1)"
                >
                    ←
                </button>
                <button
                    type="button"
                    aria-label="Próximo"
                    class="h-11 w-11 rounded-full border border-[#16140F]/18 bg-[#F5EFE3] text-base"
                    :class="
                        clampedReviewIndex < maxReviewIndex
                            ? 'cursor-pointer text-[#16140F]'
                            : 'cursor-default text-[#C9C2B3]'
                    "
                    @click="
                        reviewIndex = Math.min(maxReviewIndex, reviewIndex + 1)
                    "
                >
                    →
                </button>
            </div>
        </section>
        </template>

        <!-- Contato -->
        <section
            id="contato"
            class="bg-[#16140F] px-8 py-[120px]"
        >
            <div class="mx-auto max-w-[900px] text-center">
                <p
                    class="mb-4 text-xs font-bold tracking-[0.22em] text-[#A9834C]"
                >
                    FALE CONOSCO
                </p>
                <h2
                    class="mb-6 font-[family-name:var(--font-asf-display)] text-[clamp(30px,3.6vw,48px)] font-medium text-[#F5EFE3]"
                >
                    Vamos conversar sobre o seu caso.
                </h2>
                <p
                    class="mx-auto mb-10 max-w-[560px] text-[17px] leading-[1.7] text-[#F5EFE3]/70"
                >
                    Atendimento humanizado, do primeiro contato à última
                    instância. Fale com a gente pelo canal que preferir.
                </p>
                <div
                    class="mb-14 flex flex-wrap justify-center gap-4"
                >
                    <a
                        :href="whatsappLink(defaultWhatsappMessage)"
                        target="_blank"
                        rel="noopener"
                        class="rounded-full bg-[#A9834C] px-8 py-4 text-sm font-bold text-[#16140F] no-underline"
                    >
                        Chamar no WhatsApp
                    </a>
                    <span
                        title="Em breve"
                        class="cursor-default rounded-full border border-dashed border-[#F5EFE3]/30 bg-transparent px-8 py-4 text-sm font-bold text-[#F5EFE3]/40"
                    >
                        Agendar uma consulta — em breve
                    </span>
                </div>
                <div
                    class="flex flex-wrap justify-center gap-12 border-t border-[#F5EFE3]/15 pt-10 text-left"
                >
                    <div>
                        <p
                            class="mb-2 text-[11px] tracking-[0.15em] text-[#6B6455]"
                        >
                            ENDEREÇO
                        </p>
                        <p
                            class="m-0 max-w-[260px] text-[15px] leading-relaxed text-[#F5EFE3]"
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
        </section>

        <AsfSiteFooter />
        <AsfWhatsappFab />
    </div>
</template>

<style>
.asf-page {
    --font-asf-body: 'Manrope', system-ui, sans-serif;
    --font-asf-display: 'Newsreader', Georgia, serif;
    font-family: var(--font-asf-body);
    scroll-behavior: smooth;
}

.asf-page a:not([class*='asf-btn']):not([class*='whatsapp']):not([class*='login']) {
    color: inherit;
}

.asf-page :is(a, button).bg-\[\#16140F\],
.asf-page :is(a, button).bg-\[\#16140F\]:link,
.asf-page :is(a, button).bg-\[\#16140F\]:visited,
.asf-page :is(a, button).bg-\[\#16140F\]:hover,
.asf-page :is(a, button).bg-\[\#16140F\]:active {
    color: #ffffff !important;
}

@keyframes asfFadeUp {
    from {
        opacity: 0;
        transform: translateY(28px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.asf-fade {
    animation: asfFadeUp 0.8s ease both;
}

.asf-fade-d1 {
    animation-delay: 0.1s;
}

.asf-fade-d2 {
    animation-delay: 0.2s;
}

.asf-fade-d3 {
    animation-delay: 0.3s;
}
</style>
