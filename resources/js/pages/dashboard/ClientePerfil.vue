<script setup lang="ts">
import { Form, Head, usePage } from '@inertiajs/vue3';
import { computed, reactive } from 'vue';
import ProfileController from '@/actions/App/Http/Controllers/Settings/ProfileController';
import InputError from '@/components/InputError.vue';
import PasswordInput from '@/components/PasswordInput.vue';
import { update as updatePassword } from '@/routes/user-password';

defineProps<{
    passwordRules: string;
    mustVerifyEmail?: boolean;
    canEditEmail?: boolean;
    status?: string;
}>();

const page = usePage();
const user = computed(() => page.props.auth.user);
const form = reactive({
    name: user.value?.name ?? '',
    phone: user.value?.phone ?? '',
});

const fieldClass =
    'w-full rounded-[10px] border border-[#16140F]/18 bg-[#F5EFE3] px-4 py-[13px] text-sm text-[#16140F] outline-none focus:border-[#A9834C] disabled:cursor-not-allowed disabled:opacity-70';

const passwordClass =
    'mt-0 h-auto rounded-[10px] border-[#16140F]/18 bg-[#F5EFE3] px-4 py-[13px] text-sm text-[#16140F] shadow-none focus-visible:border-[#A9834C] focus-visible:ring-0';
</script>

<template>
    <Head title="Minha conta" />

    <div class="mb-9">
        <p class="mb-2.5 text-[11px] font-bold tracking-[0.2em] text-[#8B6B3D]">
            MINHA CONTA
        </p>
        <h1
            class="mb-2.5 font-[family-name:var(--font-asf-display)] text-[clamp(28px,3.4vw,40px)] leading-[1.15] font-medium"
        >
            Seus dados
        </h1>
        <p class="m-0 max-w-[560px] text-base leading-[1.7] text-[#6B6455]">
            Atualize seu nome e telefone para manter o contato com o escritório.
            O e-mail fica bloqueado e só pode ser alterado pela equipe ASF.
        </p>
    </div>

    <div class="grid grid-cols-[repeat(auto-fit,minmax(320px,1fr))] gap-5">
        <article class="rounded-2xl border border-[#16140F]/10 bg-[#FBF8F2] p-7">
            <h2 class="mb-5 font-[family-name:var(--font-asf-display)] text-xl font-semibold">
                Dados pessoais
            </h2>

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
                        :value="user?.email"
                        disabled
                        readonly
                        :class="fieldClass"
                    />
                    <p class="m-0 text-xs text-[#6B6455]">
                        Para alterar o e-mail, fale com o seu advogado.
                    </p>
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
                        Usado para contato e mensagens no WhatsApp.
                    </p>
                    <InputError :message="errors.phone" />
                </label>

                <button
                    type="submit"
                    :disabled="processing"
                    data-test="update-profile-button"
                    class="asf-btn-dark self-start rounded-full border-0 bg-[#16140F] px-7 py-3.5 text-sm font-bold text-[#F5EFE3]"
                >
                    Salvar dados
                </button>
            </Form>
        </article>

        <article class="rounded-2xl border border-[#16140F]/10 bg-[#FBF8F2] p-7">
            <h2 class="mb-5 font-[family-name:var(--font-asf-display)] text-xl font-semibold">
                Senha de acesso
            </h2>

            <Form
                v-bind="updatePassword.form()"
                :options="{ preserveScroll: true }"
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
                        :class="passwordClass"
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
                        :passwordrules="passwordRules"
                        :class="passwordClass"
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
                        :passwordrules="passwordRules"
                        :class="passwordClass"
                    />
                    <InputError :message="errors.password_confirmation" />
                </label>

                <button
                    type="submit"
                    :disabled="processing"
                    data-test="update-password-button"
                    class="asf-btn-dark self-start rounded-full border-0 bg-[#16140F] px-7 py-3.5 text-sm font-bold text-[#F5EFE3]"
                >
                    Atualizar senha
                </button>
            </Form>
        </article>
    </div>
</template>
