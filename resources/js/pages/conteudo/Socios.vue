<script setup lang="ts">
import { Head, Link, router, useForm, usePage } from '@inertiajs/vue3';
import { ref, watch } from 'vue';
import SiteSectionOrderField from '@/components/content/SiteSectionOrderField.vue';
import { index as siteIndex, update } from '@/routes/content/site';
import {
    create as createMember,
    edit as editMember,
    reorder as reorderMembers,
} from '@/routes/content/team-members';
import type { SociosForm } from '@/types/site-modules';

const props = defineProps<{
    sc: SociosForm;
}>();

const page = usePage();
const saved = ref((page.props.status as string | undefined) ?? '');

const form = useForm({
    eyebrow: props.sc.eyebrow,
    title: props.sc.title,
});

const partners = ref(props.sc.partners.map((partner) => ({ ...partner })));

watch(
    () => [form.eyebrow, form.title],
    () => {
        if (saved.value && !form.processing) {
            saved.value = '';
        }
    },
);

watch(
    () => props.sc.partners,
    (value) => {
        partners.value = value.map((partner) => ({ ...partner }));
    },
    { deep: true },
);

function initialsFrom(name: string): string {
    return (
        name
            .trim()
            .split(/\s+/)
            .filter(Boolean)
            .slice(0, 2)
            .map((part) => part.charAt(0).toUpperCase())
            .join('') || '—'
    );
}

function isRight(side: string): boolean {
    return side === 'Foto à direita';
}

function onSave(): void {
    form.put(update.url(props.sc.slug), {
        preserveScroll: true,
        onSuccess: () => {
            saved.value =
                (page.props.status as string | undefined) ||
                'Alterações salvas. A seção "Sócios fundadores" foi atualizada no site.';
        },
    });
}

function movePartner(index: number, direction: -1 | 1): void {
    const next = index + direction;

    if (next < 0 || next >= partners.value.length) {
        return;
    }

    const current = partners.value[index];
    partners.value[index] = partners.value[next];
    partners.value[next] = current;

    router.put(
        reorderMembers.url(),
        { ids: partners.value.map((partner) => partner.id) },
        { preserveScroll: true },
    );
}
</script>

<template>
    <Head title='Editar seção "Sócios fundadores"' />

    <div class="mb-6">
        <Link
            :href="siteIndex()"
            class="inline-flex items-center rounded-full border border-[#16140F]/22 bg-transparent px-[22px] py-3 text-[13px] font-bold text-[#16140F] no-underline"
        >
            ← Voltar
        </Link>
    </div>

    <SiteSectionOrderField
        :slug="props.sc.slug"
        :sort-order="props.sc.sort_order"
        :modules-count="props.sc.modules_count"
    />

    <article class="mb-6 rounded-2xl border border-[#16140F]/10 bg-[#FBF8F2] p-7">
        <h2 class="m-0 mb-1.5 font-[family-name:var(--font-asf-display)] text-xl font-semibold">
            Cabeçalho da seção
        </h2>
        <p class="m-0 mb-6 text-sm text-[#6B6455]">
            Rótulo e título exibidos acima dos cards dos sócios.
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
                <h2 class="m-0 font-[family-name:var(--font-asf-display)] text-xl font-semibold">
                    Sócios
                </h2>
                <p class="m-0 text-[13px] text-[#6B6455]">
                    {{ partners.length }} sócios · a edição abre a mesma página da equipe
                </p>
            </div>
            <Link
                :href="createMember({ query: { from: 'socios' } })"
                class="asf-btn-dark inline-flex cursor-pointer items-center rounded-full bg-[#16140F] px-6 py-3 text-[13px] font-bold text-[#F5EFE3] no-underline"
            >
                + Adicionar sócio
            </Link>
        </div>
        <div class="flex flex-col gap-4">
            <div
                v-for="(partner, index) in partners"
                :key="partner.id"
                class="flex flex-wrap items-center gap-4 rounded-[14px] border border-[#16140F]/12 bg-[#F5EFE3] p-5"
            >
                <img
                    v-if="partner.photo"
                    :src="partner.photo"
                    :alt="partner.name"
                    class="size-[72px] shrink-0 rounded-xl object-contain"
                />
                <div
                    v-else
                    class="flex size-[72px] shrink-0 items-center justify-center rounded-xl bg-[#EFE6D4] font-[family-name:var(--font-asf-display)] text-xl text-[#8B6B3D]"
                >
                    {{ initialsFrom(partner.name) }}
                </div>
                <div class="min-w-0 flex-1">
                    <p class="m-0 font-[family-name:var(--font-asf-display)] text-[17px] font-semibold">
                        {{ partner.name }}
                    </p>
                    <p class="m-0 text-[13px] text-[#8B6B3D]">{{ partner.role }}</p>
                    <p class="m-0 text-[12px] text-[#6B6455]">{{ partner.side }}</p>
                </div>
                <span class="flex items-center gap-2">
                    <button
                        type="button"
                        title="Mover para cima"
                        class="flex size-8 cursor-pointer items-center justify-center rounded-lg border border-[#16140F]/18 bg-transparent text-[13px] text-[#16140F]"
                        @click="movePartner(index, -1)"
                    >
                        ↑
                    </button>
                    <button
                        type="button"
                        title="Mover para baixo"
                        class="flex size-8 cursor-pointer items-center justify-center rounded-lg border border-[#16140F]/18 bg-transparent text-[13px] text-[#16140F]"
                        @click="movePartner(index, 1)"
                    >
                        ↓
                    </button>
                    <Link
                        :href="editMember(partner.id, { query: { from: 'socios' } })"
                        class="asf-btn-dark inline-flex items-center rounded-full bg-[#16140F] px-5 py-2.5 text-xs font-bold text-[#F5EFE3] no-underline"
                    >
                        Editar
                    </Link>
                </span>
            </div>
        </div>
    </article>

    <aside class="mb-6 overflow-hidden rounded-2xl border border-[#16140F]/14 bg-[#F5EFE3]">
        <div class="flex items-center justify-between gap-3 border-b border-[#16140F]/10 bg-[#FBF8F2] px-6 py-4">
            <span class="text-[11px] font-bold tracking-[0.14em] text-[#8B6B3D]">PRÉVIA NO SITE</span>
            <span class="text-xs text-[#6B6455]">Atualiza em tempo real</span>
        </div>
        <div class="px-8 py-11">
            <div class="mb-8 text-center">
                <p class="mb-3 text-[11px] font-bold tracking-[0.22em] text-[#8B6B3D]">
                    {{ form.eyebrow }}
                </p>
                <h2 class="m-0 font-[family-name:var(--font-asf-display)] text-[30px] font-medium">
                    {{ form.title }}
                </h2>
            </div>
            <div class="flex flex-col gap-5">
                <div
                    v-for="partner in partners"
                    :key="partner.id"
                    class="flex flex-wrap overflow-hidden rounded-2xl border border-[#16140F]/14 bg-[#F5EFE3]"
                >
                    <img
                        v-if="partner.photo && !isRight(partner.side)"
                        :src="partner.photo"
                        :alt="partner.name"
                        class="block h-[340px] min-w-0 flex-[1_1_240px] object-contain object-center [mask-image:radial-gradient(circle_at_bottom_left,transparent_0%,black_45%)]"
                    />
                    <div class="flex min-w-0 flex-[1_1_280px] flex-col justify-center p-7">
                        <h3 class="mb-1 font-[family-name:var(--font-asf-display)] text-[22px] font-semibold">
                            {{ partner.name }}
                        </h3>
                        <p class="mb-4 text-xs font-bold tracking-[0.04em] text-[#8B6B3D]">
                            {{ partner.role }}
                        </p>
                        <p class="m-0 text-sm leading-[1.75] text-[#6B6455]">{{ partner.bio }}</p>
                    </div>
                    <img
                        v-if="partner.photo && isRight(partner.side)"
                        :src="partner.photo"
                        :alt="partner.name"
                        class="block h-[340px] min-w-0 flex-[1_1_240px] object-contain object-center [mask-image:radial-gradient(circle_at_bottom_right,transparent_0%,black_45%)]"
                    />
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
            :href="`/#${props.sc.anchor}`"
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
