<script setup lang="ts">
import { Head, Link, useForm, usePage } from '@inertiajs/vue3';
import { computed, ref, watch } from 'vue';
import {
    disable as disableMaintenance,
    enable as enableMaintenance,
} from '@/routes/content/site/maintenance';

type MaintenanceState = {
    is_active: boolean;
    justification: string | null;
    enabled_at: string | null;
    enabled_at_label: string | null;
    enabled_by: string | null;
    disabled_at: string | null;
};

const props = defineProps<{
    maintenance: MaintenanceState;
}>();

const page = usePage();
const statusMessage = ref((page.props.status as string | undefined) ?? '');
const showJustification = ref(false);

const enableForm = useForm({
    justification: '',
});

const disableForm = useForm({});

const isActive = computed(() => props.maintenance.is_active);

watch(
    () => page.props.status,
    (value) => {
        statusMessage.value = (value as string | undefined) ?? '';
    },
);

function openEnableForm(): void {
    showJustification.value = true;
    statusMessage.value = '';
}

function submitEnable(): void {
    enableForm.post(enableMaintenance.url(), {
        preserveScroll: true,
        onSuccess: () => {
            enableForm.reset('justification');
            showJustification.value = false;
        },
    });
}

function submitDisable(): void {
    disableForm.delete(disableMaintenance.url(), {
        preserveScroll: true,
    });
}
</script>

<template>
    <Head title="Configurações" />

    <div class="flex flex-col gap-6">
        <article class="rounded-2xl border border-[#16140F]/10 bg-[#FBF8F2] p-7">
            <div class="mb-5 flex flex-wrap items-start justify-between gap-3.5">
                <div>
                    <h2 class="m-0 font-[family-name:var(--font-asf-display)] text-xl font-semibold">
                        Modo manutenção
                    </h2>
                    <p class="mt-1.5 mb-0 text-sm leading-relaxed text-[#6B6455]">
                        Quando ativo, visitantes veem a página de manutenção com os
                        dados de contato do escritório.
                    </p>
                </div>
                <span
                    class="rounded-full border px-3.5 py-1.5 text-xs font-bold"
                    :class="
                        isActive
                            ? 'border-[#A9834C]/38 bg-[#A9834C]/16 text-[#7A5A28]'
                            : 'border-[#4A7C59]/30 bg-[#4A7C59]/14 text-[#3D6B4C]'
                    "
                >
                    {{ isActive ? 'Em manutenção' : 'Site no ar' }}
                </span>
            </div>

            <div
                v-if="isActive"
                class="mb-5 rounded-[10px] border border-[#16140F]/10 bg-[#F5EFE3] px-4 py-3.5 text-sm text-[#2A2620]"
            >
                <p class="m-0">
                    Ativado
                    <span v-if="maintenance.enabled_at_label">
                        em {{ maintenance.enabled_at_label }}
                    </span>
                    <span v-if="maintenance.enabled_by">
                        por {{ maintenance.enabled_by }}
                    </span>
                </p>
                <p v-if="maintenance.justification" class="mt-2 mb-0 text-[#6B6455]">
                    Justificativa: {{ maintenance.justification }}
                </p>
            </div>

            <div v-if="showJustification && !isActive" class="mb-5 flex flex-col gap-3">
                <label class="flex flex-col gap-2">
                    <span class="text-[11px] font-bold tracking-[0.12em] text-[#8B6B3D]">
                        JUSTIFICATIVA
                    </span>
                    <textarea
                        v-model="enableForm.justification"
                        rows="3"
                        placeholder="Informe o motivo da manutenção..."
                        class="resize-y rounded-[10px] border border-[#16140F]/18 bg-[#F5EFE3] px-4 py-3.5 text-sm leading-[1.6] text-[#16140F] outline-none focus:border-[#A9834C]"
                        :class="{ 'border-[#9E4A3C]': enableForm.errors.justification }"
                    />
                    <span
                        v-if="enableForm.errors.justification"
                        class="text-xs text-[#8C4234]"
                    >
                        {{ enableForm.errors.justification }}
                    </span>
                </label>
            </div>

            <div class="flex flex-wrap gap-3">
                <button
                    v-if="!isActive && !showJustification"
                    type="button"
                    class="asf-btn-dark cursor-pointer rounded-full border-0 bg-[#16140F] px-[26px] py-3.5 text-sm font-bold text-[#F5EFE3]"
                    @click="openEnableForm"
                >
                    Ativar modo manutenção
                </button>

                <template v-else-if="!isActive && showJustification">
                    <button
                        type="button"
                        class="asf-btn-dark cursor-pointer rounded-full border-0 bg-[#16140F] px-[26px] py-3.5 text-sm font-bold text-[#F5EFE3] disabled:opacity-60"
                        :disabled="enableForm.processing"
                        @click="submitEnable"
                    >
                        {{ enableForm.processing ? 'Ativando...' : 'Confirmar ativação' }}
                    </button>
                    <button
                        type="button"
                        class="cursor-pointer rounded-full border border-[#16140F]/18 bg-transparent px-5 py-3.5 text-[13px] font-bold text-[#16140F]"
                        @click="showJustification = false"
                    >
                        Cancelar
                    </button>
                </template>

                <button
                    v-else
                    type="button"
                    class="cursor-pointer rounded-full border-0 bg-[#A9834C] px-[26px] py-3.5 text-sm font-bold text-[#16140F] disabled:opacity-60"
                    :disabled="disableForm.processing"
                    @click="submitDisable"
                >
                    {{
                        disableForm.processing
                            ? 'Desativando...'
                            : 'Desativar modo manutenção'
                    }}
                </button>

                <Link
                    href="/manutencao"
                    target="_blank"
                    rel="noopener"
                    class="inline-flex items-center rounded-full border border-[#16140F]/18 px-5 py-3.5 text-[13px] font-bold text-[#16140F] no-underline"
                >
                    Ver página
                </Link>
            </div>

            <p
                v-if="statusMessage"
                class="mt-[18px] mb-0 rounded-[10px] border border-[#4A7C59]/32 bg-[#4A7C59]/12 px-4 py-[13px] text-sm text-[#3D6B4C]"
            >
                {{ statusMessage }}
            </p>
        </article>
    </div>
</template>
