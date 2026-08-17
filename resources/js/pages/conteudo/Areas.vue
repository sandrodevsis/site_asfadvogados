<script setup lang="ts">
import { Head, Link, router, useForm, usePage } from '@inertiajs/vue3';
import { computed, ref, watch } from 'vue';
import SiteSectionOrderField from '@/components/content/SiteSectionOrderField.vue';
import { index as siteIndex, update } from '@/routes/content/site';
import {
    create as createItem,
    edit as editItem,
    reorder as reorderItems,
} from '@/routes/content/site-area-items';
import type { AreasForm, AreasItemForm, AreasTabForm } from '@/types/site-modules';

const props = defineProps<{
    ar: AreasForm;
    tab: string;
}>();

const page = usePage();
const saved = ref((page.props.status as string | undefined) ?? '');
const activeTab = ref(props.tab);

const form = useForm({
    eyebrow: props.ar.eyebrow,
    title: props.ar.title,
    coming_soon: props.ar.coming_soon,
    tabs: tabMetaFrom(props.ar.tabs),
});

const itemsByTab = ref(itemsFrom(props.ar.tabs));
const tabKeys = computed(() => Object.keys(form.tabs));
const currentTab = computed(() => form.tabs[activeTab.value]);
const currentItems = computed(() => itemsByTab.value[activeTab.value] ?? []);
const previewItems = computed(() => currentItems.value.filter((item) => item.is_enabled));

watch(
    () => props.tab,
    (value) => {
        activeTab.value = value;
    },
);

watch(
    () => [form.eyebrow, form.title, form.coming_soon, form.tabs],
    () => {
        if (saved.value && !form.processing) {
            saved.value = '';
        }
    },
    { deep: true },
);

watch(
    () => props.ar.tabs,
    (tabs) => {
        form.tabs = tabMetaFrom(tabs);
        itemsByTab.value = itemsFrom(tabs);
    },
    { deep: true },
);

function tabMetaFrom(tabs: AreasForm['tabs']): Record<string, Omit<AreasTabForm, 'key' | 'items'>> {
    return Object.fromEntries(
        Object.entries(tabs).map(([key, tab]) => [
            key,
            {
                label: tab.label,
                tagline: tab.tagline,
                cta: tab.cta,
                area_label: tab.area_label,
            },
        ]),
    );
}

function itemsFrom(tabs: AreasForm['tabs']): Record<string, AreasItemForm[]> {
    return Object.fromEntries(
        Object.entries(tabs).map(([key, tab]) => [key, tab.items.map((item) => ({ ...item }))]),
    );
}

function onSave(): void {
    form.put(update.url(props.ar.slug, { query: { tab: activeTab.value } }), {
        preserveScroll: true,
        onSuccess: () => {
            saved.value =
                (page.props.status as string | undefined) ||
                'Alterações salvas. A seção "Áreas de atuação" foi atualizada no site.';
        },
    });
}

function moveItem(index: number, direction: -1 | 1): void {
    const items = itemsByTab.value[activeTab.value];

    if (!items) {
        return;
    }

    const next = index + direction;

    if (next < 0 || next >= items.length) {
        return;
    }

    const current = items[index];
    items[index] = items[next];
    items[next] = current;

    router.put(
        reorderItems.url(activeTab.value),
        { ids: items.map((item) => item.id) },
        { preserveScroll: true },
    );
}
</script>

<template>
    <Head title='Editar seção "Áreas de atuação"' />

    <div class="mb-6">
        <Link
            :href="siteIndex()"
            class="inline-flex items-center rounded-full border border-[#16140F]/22 bg-transparent px-[22px] py-3 text-[13px] font-bold text-[#16140F] no-underline"
        >
            ← Voltar
        </Link>
    </div>

    <SiteSectionOrderField
        :slug="props.ar.slug"
        :sort-order="props.ar.sort_order"
        :modules-count="props.ar.modules_count"
    />

    <article class="mb-6 rounded-2xl border border-[#16140F]/10 bg-[#FBF8F2] p-7">
        <h2 class="m-0 font-[family-name:var(--font-asf-display)] text-xl font-semibold">
            Cabeçalho da seção
        </h2>
        <p class="mt-1.5 mb-6 text-sm text-[#6B6455]">
            Rótulo e título exibidos acima das abas de áreas.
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
                <span class="text-[11px] font-bold tracking-[0.12em] text-[#8B6B3D]">ABA EM BREVE</span>
                <input
                    v-model="form.coming_soon"
                    type="text"
                    class="rounded-[10px] border border-[#16140F]/18 bg-[#F5EFE3] px-4 py-[13px] text-sm text-[#16140F] outline-none focus:border-[#A9834C]"
                />
                <span class="text-xs text-[#6B6455]">Texto da aba desabilitada, ao lado das áreas ativas.</span>
            </label>
        </div>
    </article>

    <article class="mb-6 rounded-2xl border border-[#16140F]/10 bg-[#FBF8F2] p-7">
        <h2 class="m-0 font-[family-name:var(--font-asf-display)] text-xl font-semibold">
            Área de atuação
        </h2>
        <p class="mt-1.5 mb-5 text-sm text-[#6B6455]">
            Escolha qual área você quer editar. Cada uma tem sua frase e seus cards.
        </p>
        <div class="mb-[26px] flex flex-wrap gap-2.5">
            <button
                v-for="key in tabKeys"
                :key="key"
                type="button"
                class="cursor-pointer rounded-full border px-[22px] py-[11px] text-[13px] font-bold whitespace-nowrap"
                :class="
                    activeTab === key
                        ? 'border-[#16140F] bg-[#16140F] text-[#F5EFE3]'
                        : 'border-[#16140F]/18 bg-transparent text-[#16140F]'
                "
                @click="activeTab = key"
            >
                {{ form.tabs[key]?.label ?? key }}
            </button>
        </div>
        <div v-if="currentTab" class="grid grid-cols-[repeat(auto-fit,minmax(240px,1fr))] gap-[18px]">
            <label class="flex flex-col gap-2">
                <span class="text-[11px] font-bold tracking-[0.12em] text-[#8B6B3D]">NOME DA ABA</span>
                <input
                    v-model="currentTab.label"
                    type="text"
                    class="rounded-[10px] border border-[#16140F]/18 bg-[#F5EFE3] px-4 py-[13px] text-sm text-[#16140F] outline-none focus:border-[#A9834C]"
                />
            </label>
            <label class="flex flex-col gap-2">
                <span class="text-[11px] font-bold tracking-[0.12em] text-[#8B6B3D]">RÓTULO NO WHATSAPP</span>
                <input
                    v-model="currentTab.area_label"
                    type="text"
                    class="rounded-[10px] border border-[#16140F]/18 bg-[#F5EFE3] px-4 py-[13px] text-sm text-[#16140F] outline-none focus:border-[#A9834C]"
                />
            </label>
            <label class="flex flex-col gap-2 sm:col-span-2">
                <span class="text-[11px] font-bold tracking-[0.12em] text-[#8B6B3D]">
                    FRASE DE DESTAQUE — {{ currentTab.label }}
                </span>
                <textarea
                    v-model="currentTab.tagline"
                    rows="2"
                    class="resize-y rounded-[10px] border border-[#16140F]/18 bg-[#F5EFE3] px-4 py-[13px] font-[family-name:var(--font-asf-display)] text-base leading-normal italic text-[#16140F] outline-none focus:border-[#A9834C]"
                />
                <span class="text-xs text-[#6B6455]">Aparece em itálico entre as abas e os cards.</span>
            </label>
            <label class="flex flex-col gap-2 sm:col-span-2">
                <span class="text-[11px] font-bold tracking-[0.12em] text-[#8B6B3D]">TEXTO DO BOTÃO</span>
                <input
                    v-model="currentTab.cta"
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
                    Cards de {{ currentTab?.label ?? 'área' }}
                </h2>
                <p class="m-0 text-[13px] text-[#6B6455]">
                    {{ currentItems.length }} cards · a numeração é gerada automaticamente
                </p>
            </div>
            <Link
                :href="createItem(activeTab)"
                class="asf-btn-dark inline-flex cursor-pointer items-center rounded-full bg-[#16140F] px-6 py-3 text-[13px] font-bold text-[#F5EFE3] no-underline"
            >
                + Adicionar card
            </Link>
        </div>
        <div class="flex flex-col gap-4">
            <div
                v-for="(item, index) in currentItems"
                :key="item.id"
                class="flex flex-wrap items-center gap-4 rounded-[14px] border border-[#16140F]/12 bg-[#F5EFE3] p-5"
                :class="{ 'opacity-55': !item.is_enabled }"
            >
                <span class="font-[family-name:var(--font-asf-display)] text-[15px] font-semibold text-[#A9834C]">
                    {{ item.num }}
                </span>
                <div class="min-w-0 flex-1">
                    <div class="flex flex-wrap items-center gap-2">
                        <p class="m-0 font-[family-name:var(--font-asf-display)] text-[17px] font-semibold">
                            {{ item.title }}
                        </p>
                        <span
                            v-if="!item.is_enabled"
                            class="rounded-full border border-[#16140F]/18 px-2.5 py-0.5 text-[10px] font-bold tracking-[0.08em] text-[#6B6455]"
                        >
                            DESABILITADO
                        </span>
                    </div>
                    <p class="m-0 line-clamp-2 text-[13px] text-[#6B6455]">{{ item.desc }}</p>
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
                        :href="editItem({ tab: activeTab, item: item.id })"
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
            <div class="mb-8 text-center">
                <p class="mb-3 text-[11px] font-bold tracking-[0.22em] text-[#8B6B3D]">{{ form.eyebrow }}</p>
                <h2 class="mb-6 font-[family-name:var(--font-asf-display)] text-[30px] font-medium">
                    {{ form.title }}
                </h2>
                <div class="inline-flex flex-wrap justify-center gap-2 rounded-full border border-[#16140F]/10 bg-[#F5EFE3] p-1.5">
                    <span
                        v-for="key in tabKeys"
                        :key="key"
                        class="rounded-full border px-[22px] py-[11px] text-[13px] font-bold"
                        :class="
                            activeTab === key
                                ? 'border-[#16140F] bg-[#16140F] text-[#F5EFE3]'
                                : 'border-[#16140F]/18 bg-transparent text-[#16140F]'
                        "
                    >
                        {{ form.tabs[key]?.label }}
                    </span>
                    <span
                        v-if="form.coming_soon"
                        class="rounded-full border border-dashed border-[#16140F]/25 px-[22px] py-[11px] text-[13px] font-bold text-[#6B6455]"
                    >
                        {{ form.coming_soon }}
                    </span>
                </div>
                <p class="mx-auto mt-8 mb-0 max-w-[520px] font-[family-name:var(--font-asf-display)] text-[17px] italic text-[#2A2620]">
                    {{ currentTab?.tagline }}
                </p>
            </div>
            <div class="grid grid-cols-[repeat(auto-fit,minmax(220px,1fr))] gap-4">
                <div
                    v-for="(item, index) in previewItems"
                    :key="item.id"
                    class="rounded-[14px] border border-[#16140F]/10 bg-[#F5EFE3] p-[22px]"
                >
                    <p class="mb-2 font-[family-name:var(--font-asf-display)] text-xs text-[#A9834C]">
                        {{ String(index + 1).padStart(2, '0') }}
                    </p>
                    <h3 class="mb-2 font-[family-name:var(--font-asf-display)] text-[17px] font-semibold">
                        {{ item.title }}
                    </h3>
                    <p class="m-0 text-[13px] leading-relaxed text-[#6B6455]">{{ item.desc }}</p>
                </div>
            </div>
            <p v-if="currentTab?.cta" class="mt-9 mb-0 text-center text-sm font-bold text-[#16140F]">
                {{ currentTab.cta }}
            </p>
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
            :href="`/#${ar.anchor}`"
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
