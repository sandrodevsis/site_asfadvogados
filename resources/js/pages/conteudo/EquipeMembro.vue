<script setup lang="ts">
import { Head, Link, router, useForm, usePage } from '@inertiajs/vue3';
import { computed, ref, watch } from 'vue';
import InputError from '@/components/InputError.vue';
import { edit as editSite } from '@/routes/content/site';
import {
    destroy as destroyMember,
    photo as uploadMemberPhoto,
    store as storeMember,
    update as updateMember,
} from '@/routes/content/team-members';
import type { EquipeForm, EquipeMemberForm } from '@/types/site-modules';
import type { RouteQueryOptions } from '@/wayfinder';

const props = defineProps<{
    member: EquipeMemberForm | null;
    equipe: EquipeForm;
    from?: 'equipe' | 'socios';
}>();

const page = usePage();
const saved = computed(() => (page.props.status as string | undefined) ?? '');
const photoInput = ref<HTMLInputElement | null>(null);
const partnerPhotoInput = ref<HTMLInputElement | null>(null);
const previewUrl = ref<string | null>(null);
const partnerPreviewUrl = ref<string | null>(null);
const uploadingPhoto = ref<'photo' | 'partner_photo' | 'clear' | null>(null);

const isCreate = computed(() => props.member === null);
const fromSocios = computed(() => props.from === 'socios');

const form = useForm({
    name: props.member?.name ?? '',
    role: props.member?.role ?? '',
    oab: props.member?.oab ?? '',
    photo: null as File | null,
    is_partner: fromSocios.value || Boolean(props.member?.is_partner),
    partner_title: props.member?.partner_title ?? '',
    bio: props.member?.bio ?? '',
    photo_position: props.member?.photo_position ?? ('left' as 'left' | 'right'),
    partner_photo: null as File | null,
    partnered_at: props.member?.partnered_at ?? (fromSocios.value ? new Date().toISOString().slice(0, 10) : ''),
});

const displayPhoto = computed(() => previewUrl.value || props.member?.photo || '');
const hasOwnPartnerPhoto = computed(
    () => Boolean(partnerPreviewUrl.value || props.member?.partner_photo),
);
const displayPartnerPhoto = computed(
    () => partnerPreviewUrl.value || props.member?.partner_photo || displayPhoto.value,
);

const routeQuery = computed<RouteQueryOptions | undefined>(() =>
    fromSocios.value ? { query: { from: 'socios' } } : undefined,
);

const backHref = computed(() =>
    fromSocios.value ? editSite('socios') : editSite(props.equipe.slug),
);

const pageTitle = computed(() => {
    if (isCreate.value) {
        return fromSocios.value ? 'Adicionar sócio' : 'Adicionar membro da equipe';
    }

    return fromSocios.value ? 'Editar sócio' : 'Editar membro da equipe';
});

const fieldClass =
    'rounded-[10px] border border-[#16140F]/18 bg-[#F5EFE3] px-4 py-[13px] text-sm text-[#16140F] outline-none focus:border-[#A9834C]';
const labelClass = 'text-[11px] font-bold tracking-[0.12em] text-[#8B6B3D]';

watch(
    () => form.is_partner,
    (value) => {
        if (value && !form.partnered_at) {
            form.partnered_at = new Date().toISOString().slice(0, 10);
        }
    },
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

function pickPhoto(target: 'photo' | 'partner_photo'): void {
    if (target === 'partner_photo') {
        partnerPhotoInput.value?.click();

        return;
    }

    photoInput.value?.click();
}

function onPhotoSelected(event: Event, target: 'photo' | 'partner_photo'): void {
    const input = event.target as HTMLInputElement;
    const file = input.files?.[0];

    if (!file) {
        return;
    }

    if (target === 'partner_photo') {
        form.partner_photo = file;
        partnerPreviewUrl.value = URL.createObjectURL(file);
    } else {
        form.photo = file;
        previewUrl.value = URL.createObjectURL(file);
    }

    if (isCreate.value || !props.member) {
        return;
    }

    uploadingPhoto.value = target;
    router.post(
        uploadMemberPhoto.url(props.member.id, routeQuery.value),
        { photo: file, target },
        {
            forceFormData: true,
            preserveScroll: true,
            onFinish: () => {
                uploadingPhoto.value = null;
                if (target === 'partner_photo') {
                    form.partner_photo = null;
                } else {
                    form.photo = null;
                }
            },
        },
    );
}

function useTeamPhotoForPartner(): void {
    partnerPreviewUrl.value = null;
    form.partner_photo = null;

    if (isCreate.value || !props.member?.partner_photo) {
        return;
    }

    uploadingPhoto.value = 'clear';
    router.post(
        uploadMemberPhoto.url(props.member.id, routeQuery.value),
        { target: 'partner_photo', clear: true },
        {
            preserveScroll: true,
            onFinish: () => {
                uploadingPhoto.value = null;
            },
        },
    );
}

function onSave(): void {
    if (isCreate.value) {
        form.transform((data) => payloadFrom(data)).post(storeMember.url(routeQuery.value), {
            forceFormData: true,
        });

        return;
    }

    form.transform((data) => payloadFrom(data)).put(
        updateMember.url(props.member!.id, routeQuery.value),
        {
            forceFormData: Boolean(form.photo || form.partner_photo),
        },
    );
}

function payloadFrom(data: {
    name: string;
    role: string;
    oab: string;
    photo: File | null;
    is_partner: boolean;
    partner_title: string;
    bio: string;
    photo_position: 'left' | 'right';
    partner_photo: File | null;
    partnered_at: string;
}): Record<string, unknown> {
    const payload: Record<string, unknown> = {
        name: data.name,
        role: data.role,
        oab: data.oab,
        is_partner: data.is_partner,
        partner_title: data.partner_title,
        bio: data.bio,
        photo_position: data.photo_position,
        partnered_at: data.partnered_at || null,
    };

    if (data.photo) {
        payload.photo = data.photo;
    }

    if (data.partner_photo) {
        payload.partner_photo = data.partner_photo;
    }

    return payload;
}

function onRemove(): void {
    if (!props.member || props.member.is_partner) {
        return;
    }

    if (!window.confirm('Remover este membro da seção "Nosso time"?')) {
        return;
    }

    router.delete(destroyMember.url(props.member.id));
}
</script>

<template>
    <Head :title="pageTitle" />

    <div class="mb-6">
        <Link
            :href="backHref"
            class="inline-flex items-center rounded-full border border-[#16140F]/22 bg-transparent px-[22px] py-3 text-[13px] font-bold text-[#16140F] no-underline"
        >
            {{ fromSocios ? '← Voltar para Sócios' : '← Voltar para Nosso time' }}
        </Link>
    </div>

    <article class="rounded-2xl border border-[#16140F]/10 bg-[#FBF8F2] p-7">
        <form @submit.prevent="onSave">
        <div class="mb-6 border-b border-[#16140F]/10 pb-[18px]">
            <h2 class="m-0 font-[family-name:var(--font-asf-display)] text-xl font-semibold">
                {{ isCreate ? (fromSocios ? 'Novo sócio' : 'Novo membro') : member?.name }}
            </h2>
            <p class="mt-1.5 mb-0 text-sm text-[#6B6455]">
                Os mesmos dados valem para a equipe e para a seção de sócios. Marque Sócio para
                exibir esta pessoa na seção de sócios do site.
            </p>
        </div>

        <label
            class="mb-8 flex cursor-pointer items-start gap-3 rounded-xl border border-[#16140F]/10 bg-[#F5EFE3] px-[18px] py-4"
        >
            <input v-model="form.is_partner" type="checkbox" class="mt-1 size-4 accent-[#A9834C]" />
            <span>
                <span class="block text-xs font-bold tracking-[0.12em] text-[#8B6B3D]">SÓCIO</span>
                <span class="mt-1 block text-[13px] text-[#6B6455]">
                    Exibe esta pessoa na seção de sócios do site.
                </span>
            </span>
        </label>
        <InputError class="mb-6" :message="form.errors.is_partner" />

        <div class="grid grid-cols-1 items-start gap-6 md:grid-cols-[220px_1fr]">
            <div class="flex flex-col gap-3">
                <span :class="labelClass">FOTO DA EQUIPE</span>
                <img
                    v-if="displayPhoto"
                    :src="displayPhoto"
                    :alt="form.name || 'Foto do membro'"
                    class="block h-[260px] w-full rounded-xl border border-[#16140F]/14 bg-[#EFE6D4] object-cover object-top"
                />
                <div
                    v-else
                    class="flex h-[260px] items-center justify-center rounded-xl bg-[#EFE6D4] font-[family-name:var(--font-asf-display)] text-5xl text-[#8B6B3D]"
                >
                    {{ initialsFrom(form.name) }}
                </div>
                <input
                    ref="photoInput"
                    type="file"
                    accept="image/jpeg,image/png,image/webp,image/gif"
                    class="hidden"
                    @change="onPhotoSelected($event, 'photo')"
                />
                <button
                    type="button"
                    class="cursor-pointer rounded-full border border-[#16140F]/22 bg-transparent px-4 py-2.5 text-xs font-bold text-[#16140F] disabled:opacity-60"
                    :disabled="uploadingPhoto === 'photo'"
                    @click="pickPhoto('photo')"
                >
                    {{ uploadingPhoto === 'photo' ? 'Enviando...' : 'Trocar foto da equipe' }}
                </button>
                <InputError :message="form.errors.photo" />
            </div>

            <div class="flex flex-col gap-4">
                <label class="flex flex-col gap-2">
                    <span :class="labelClass">NOME</span>
                    <input
                        v-model="form.name"
                        type="text"
                        required
                        class="rounded-[10px] border border-[#16140F]/18 bg-[#F5EFE3] px-3.5 py-3 font-[family-name:var(--font-asf-display)] text-[17px] font-semibold text-[#16140F] outline-none focus:border-[#A9834C]"
                    />
                    <InputError :message="form.errors.name" />
                </label>
                <label class="flex flex-col gap-2">
                    <span :class="labelClass">ÁREA DE ATUAÇÃO</span>
                    <input v-model="form.role" type="text" required :class="fieldClass" />
                    <InputError :message="form.errors.role" />
                </label>
                <label class="flex flex-col gap-2">
                    <span :class="labelClass">NÚMERO OAB</span>
                    <input
                        v-model="form.oab"
                        type="text"
                        placeholder="Deixe vazio para não exibir"
                        :class="fieldClass"
                    />
                    <InputError :message="form.errors.oab" />
                </label>
                <label class="flex flex-col gap-2">
                    <span :class="labelClass">CARGO</span>
                    <input
                        v-model="form.partner_title"
                        type="text"
                        placeholder="SÓCIO-FUNDADOR"
                        :required="form.is_partner"
                        :class="fieldClass"
                    />
                    <InputError :message="form.errors.partner_title" />
                </label>
                <label class="flex flex-col gap-2">
                    <span :class="labelClass">POSIÇÃO DA FOTO</span>
                    <select v-model="form.photo_position" :class="[fieldClass, 'cursor-pointer']">
                        <option value="left">Foto à esquerda</option>
                        <option value="right">Foto à direita</option>
                    </select>
                    <InputError :message="form.errors.photo_position" />
                </label>
            </div>
        </div>

        <label class="mt-8 flex flex-col gap-2">
            <span :class="labelClass">BIOGRAFIA</span>
            <textarea
                v-model="form.bio"
                rows="6"
                class="resize-y leading-[1.7]"
                :required="form.is_partner"
                :class="fieldClass"
            />
            <span class="text-xs text-[#6B6455]">{{ form.bio.length }} caracteres</span>
            <InputError :message="form.errors.bio" />
        </label>

        <div
            v-if="form.is_partner"
            class="mt-8 grid grid-cols-1 items-start gap-6 border-t border-[#16140F]/10 pt-8 md:grid-cols-[220px_1fr]"
        >
            <div class="flex flex-col gap-3">
                <span :class="labelClass">FOTO DA SEÇÃO SÓCIOS</span>
                <img
                    v-if="displayPartnerPhoto"
                    :src="displayPartnerPhoto"
                    :alt="form.name || 'Foto do sócio'"
                    class="block h-[260px] w-full rounded-xl border border-[#16140F]/14 bg-[#EFE6D4] object-contain"
                />
                <div
                    v-else
                    class="flex h-[260px] items-center justify-center rounded-xl bg-[#EFE6D4] font-[family-name:var(--font-asf-display)] text-5xl text-[#8B6B3D]"
                >
                    {{ initialsFrom(form.name) }}
                </div>
                <p class="m-0 text-[12px] leading-snug text-[#6B6455]">
                    {{
                        hasOwnPartnerPhoto
                            ? 'Foto exclusiva da seção Sócios.'
                            : 'Sem foto exclusiva: a seção Sócios usa a foto da equipe.'
                    }}
                </p>
                <input
                    ref="partnerPhotoInput"
                    type="file"
                    accept="image/jpeg,image/png,image/webp,image/gif"
                    class="hidden"
                    @change="onPhotoSelected($event, 'partner_photo')"
                />
                <button
                    type="button"
                    class="cursor-pointer rounded-full border border-[#16140F]/22 bg-transparent px-4 py-2.5 text-xs font-bold text-[#16140F] disabled:opacity-60"
                    :disabled="uploadingPhoto === 'partner_photo'"
                    @click="pickPhoto('partner_photo')"
                >
                    {{
                        uploadingPhoto === 'partner_photo'
                            ? 'Enviando...'
                            : 'Enviar foto diferente'
                    }}
                </button>
                <button
                    v-if="hasOwnPartnerPhoto"
                    type="button"
                    class="cursor-pointer rounded-full border border-[#16140F]/22 bg-transparent px-4 py-2.5 text-xs font-bold text-[#16140F] disabled:opacity-60"
                    :disabled="uploadingPhoto === 'clear'"
                    @click="useTeamPhotoForPartner"
                >
                    {{ uploadingPhoto === 'clear' ? 'Removendo...' : 'Usar foto da equipe' }}
                </button>
                <InputError :message="form.errors.partner_photo" />
            </div>

            <div class="flex flex-col gap-4">
                <label class="flex flex-col gap-2">
                    <span :class="labelClass">SÓCIO DESDE</span>
                    <input v-model="form.partnered_at" type="date" :class="fieldClass" />
                    <InputError :message="form.errors.partnered_at" />
                </label>
            </div>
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
                          ? fromSocios
                              ? 'Adicionar sócio'
                              : 'Adicionar membro'
                          : 'Salvar alterações'
                }}
            </button>
            <Link
                :href="backHref"
                class="inline-flex items-center rounded-full border border-[#16140F]/22 bg-transparent px-7 py-3.5 text-sm font-bold text-[#16140F] no-underline"
            >
                Voltar
            </Link>
            <button
                v-if="member && !member.is_partner"
                type="button"
                class="cursor-pointer rounded-full border border-[#9E4A3C]/35 bg-transparent px-6 py-3.5 text-sm font-bold text-[#8C4234]"
                @click="onRemove"
            >
                Remover da equipe
            </button>
        </div>
        <p
            v-if="saved"
            class="mt-[18px] mb-0 rounded-[10px] border border-[#4A7C59]/32 bg-[#4A7C59]/12 px-4 py-[13px] text-sm text-[#3D6B4C]"
        >
            {{ saved }}
        </p>
        </form>
    </article>
</template>
