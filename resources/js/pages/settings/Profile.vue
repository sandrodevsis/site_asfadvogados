<script setup lang="ts">
import { Form, Head, usePage } from '@inertiajs/vue3';
/* @chisel-email-verification */
import { Link } from '@inertiajs/vue3';
/* @end-chisel-email-verification */
import { computed, reactive, ref } from 'vue';
import ProfileController from '@/actions/App/Http/Controllers/Settings/ProfileController';
import DeleteUser from '@/components/DeleteUser.vue';
import InputError from '@/components/InputError.vue';
/* @chisel-email-verification */
import { send } from '@/routes/verification';
/* @end-chisel-email-verification */
import type { UserRole } from '@/types';

const props = defineProps<{
    mustVerifyEmail?: boolean;
    canEditEmail?: boolean;
    status?: string;
}>();

const page = usePage();
const user = computed(() => page.props.auth.user);
const form = reactive({
    name: user.value?.name ?? '',
    email: user.value?.email ?? '',
    phone: user.value?.phone ?? '',
});
const canEditEmail = computed(() => {
    if (typeof props.canEditEmail === 'boolean') {
        return props.canEditEmail;
    }

    const role = user.value?.role as UserRole | undefined;
    return role === 'administrador' || role === 'desenvolvedor';
});

function toDateTimeLocal(value: string | null | undefined): string {
    if (!value) {
        return '';
    }

    const date = new Date(value);

    if (Number.isNaN(date.getTime())) {
        return '';
    }

    const pad = (n: number) => String(n).padStart(2, '0');

    return `${date.getFullYear()}-${pad(date.getMonth() + 1)}-${pad(date.getDate())}T${pad(date.getHours())}:${pad(date.getMinutes())}`;
}

const isInactive = ref(Boolean(user.value?.inactivated_at));
const inactivatedAt = ref(toDateTimeLocal(user.value?.inactivated_at as string | null));

const fieldClass =
    'w-full rounded-[10px] border border-[#16140F]/18 bg-[#F5EFE3] px-4 py-[13px] text-sm text-[#16140F] outline-none focus:border-[#A9834C] disabled:cursor-not-allowed disabled:opacity-70';
</script>

<template>
    <Head title="Perfil" />

    <div class="flex flex-col gap-6">
        <div>
            <p class="mb-2 text-[11px] font-bold tracking-[0.2em] text-[#8B6B3D]">
                MINHA CONTA
            </p>
            <h2 class="m-0 font-[family-name:var(--font-asf-display)] text-[22px] font-semibold text-[#16140F]">
                Perfil
            </h2>
            <p class="mt-2 mb-0 text-sm leading-relaxed text-[#6B6455]">
                Atualize seu nome, e-mail e telefone para WhatsApp.
            </p>
        </div>

        <Form
            v-bind="ProfileController.update.form()"
            class="flex flex-col gap-5"
            v-slot="{ errors, processing }"
        >
            <label class="flex flex-col gap-2">
                <span class="text-[11px] font-bold tracking-[0.12em] text-[#8B6B3D]">NOME</span>
                <input
                    id="name"
                    type="text"
                    name="name"
                    v-model="form.name"
                    required
                    autocomplete="name"
                    placeholder="Nome completo"
                    :class="fieldClass"
                />
                <InputError :message="errors.name" />
            </label>

            <label class="flex flex-col gap-2">
                <span class="text-[11px] font-bold tracking-[0.12em] text-[#8B6B3D]">E-MAIL</span>
                <input
                    id="email"
                    type="email"
                    name="email"
                    v-model="form.email"
                    :required="canEditEmail"
                    :disabled="!canEditEmail"
                    :readonly="!canEditEmail"
                    autocomplete="username"
                    placeholder="email@exemplo.com"
                    :class="fieldClass"
                />
                <p v-if="!canEditEmail" class="m-0 text-xs text-[#6B6455]">
                    O e-mail só pode ser alterado por um administrador ou
                    desenvolvedor.
                </p>
                <InputError :message="errors.email" />
            </label>

            <label class="flex flex-col gap-2">
                <span class="text-[11px] font-bold tracking-[0.12em] text-[#8B6B3D]">
                    TELEFONE / WHATSAPP
                </span>
                <input
                    id="phone"
                    type="tel"
                    name="phone"
                    v-model="form.phone"
                    required
                    autocomplete="tel"
                    placeholder="(61) 98277-7896"
                    :class="fieldClass"
                />
                <p class="m-0 text-xs text-[#6B6455]">
                    Usado para envio de mensagens no WhatsApp. Informe DDD + número.
                </p>
                <InputError :message="errors.phone" />
            </label>

            <label class="flex flex-col gap-2">
                <span class="text-[11px] font-bold tracking-[0.12em] text-[#8B6B3D]">
                    PERFIL DE ACESSO
                </span>
                <input
                    id="role"
                    type="text"
                    :value="user.role_label"
                    disabled
                    readonly
                    :class="fieldClass"
                />
                <p class="m-0 text-xs text-[#6B6455]">
                    O perfil de acesso só pode ser alterado por um
                    administrador ou desenvolvedor.
                </p>
            </label>

            <div class="rounded-[10px] border border-[#16140F]/10 bg-[#F5EFE3] p-5">
                <label class="flex items-start gap-3">
                    <input
                        id="inactive"
                        type="checkbox"
                        :checked="isInactive"
                        disabled
                        class="mt-0.5 size-[17px] accent-[#A9834C]"
                    />
                    <span class="flex flex-col gap-1">
                        <span class="text-sm font-semibold text-[#16140F]">
                            Inativar usuário
                        </span>
                        <span class="text-xs leading-relaxed text-[#6B6455]">
                            A inativação de acessos é feita por administrador ou
                            desenvolvedor na gestão de usuários. Contas
                            inativadas não entram no sistema.
                        </span>
                    </span>
                </label>

                <label class="mt-4 flex flex-col gap-2">
                    <span class="text-[11px] font-bold tracking-[0.12em] text-[#8B6B3D]">
                        DATA DA INATIVAÇÃO
                    </span>
                    <input
                        id="inactivated_at"
                        type="datetime-local"
                        :value="inactivatedAt"
                        disabled
                        readonly
                        :class="fieldClass"
                    />
                    <span v-if="!isInactive" class="text-xs text-[#6B6455]">
                        Usuário ativo. Nenhuma data de inativação registrada.
                    </span>
                </label>
            </div>

            <!-- @chisel-email-verification -->
            <div v-if="page.props.mustVerifyEmail && !user.email_verified_at">
                <p class="m-0 text-sm text-[#6B6455]">
                    Seu e-mail ainda não foi verificado.
                    <Link
                        :href="send()"
                        as="button"
                        class="font-bold text-[#8B6B3D] underline decoration-[#8B6B3D]/40 underline-offset-4"
                    >
                        Reenviar e-mail de verificação
                    </Link>
                </p>

                <div
                    v-if="page.props.status === 'verification-link-sent'"
                    class="mt-2 text-sm font-medium text-[#3D6B4C]"
                >
                    Um novo link de verificação foi enviado para o seu e-mail.
                </div>
            </div>
            <!-- @end-chisel-email-verification -->

            <button
                type="submit"
                :disabled="processing"
                data-test="update-profile-button"
                class="asf-btn-dark self-start rounded-full border-0 bg-[#16140F] px-7 py-3.5 text-sm font-bold text-[#F5EFE3]"
            >
                Salvar
            </button>
        </Form>
    </div>

    <DeleteUser />
</template>
