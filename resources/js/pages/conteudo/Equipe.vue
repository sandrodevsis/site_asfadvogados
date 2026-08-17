<script setup lang="ts">
import { Head, Link, router, useForm, usePage } from '@inertiajs/vue3';
import { ref, watch } from 'vue';
import SiteSectionOrderField from '@/components/content/SiteSectionOrderField.vue';
import { photo as uploadEquipePhoto } from '@/routes/content/equipe';
import { index as siteIndex, update } from '@/routes/content/site';
import {
    create as createMember,
    edit as editMember,
    reorder as reorderMembers,
} from '@/routes/content/team-members';
import type { EquipeForm } from '@/types/site-modules';

const props = defineProps<{
    eq: EquipeForm;
}>();

const page = usePage();
const saved = ref((page.props.status as string | undefined) ?? '');
const photoInput = ref<HTMLInputElement | null>(null);
const uploadingPhoto = ref(false);

const form = useForm({
    eyebrow: props.eq.eyebrow,
    title: props.eq.title,
});

const members = ref(props.eq.members.map((member) => ({ ...member })));

watch(
    () => [form.eyebrow, form.title],
    () => {
        if (saved.value && !form.processing) {
            saved.value = '';
        }
    },
);

watch(
    () => props.eq.members,
    (value) => {
        members.value = value.map((member) => ({ ...member }));
    },
    { deep: true },
);

function fileName(path?: string): string {
    return path?.split('/').filter(Boolean).pop() || 'Sem arquivo';
}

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

function onSave(): void {
    form.put(update.url(props.eq.slug), {
        preserveScroll: true,
        onSuccess: () => {
            saved.value =
                (page.props.status as string | undefined) ||
                'Alterações salvas. A seção "Nosso time" foi atualizada no site.';
        },
    });
}

function pickGroupPhoto(): void {
    photoInput.value?.click();
}

function onGroupPhoto(event: Event): void {
    const input = event.target as HTMLInputElement;
    const file = input.files?.[0];

    if (!file) {
        return;
    }

    uploadingPhoto.value = true;
    router.post(
        uploadEquipePhoto.url(),
        { photo: file },
        {
            forceFormData: true,
            preserveScroll: true,
            onFinish: () => {
                uploadingPhoto.value = false;
                input.value = '';
            },
            onSuccess: () => {
                saved.value =
                    (page.props.status as string | undefined) || 'Foto da equipe atualizada.';
            },
        },
    );
}

function moveMember(index: number, direction: -1 | 1): void {
    const next = index + direction;

    if (next < 0 || next >= members.value.length) {
        return;
    }

    const current = members.value[index];
    members.value[index] = members.value[next];
    members.value[next] = current;

    router.put(
        reorderMembers.url(),
        { ids: members.value.map((member) => member.id) },
        { preserveScroll: true },
    );
}
</script>

<template>
    <Head title='Editar seção "Nosso time"' />

    <div class="mb-6">
        <Link
            :href="siteIndex()"
            class="inline-flex items-center rounded-full border border-[#16140F]/22 bg-transparent px-[22px] py-3 text-[13px] font-bold text-[#16140F] no-underline"
        >
            ← Voltar
        </Link>
    </div>

    <SiteSectionOrderField
        :slug="props.eq.slug"
        :sort-order="props.eq.sort_order"
        :modules-count="props.eq.modules_count"
    />

    <article class="mb-6 rounded-2xl border border-[#16140F]/10 bg-[#FBF8F2] p-7">
        <h2 class="m-0 font-[family-name:var(--font-asf-display)] text-xl font-semibold">
            Cabeçalho e foto da equipe
        </h2>
        <p class="mt-1.5 mb-6 text-sm text-[#6B6455]">
            Rótulo, título e a foto principal exibida acima dos cards individuais.
        </p>
        <div class="grid grid-cols-[repeat(auto-fit,minmax(280px,1fr))] items-start gap-6">
            <div class="flex flex-col gap-[18px]">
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
            <div class="flex flex-col gap-3">
                <span class="text-[11px] font-bold tracking-[0.12em] text-[#8B6B3D]">
                    FOTO PRINCIPAL DA EQUIPE
                </span>
                <img
                    v-if="eq.photo"
                    :src="eq.photo"
                    alt="Foto da equipe"
                    class="block h-[200px] w-full rounded-xl border border-[#16140F]/14 bg-[#F5EFE3] object-cover"
                />
                <span class="text-xs text-[#6B6455]">{{ fileName(eq.photo) }}</span>
                <input
                    ref="photoInput"
                    type="file"
                    accept="image/jpeg,image/png,image/webp,image/gif"
                    class="hidden"
                    @change="onGroupPhoto"
                />
                <button
                    type="button"
                    class="cursor-pointer self-start rounded-full border border-[#16140F]/22 bg-transparent px-[22px] py-3 text-[13px] font-bold text-[#16140F] disabled:opacity-60"
                    :disabled="uploadingPhoto"
                    @click="pickGroupPhoto"
                >
                    {{ uploadingPhoto ? 'Enviando...' : 'Trocar foto da equipe' }}
                </button>
            </div>
        </div>
    </article>

    <article class="mb-6 rounded-2xl border border-[#16140F]/10 bg-[#FBF8F2] p-7">
        <div class="mb-[22px] flex flex-wrap items-center justify-between gap-3.5">
            <div>
                <h2 class="m-0 font-[family-name:var(--font-asf-display)] text-xl font-semibold">
                    Membros da equipe
                </h2>
                <p class="m-0 text-[13px] text-[#6B6455]">
                    {{ members.length }} membros · a ordem aqui é a ordem no carrossel do site
                </p>
            </div>
            <Link
                :href="createMember()"
                class="asf-btn-dark inline-flex cursor-pointer items-center rounded-full bg-[#16140F] px-6 py-3 text-[13px] font-bold text-[#F5EFE3] no-underline"
            >
                + Adicionar membro
            </Link>
        </div>
        <div class="flex flex-col gap-4">
            <div
                v-for="(member, index) in members"
                :key="member.id"
                class="flex flex-wrap items-center gap-4 rounded-[14px] border border-[#16140F]/12 bg-[#F5EFE3] p-5"
            >
                <img
                    v-if="member.photo"
                    :src="member.photo"
                    :alt="member.name"
                    class="size-[72px] shrink-0 rounded-xl object-cover object-top"
                />
                <div
                    v-else
                    class="flex size-[72px] shrink-0 items-center justify-center rounded-xl bg-[#EFE6D4] font-[family-name:var(--font-asf-display)] text-xl text-[#8B6B3D]"
                >
                    {{ initialsFrom(member.name) }}
                </div>
                <div class="min-w-0 flex-1">
                    <p class="m-0 font-[family-name:var(--font-asf-display)] text-[17px] font-semibold">
                        {{ member.name }}
                    </p>
                    <p class="m-0 text-[13px] text-[#8B6B3D]">{{ member.role }}</p>
                    <p v-if="member.oab" class="m-0 text-[12px] text-[#6B6455]">{{ member.oab }}</p>
                </div>
                <span class="flex items-center gap-2">
                    <button
                        type="button"
                        title="Mover para cima"
                        class="flex size-8 cursor-pointer items-center justify-center rounded-lg border border-[#16140F]/18 bg-transparent text-[13px] text-[#16140F]"
                        @click="moveMember(index, -1)"
                    >
                        ↑
                    </button>
                    <button
                        type="button"
                        title="Mover para baixo"
                        class="flex size-8 cursor-pointer items-center justify-center rounded-lg border border-[#16140F]/18 bg-transparent text-[13px] text-[#16140F]"
                        @click="moveMember(index, 1)"
                    >
                        ↓
                    </button>
                    <Link
                        :href="editMember(member.id)"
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
        <div class="bg-[#16140F] px-8 py-11">
            <div class="mb-8 text-center">
                <p class="mb-3 text-[11px] font-bold tracking-[0.22em] text-[#A9834C]">{{ form.eyebrow }}</p>
                <h2 class="m-0 font-[family-name:var(--font-asf-display)] text-[30px] font-medium text-[#F5EFE3]">
                    {{ form.title }}
                </h2>
            </div>
            <img
                v-if="eq.photo"
                :src="eq.photo"
                alt="Equipe"
                class="mb-7 block max-h-[320px] w-full rounded-2xl object-cover"
            />
            <div class="flex gap-4 overflow-x-auto pb-2">
                <div
                    v-for="member in members"
                    :key="member.id"
                    class="w-[190px] shrink-0 overflow-hidden rounded-2xl bg-[#2A2620]"
                >
                    <img
                        v-if="member.photo"
                        :src="member.photo"
                        :alt="member.name"
                        class="block h-[230px] w-full bg-[#3A342A] object-cover object-top"
                    />
                    <div class="p-[18px]">
                        <h3 class="mb-1 font-[family-name:var(--font-asf-display)] text-[17px] font-semibold text-[#F5EFE3]">
                            {{ member.name }}
                        </h3>
                        <p class="mb-1 text-xs leading-snug text-[#A9834C]">{{ member.role }}</p>
                        <p class="m-0 text-[11px] text-[#F5EFE3]/50">{{ member.oab }}</p>
                    </div>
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
            :href="`/#${eq.anchor}`"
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
