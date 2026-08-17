<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
import { ref, watch } from 'vue';
import { edit as editModule, reorder as reorderModules } from '@/routes/content/site';

type SiteModuleListItem = {
    slug: string;
    title: string;
    anchor: string;
    sort_order: number;
    is_published: boolean;
    updated_at: string | null;
    updated_label: string;
};

const props = defineProps<{
    modules: SiteModuleListItem[];
}>();

const items = ref(props.modules.map((item) => ({ ...item })));

watch(
    () => props.modules,
    (value) => {
        items.value = value.map((item) => ({ ...item }));
    },
    { deep: true },
);

function badgeClass(published: boolean) {
    if (published) {
        return 'border-[#4A7C59]/30 bg-[#4A7C59]/14 text-[#3D6B4C]';
    }

    return 'border-[#16140F]/14 bg-[#16140F]/6 text-[#6B6455]';
}

function persistOrder(next: SiteModuleListItem[]): void {
    items.value = next.map((item, index) => ({
        ...item,
        sort_order: index + 1,
    }));

    router.put(
        reorderModules.url(),
        { slugs: items.value.map((item) => item.slug) },
        { preserveScroll: true },
    );
}

function onOrderSelect(slug: string, event: Event): void {
    const target = event.target as HTMLSelectElement;
    onOrderChange(slug, Number(target.value));
}

function onOrderChange(slug: string, order: number): void {
    const currentIndex = items.value.findIndex((item) => item.slug === slug);

    if (currentIndex < 0) {
        return;
    }

    const next = items.value.filter((item) => item.slug !== slug);
    const target = Math.max(1, Math.min(order, next.length + 1)) - 1;
    next.splice(target, 0, items.value[currentIndex]);
    persistOrder(next);
}

function moveItem(index: number, direction: -1 | 1): void {
    const nextIndex = index + direction;

    if (nextIndex < 0 || nextIndex >= items.value.length) {
        return;
    }

    const next = items.value.map((item) => ({ ...item }));
    const current = next[index];
    next[index] = next[nextIndex];
    next[nextIndex] = current;
    persistOrder(next);
}
</script>

<template>
    <Head title="Site" />

    <div class="flex flex-col gap-6">
        <article class="overflow-hidden rounded-2xl border border-[#16140F]/10 bg-[#FBF8F2]">
            <div
                class="flex flex-wrap items-center justify-between gap-3.5 border-b border-[#16140F]/10 px-7 py-6"
            >
                <div>
                    <h2 class="m-0 font-[family-name:var(--font-asf-display)] text-xl font-semibold">
                        Módulos do site
                    </h2>
                    <p class="mt-1.5 mb-0 text-[13px] text-[#6B6455]">
                        Seções da página inicial. A ordem abaixo é a ordem exibida no site.
                    </p>
                </div>
                <Link
                    href="/"
                    target="_blank"
                    rel="noopener"
                    class="asf-btn-dark rounded-full bg-[#16140F] px-[22px] py-3 text-[13px] font-bold text-[#F5EFE3] no-underline"
                >
                    Ver site
                </Link>
            </div>
            <div
                v-for="(item, index) in items"
                :key="item.slug"
                class="flex flex-wrap items-center gap-4 border-b border-[#16140F]/7 px-7 py-[18px] last:border-0"
            >
                <label class="flex flex-col gap-1">
                    <span class="text-[10px] font-bold tracking-[0.12em] text-[#8B6B3D]">
                        ORDEM
                    </span>
                    <select
                        :value="index + 1"
                        class="cursor-pointer rounded-lg border border-[#16140F]/18 bg-[#F5EFE3] px-3 py-2 font-[family-name:var(--font-asf-display)] text-sm font-semibold text-[#A9834C] outline-none focus:border-[#A9834C]"
                        @change="onOrderSelect(item.slug, $event)"
                    >
                        <option v-for="n in items.length" :key="n" :value="n">
                            {{ String(n).padStart(2, '0') }}
                        </option>
                    </select>
                </label>
                <span class="flex items-center gap-1">
                    <button
                        type="button"
                        title="Mover para cima"
                        class="flex size-8 cursor-pointer items-center justify-center rounded-lg border border-[#16140F]/18 bg-transparent text-[13px] text-[#16140F] disabled:cursor-default disabled:opacity-35"
                        :disabled="index === 0"
                        @click="moveItem(index, -1)"
                    >
                        ↑
                    </button>
                    <button
                        type="button"
                        title="Mover para baixo"
                        class="flex size-8 cursor-pointer items-center justify-center rounded-lg border border-[#16140F]/18 bg-transparent text-[13px] text-[#16140F] disabled:cursor-default disabled:opacity-35"
                        :disabled="index === items.length - 1"
                        @click="moveItem(index, 1)"
                    >
                        ↓
                    </button>
                </span>
                <span class="flex min-w-[200px] flex-1 flex-col leading-snug">
                    <span class="text-[15px] font-bold">{{ item.title }}</span>
                    <span class="text-xs text-[#6B6455]">
                        /#{{ item.anchor }} · atualizado {{ item.updated_label }}
                    </span>
                </span>
                <span
                    class="rounded-full border px-3.5 py-1.5 text-xs font-bold"
                    :class="badgeClass(item.is_published)"
                >
                    {{ item.is_published ? 'Publicado' : 'Rascunho' }}
                </span>
                <Link
                    :href="editModule(item.slug)"
                    class="text-[13px] font-bold text-[#8B6B3D] no-underline"
                >
                    Editar
                </Link>
            </div>
        </article>
    </div>
</template>
