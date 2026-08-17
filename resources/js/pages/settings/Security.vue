<script setup lang="ts">
import { Form, Head } from '@inertiajs/vue3';
import SecurityController from '@/actions/App/Http/Controllers/Settings/SecurityController';
import InputError from '@/components/InputError.vue';
import PasswordInput from '@/components/PasswordInput.vue';
/* @chisel-passkeys */
import type { Props as ManagePasskeysProps } from '@/components/ManagePasskeys.vue';
import ManagePasskeys from '@/components/ManagePasskeys.vue';
/* @end-chisel-passkeys */
/* @chisel-2fa */
import type { Props as ManageTwoFactorProps } from '@/components/ManageTwoFactor.vue';
import ManageTwoFactor from '@/components/ManageTwoFactor.vue';
/* @end-chisel-2fa */

type Props = {
    passwordRules: string;
} /* @chisel-passkeys */ & ManagePasskeysProps /* @end-chisel-passkeys */ /* @chisel-2fa */ &
    ManageTwoFactorProps /* @end-chisel-2fa */;

const props = defineProps<Props>();

const fieldClass =
    'mt-0 h-auto rounded-[10px] border-[#16140F]/18 bg-[#F5EFE3] px-4 py-[13px] text-sm text-[#16140F] shadow-none focus-visible:border-[#A9834C] focus-visible:ring-0';
</script>

<template>
    <Head title="Segurança" />

    <div class="flex flex-col gap-6">
        <div>
            <p class="mb-2 text-[11px] font-bold tracking-[0.2em] text-[#8B6B3D]">
                MINHA CONTA
            </p>
            <h2 class="m-0 font-[family-name:var(--font-asf-display)] text-[22px] font-semibold text-[#16140F]">
                Segurança
            </h2>
            <p class="mt-2 mb-0 text-sm leading-relaxed text-[#6B6455]">
                Atualize a senha da sua conta para manter o acesso protegido.
            </p>
        </div>

        <Form
            v-bind="SecurityController.update.form()"
            :options="{
                preserveScroll: true,
            }"
            reset-on-success
            :reset-on-error="[
                'password',
                'password_confirmation',
                'current_password',
            ]"
            class="flex flex-col gap-5"
            v-slot="{ errors, processing }"
        >
            <label class="flex flex-col gap-2">
                <span class="text-[11px] font-bold tracking-[0.12em] text-[#8B6B3D]">
                    SENHA ATUAL
                </span>
                <PasswordInput
                    id="current_password"
                    name="current_password"
                    autocomplete="current-password"
                    placeholder="Senha atual"
                    :class="fieldClass"
                />
                <InputError :message="errors.current_password" />
            </label>

            <label class="flex flex-col gap-2">
                <span class="text-[11px] font-bold tracking-[0.12em] text-[#8B6B3D]">
                    NOVA SENHA
                </span>
                <PasswordInput
                    id="password"
                    name="password"
                    autocomplete="new-password"
                    placeholder="Nova senha"
                    :passwordrules="props.passwordRules"
                    :class="fieldClass"
                />
                <InputError :message="errors.password" />
            </label>

            <label class="flex flex-col gap-2">
                <span class="text-[11px] font-bold tracking-[0.12em] text-[#8B6B3D]">
                    CONFIRMAR SENHA
                </span>
                <PasswordInput
                    id="password_confirmation"
                    name="password_confirmation"
                    autocomplete="new-password"
                    placeholder="Confirme a nova senha"
                    :passwordrules="props.passwordRules"
                    :class="fieldClass"
                />
                <InputError :message="errors.password_confirmation" />
            </label>

            <button
                type="submit"
                :disabled="processing"
                data-test="update-password-button"
                class="asf-btn-dark self-start rounded-full border-0 bg-[#16140F] px-7 py-3.5 text-sm font-bold text-[#F5EFE3]"
            >
                Salvar
            </button>
        </Form>
    </div>

    <!-- @chisel-2fa -->
    <ManageTwoFactor
        :canManageTwoFactor="canManageTwoFactor"
        :requiresConfirmation="requiresConfirmation"
        :twoFactorEnabled="twoFactorEnabled"
    />
    <!-- @end-chisel-2fa -->

    <!-- @chisel-passkeys -->
    <ManagePasskeys
        :canManagePasskeys="canManagePasskeys"
        :passkeys="passkeys"
    />
    <!-- @end-chisel-passkeys -->
</template>
