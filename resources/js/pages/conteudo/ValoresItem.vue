<script setup lang="ts">
import { Head, Link, router, useForm, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
import InputError from '@/components/InputError.vue';
import { edit as editSite } from '@/routes/content/site';
import {
    destroy as destroyValue,
    store as storeValue,
    update as updateValue,
} from '@/routes/content/site-values';
import type { ValoresForm, ValoresItemForm } from '@/types/site-modules';

const props = defineProps<{
    item: ValoresItemForm | null;
    valores: ValoresForm;
}>();

const page = usePage();
const saved = computed(() => (page.props.status as string | undefined) ?? '');
const isCreate = computed(() => props.item === null);
const maxOrder = computed(() => props.valores.items.length + (isCreate.value ? 1 : 0));

const form = useForm({
    title: props.item?.title ?? '',
    text: props.item?.text ?? '',
    order: props.item?.order ?? props.valores.items.length + 1,
});

const fieldClass =
    'rounded-[10px] border border-[#16140F]/18 bg-[#F5EFE3] px-4 py-[13px] text-sm text-[#16140F] outline-none focus:border-[#A9834C]';
const labelClass = 'text-[11px] font-bold tracking-[0.12em] text-[#8B6B3D]';

function onSave(): void {
    if (isCreate.value) {
        form.post(storeValue.url());

        return;
    }

    form.put(updateValue.url(props.item!.id));
}

function onRemove(): void {
    if (!props.item) {
        return;
    }

    if (!window.confirm('Remover este valor da seção?')) {
        return;
    }

    router.delete(destroyValue.url(props.item.id));
}
</script>

<template>
    <Head :title="isCreate ? 'Adicionar valor' : 'Editar valor'" />

    <div class="mb-6">
        <Link
            :href="editSite(valores.slug)"
            class="inline-flex items-center rounded-full border border-[#16140F]/22 bg-transparent px-[22px] py-3 text-[13px] font-bold text-[#16140F] no-underline"
        >
            ← Voltar para Valores
        </Link>
    </div>

    <article class="rounded-2xl border border-[#16140F]/10 bg-[#FBF8F2] p-7">
        <form @submit.prevent="onSave">
            <div class="mb-6 border-b border-[#16140F]/10 pb-[18px]">
                <h2 class="m-0 font-[family-name:var(--font-asf-display)] text-xl font-semibold">
                    {{ isCreate ? 'Novo valor' : item?.title }}
                </h2>
                <p class="mt-1.5 mb-0 text-sm text-[#6B6455]">
                    Título e texto exibidos na lista expansível da seção "Valores inegociáveis".
                </p>
            </div>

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
                            Posição na lista da seção. A numeração é gerada automaticamente.
                        </span>
                        <InputError :message="form.errors.order" />
                    </label>
                    <label class="flex flex-col gap-2">
                        <span :class="labelClass">TÍTULO DO VALOR</span>
                        <input
                            v-model="form.title"
                            type="text"
                            required
                            class="rounded-[10px] border border-[#16140F]/18 bg-[#F5EFE3] px-3.5 py-3 font-[family-name:var(--font-asf-display)] text-[17px] font-semibold text-[#16140F] outline-none focus:border-[#A9834C]"
                        />
                        <InputError :message="form.errors.title" />
                    </label>
                </div>
                <label class="flex flex-col gap-2">
                    <span :class="labelClass">TEXTO EXPANDIDO</span>
                    <textarea
                        v-model="form.text"
                        rows="8"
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
                              ? 'Adicionar valor'
                              : 'Salvar alterações'
                    }}
                </button>
                <Link
                    :href="editSite(valores.slug)"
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
                    Remover valor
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
