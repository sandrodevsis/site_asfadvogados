<script setup lang="ts">
import { Form, Head, Link, usePage } from '@inertiajs/vue3';
import { computed, ref } from 'vue';
import InputError from '@/components/InputError.vue';
import { dashboard } from '@/routes';
import { index as usersIndex, register as registerUser } from '@/routes/users';
import { store } from '@/routes/users/register';

type RoleOption = {
    value: number;
    label: string;
    slug: string;
};

defineProps<{
    passwordRules: string;
    roles: RoleOption[];
}>();

defineOptions({
    layout: {
        breadcrumbs: [
            {
                title: 'Dashboard',
                href: dashboard(),
            },
            {
                title: 'Usuários',
                href: usersIndex(),
            },
            {
                title: 'Cadastrar usuário',
                href: registerUser(),
            },
        ],
    },
});

const page = usePage();
const isPartner = ref(false);
const statusMessage = computed(() => {
    const status = page.props.status;
    return typeof status === 'string' && status.length > 0 ? status : null;
});
</script>

<template>
    <Head title="Cadastrar usuário" />

    <div
        class="asf-register mx-auto flex w-full max-w-xl flex-1 flex-col gap-6 p-4 md:p-6"
    >
        <div>
            <p class="mb-2 text-xs font-bold tracking-[0.22em] text-[#8B6B3D]">
                USUÁRIOS
            </p>
            <h1
                class="m-0 font-[family-name:var(--font-asf-display,Newsreader,serif)] text-[clamp(28px,3vw,36px)] font-medium text-[#16140F]"
            >
                Cadastrar novo acesso
            </h1>
            <p class="mt-3 mb-0 text-[15px] leading-relaxed text-[#6B6455]">
                Defina o perfil de acesso do colaborador. Somente administradores
                e desenvolvedores podem cadastrar novos usuários.
            </p>
        </div>

        <div
            v-if="statusMessage"
            class="rounded-[12px] border border-[#A9834C]/35 bg-[#A9834C]/12 px-4 py-3 text-sm font-medium text-[#8B6B3D]"
        >
            {{ statusMessage }}
        </div>

        <Form
            v-bind="store.form()"
            :reset-on-success="[
                'name',
                'email',
                'phone',
                'user_profile_id',
                'password',
                'password_confirmation',
            ]"
            v-slot="{ errors, processing }"
            class="rounded-[20px] border border-[#16140F]/10 bg-[#FBF8F2] p-6 md:p-8"
        >
            <div class="flex flex-col gap-4">
                <div>
                    <label
                        class="mb-2 block text-xs font-bold tracking-[0.12em] text-[#6B6455]"
                        for="name"
                    >
                        Nome
                    </label>
                    <input
                        id="name"
                        type="text"
                        required
                        autofocus
                        :tabindex="1"
                        autocomplete="name"
                        name="name"
                        placeholder="Nome completo"
                        class="w-full rounded-xl border border-[#16140F]/15 bg-white px-[18px] py-[14px] text-[15px] text-[#16140F] outline-none focus:border-[#A9834C]"
                    />
                    <InputError :message="errors.name" class="mt-2" />
                </div>

                <div>
                    <label
                        class="mb-2 block text-xs font-bold tracking-[0.12em] text-[#6B6455]"
                        for="email"
                    >
                        E-mail
                    </label>
                    <input
                        id="email"
                        type="email"
                        required
                        :tabindex="2"
                        autocomplete="email"
                        name="email"
                        placeholder="email@exemplo.com"
                        class="w-full rounded-xl border border-[#16140F]/15 bg-white px-[18px] py-[14px] text-[15px] text-[#16140F] outline-none focus:border-[#A9834C]"
                    />
                    <InputError :message="errors.email" class="mt-2" />
                </div>

                <div>
                    <label
                        class="mb-2 block text-xs font-bold tracking-[0.12em] text-[#6B6455]"
                        for="phone"
                    >
                        Telefone / WhatsApp
                    </label>
                    <input
                        id="phone"
                        type="tel"
                        required
                        :tabindex="3"
                        autocomplete="tel"
                        name="phone"
                        placeholder="(61) 98277-7896"
                        class="w-full rounded-xl border border-[#16140F]/15 bg-white px-[18px] py-[14px] text-[15px] text-[#16140F] outline-none focus:border-[#A9834C]"
                    />
                    <p class="mt-2 mb-0 text-[12px] text-[#6B6455]">
                        Usado para envio de mensagens no WhatsApp. Informe DDD + número.
                    </p>
                    <InputError :message="errors.phone" class="mt-2" />
                </div>

                <div>
                    <label
                        class="mb-2 block text-xs font-bold tracking-[0.12em] text-[#6B6455]"
                        for="user_profile_id"
                    >
                        Perfil
                    </label>
                    <select
                        id="user_profile_id"
                        name="user_profile_id"
                        required
                        :tabindex="4"
                        class="w-full rounded-xl border border-[#16140F]/15 bg-white px-[18px] py-[14px] text-[15px] text-[#16140F] outline-none focus:border-[#A9834C]"
                    >
                        <option value="" disabled selected>
                            Selecione o perfil
                        </option>
                        <option
                            v-for="role in roles"
                            :key="role.value"
                            :value="role.value"
                        >
                            {{ role.label }}
                        </option>
                    </select>
                    <InputError :message="errors.user_profile_id" class="mt-2" />
                </div>

                <div
                    class="rounded-xl border border-[#16140F]/10 bg-white px-[18px] py-[16px]"
                >
                    <label class="flex items-start gap-3 text-[#16140F]">
                        <input
                            type="checkbox"
                            class="mt-1 size-4 accent-[#A9834C]"
                            :checked="isPartner"
                            :tabindex="5"
                            @change="
                                isPartner = ($event.target as HTMLInputElement).checked
                            "
                        />
                        <span>
                            <span class="block text-xs font-bold tracking-[0.12em] text-[#6B6455]">
                                Sócio
                            </span>
                            <span class="mt-1 block text-[13px] text-[#6B6455]">
                                Marque se esta pessoa deve aparecer na seção de sócios do site.
                            </span>
                        </span>
                    </label>
                    <input type="hidden" name="is_partner" :value="isPartner ? '1' : '0'" />
                    <InputError :message="errors.is_partner" class="mt-2" />
                </div>

                <div>
                    <label
                        class="mb-2 block text-xs font-bold tracking-[0.12em] text-[#6B6455]"
                        for="password"
                    >
                        Senha
                    </label>
                    <input
                        id="password"
                        type="password"
                        required
                        :tabindex="6"
                        autocomplete="new-password"
                        name="password"
                        placeholder="••••••••"
                        :passwordrules="passwordRules"
                        class="w-full rounded-xl border border-[#16140F]/15 bg-white px-[18px] py-[14px] text-[15px] text-[#16140F] outline-none focus:border-[#A9834C]"
                    />
                    <InputError :message="errors.password" class="mt-2" />
                </div>

                <div>
                    <label
                        class="mb-2 block text-xs font-bold tracking-[0.12em] text-[#6B6455]"
                        for="password_confirmation"
                    >
                        Confirmar senha
                    </label>
                    <input
                        id="password_confirmation"
                        type="password"
                        required
                        :tabindex="7"
                        autocomplete="new-password"
                        name="password_confirmation"
                        placeholder="••••••••"
                        :passwordrules="passwordRules"
                        class="w-full rounded-xl border border-[#16140F]/15 bg-white px-[18px] py-[14px] text-[15px] text-[#16140F] outline-none focus:border-[#A9834C]"
                    />
                    <InputError
                        :message="errors.password_confirmation"
                        class="mt-2"
                    />
                </div>

                <div class="mt-2 flex flex-wrap gap-3">
                    <button
                        type="submit"
                        class="asf-btn-dark cursor-pointer rounded-full border-0 bg-[#16140F] px-6 py-3.5 text-[14px] font-bold text-white disabled:cursor-not-allowed disabled:opacity-60"
                        tabindex="8"
                        :disabled="processing"
                        data-test="register-user-button"
                    >
                        {{ processing ? 'Cadastrando...' : 'Cadastrar usuário' }}
                    </button>
                    <Link
                        :href="dashboard()"
                        class="inline-flex items-center rounded-full border border-[#16140F]/20 px-6 py-3.5 text-[14px] font-bold text-[#16140F] no-underline"
                    >
                        Cancelar
                    </Link>
                </div>
            </div>
        </Form>
    </div>
</template>

<style scoped>
.asf-register {
    font-family: 'Manrope', system-ui, sans-serif;
}

.asf-register .asf-btn-dark {
    color: #ffffff !important;
}
</style>
