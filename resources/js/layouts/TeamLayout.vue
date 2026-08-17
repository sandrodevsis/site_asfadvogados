<script setup lang="ts">
import { Head, Link, usePage } from '@inertiajs/vue3';
import { computed, onMounted, onUnmounted, ref } from 'vue';
import PanelNavIcon from '@/components/panel/PanelNavIcon.vue';
import PanelSidebar from '@/components/panel/PanelSidebar.vue';
import ThemeToggle from '@/components/ThemeToggle.vue';
import { usePanelSidebar } from '@/composables/usePanelSidebar';
import { ASF } from '@/data/asf';
import { teamNavGroups, teamNavItems, teamPageTitle, teamSectionFromUrl } from '@/data/teamNav';
import { home } from '@/routes';

const page = usePage();
const user = computed(() => page.props.auth.user);
const isNarrow = ref(false);
const section = computed(() => teamSectionFromUrl(page.url));
const { collapsed, toggleCollapsed } = usePanelSidebar();
const counts = computed(
    () => (page.props.navCounts as Record<string, number> | undefined) ?? {},
);

const todayLabel = new Date().toLocaleDateString('pt-BR', {
    day: '2-digit',
    month: 'long',
    year: 'numeric',
});

function onResize() {
    isNarrow.value = window.innerWidth < 1000;
}

onMounted(() => {
    onResize();
    window.addEventListener('resize', onResize);
});

onUnmounted(() => {
    window.removeEventListener('resize', onResize);
});

function tabClass(key: string) {
    return section.value === key
        ? 'border-[#16140F] bg-[#16140F] text-[#F5EFE3]'
        : 'border-[#16140F]/18 bg-transparent text-[#16140F]';
}
</script>

<template>
    <Head>
        <link rel="preconnect" href="https://fonts.googleapis.com" />
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin="" />
        <link
            href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&family=Newsreader:ital,wght@0,400;0,500;0,600;1,400;1,500&display=swap"
            rel="stylesheet"
        />
    </Head>

    <div class="asf-admin flex min-h-dvh bg-[#F5EFE3] text-[#16140F]">
        <PanelSidebar
            v-show="!isNarrow"
            brand-label="PAINEL DA EQUIPE"
            :groups="teamNavGroups"
            :active-key="section"
            :collapsed="collapsed"
            :counts="counts"
            :user-subtitle="`Equipe · ${user?.role_label ?? ''}`"
            @toggle="toggleCollapsed"
        />

        <main class="flex min-w-0 flex-1 flex-col">
            <header
                class="flex flex-wrap items-center justify-between gap-4 border-b border-[#16140F]/10 bg-[#FBF8F2] px-6 py-[22px] md:px-10"
            >
                <div class="flex items-center gap-3.5">
                    <Link v-if="isNarrow" :href="home()" class="shrink-0">
                        <img
                            :src="ASF.images.logo"
                            :alt="ASF.name"
                            class="size-[38px] rounded-[9px] object-cover"
                        />
                    </Link>
                    <span class="flex flex-col">
                        <span class="mb-1.5 text-[11px] font-bold tracking-[0.2em] text-[#8B6B3D]">
                            PAINEL DA EQUIPE
                        </span>
                        <h1 class="m-0 font-[family-name:var(--font-asf-display)] text-[26px] font-medium">
                            {{ teamPageTitle(page.url) }}
                        </h1>
                    </span>
                </div>
                <div class="flex items-center gap-3">
                    <span v-if="!isNarrow" class="text-xs text-[#6B6455]">{{ todayLabel }}</span>
                    <ThemeToggle />
                </div>
            </header>

            <nav
                v-if="isNarrow"
                class="flex gap-2.5 overflow-x-auto border-b border-[#16140F]/10 bg-[#FBF8F2] px-6 py-4"
            >
                <Link
                    v-for="item in teamNavItems"
                    :key="item.key"
                    :href="item.href"
                    class="inline-flex shrink-0 items-center gap-2 rounded-full border px-[18px] py-2.5 text-[13px] font-bold whitespace-nowrap no-underline"
                    :class="tabClass(item.key)"
                >
                    <PanelNavIcon :name="item.icon" />
                    <span>{{ item.label }}</span>
                </Link>
            </nav>

            <div class="flex-1 px-6 py-9 md:px-10 md:pb-14">
                <slot />
            </div>
        </main>
    </div>
</template>

<style>
.asf-admin {
    font-family: 'Manrope', system-ui, sans-serif;
    --font-asf-display: 'Newsreader', Georgia, serif;
}

.asf-admin .asf-btn-dark,
.asf-admin .asf-btn-dark:visited,
.asf-admin .asf-btn-dark:hover,
.asf-admin .asf-btn-dark:active {
    color: #f5efe3 !important;
}
</style>
