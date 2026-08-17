<script setup lang="ts">
import { Head, Link, router, useForm, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
import InputError from '@/components/InputError.vue';
import { edit as editSite } from '@/routes/content/site';
import {
    destroy as destroyReview,
    store as storeReview,
    update as updateReview,
} from '@/routes/content/site-reviews';
import type { AvaliacoesForm, AvaliacoesItemForm } from '@/types/site-modules';

const props = defineProps<{
    item: AvaliacoesItemForm | null;
    avaliacoes: AvaliacoesForm;
}>();

const page = usePage();
const saved = computed(() => (page.props.status as string | undefined) ?? '');
const isCreate = computed(() => props.item === null);
const maxOrder = computed(() => props.avaliacoes.reviews.length + (isCreate.value ? 1 : 0));

const form = useForm({
    name: props.item?.name ?? '',
    text: props.item?.text ?? '',
    stars: props.item?.stars ?? 5,
    order: props.item?.order ?? props.avaliacoes.reviews.length + 1,
    is_enabled: props.item?.is_enabled ?? true,
});

const fieldClass =
    'rounded-[10px] border border-[#16140F]/18 bg-[#F5EFE3] px-4 py-[13px] text-sm text-[#16140F] outline-none focus:border-[#A9834C]';
const labelClass = 'text-[11px] font-bold tracking-[0.12em] text-[#8B6B3D]';

function onSave(): void {
    if (isCreate.value) {
        form.post(storeReview.url());

        return;
    }

    form.put(updateReview.url(props.item!.id));
}

function onRemove(): void {
    if (!props.item) {
        return;
    }

    if (!window.confirm('Remover esta avaliação da seção?')) {
        return;
    }

    router.delete(destroyReview.url(props.item.id));
}
</script>

<template>
    <Head :title="isCreate ? 'Adicionar avaliação' : 'Editar avaliação'" />

    <div class="mb-6">
        <Link
            :href="editSite(avaliacoes.slug)"
            class="inline-flex items-center rounded-full border border-[#16140F]/22 bg-transparent px-[22px] py-3 text-[13px] font-bold text-[#16140F] no-underline"
        >
            ← Voltar para Avaliações
        </Link>
    </div>

    <article class="rounded-2xl border border-[#16140F]/10 bg-[#FBF8F2] p-7">
        <form @submit.prevent="onSave">
            <div class="mb-6 border-b border-[#16140F]/10 pb-[18px]">
                <h2 class="m-0 font-[family-name:var(--font-asf-display)] text-xl font-semibold">
                    {{ isCreate ? 'Nova avaliação' : item?.name }}
                </h2>
                <p class="mt-1.5 mb-0 text-sm text-[#6B6455]">
                    Nome, estrelas e texto exibidos no carrossel da seção "Avaliações".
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
                        Desmarque para desabilitar esta avaliação e ocultá-la na seção pública.
                    </span>
                </span>
            </label>
            <InputError class="mb-4" :message="form.errors.is_enabled" />

            <div class="flex flex-col gap-4">
                <div class="grid grid-cols-[repeat(auto-fit,minmax(160px,1fr))] gap-4">
                    <label class="flex flex-col gap-2">
                        <span :class="labelClass">ORDEM</span>
                        <select
                            v-model.number="form.order"
                            required
                            :class="[fieldClass, 'cursor-pointer font-[family-name:var(--font-asf-display)] font-semibold text-[#A9834C]']"
                        >
                            <option v-for="n in maxOrder" :key="n" :value="n">
                                {{ String(n).padStart(2, '0') }}
                            </option>
                        </select>
                        <span class="text-xs text-[#6B6455]">
                            Posição no carrossel da seção.
                        </span>
                        <InputError :message="form.errors.order" />
                    </label>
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
                        <span :class="labelClass">ESTRELAS</span>
                        <select
                            v-model.number="form.stars"
                            required
                            :class="[fieldClass, 'cursor-pointer']"
                        >
                            <option :value="5">★★★★★</option>
                            <option :value="4">★★★★☆</option>
                            <option :value="3">★★★☆☆</option>
                            <option :value="2">★★☆☆☆</option>
                            <option :value="1">★☆☆☆☆</option>
                        </select>
                        <InputError :message="form.errors.stars" />
                    </label>
                </div>
                <label class="flex flex-col gap-2">
                    <span :class="labelClass">TEXTO</span>
                    <textarea
                        v-model="form.text"
                        rows="6"
                        required
                        class="resize-y leading-[1.7]"
                        :class="fieldClass"
                    />
                    <span class="text-xs text-[#6B6455]">{{ form.text.length }} caracteres</span>
                    <InputError :message="form.errors.text" />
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
                              ? 'Adicionar avaliação'
                              : 'Salvar alterações'
                    }}
                </button>
                <Link
                    :href="editSite(avaliacoes.slug)"
                    class="inline-flex items-center rounded-full border border-[#16140F]/22 bg-transparent px-7 py-3.5 text-sm font-bold text-[#16140F] no-underline"
                >
                    Voltar
                </Link>
                <button
                    v-if="item"
                    type="button"
                    class="cursor-pointer rounded-full border border-[#9E4A3C]/35 bg-transparent px-6 py-3.5 text-sm font-bold text-[#8C4234]"
                    @click="onRemove"
                >
                    Remover avaliação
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
