<script setup lang="ts">
import { Form, Head, Link } from '@inertiajs/vue3';
import { reactive, ref } from 'vue';
import InputError from '@/components/InputError.vue';
import { dashboard } from '@/routes';
import { index as usersIndex, update } from '@/routes/users';

type RoleOption = {
    value: number;
    label: string;
    slug: string;
};

type EditingUser = {
    id: number;
    name: string;
    email: string;
    phone: string | null;
    user_profile_id: number;
    is_partner: boolean;
    inactivated_at: string | null;
    inactive: boolean;
};

const props = defineProps<{
    editingUser: EditingUser;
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
                title: 'Editar usuário',
                href: '#',
            },
        ],
    },
});

const form = reactive({
    name: props.editingUser.name,
    email: props.editingUser.email,
    phone: props.editingUser.phone ?? '',
    user_profile_id: props.editingUser.user_profile_id,
});

const isPartner = ref(props.editingUser.is_partner);
const isInactive = ref(props.editingUser.inactive);
const inactivatedAt = ref(props.editingUser.inactivated_at ?? '');

function onInactiveChange(event: Event) {
    const checked = (event.target as HTMLInputElement).checked;
    isInactive.value = checked;

    if (checked && !inactivatedAt.value) {
        const now = new Date();
        const pad = (n: number) => String(n).padStart(2, '0');
        inactivatedAt.value = `${now.getFullYear()}-${pad(now.getMonth() + 1)}-${pad(now.getDate())}T${pad(now.getHours())}:${pad(now.getMinutes())}`;
    }
}
</script>

<template>
    <Head title="Editar usuário" />

    <div
        class="asf-edit-user mx-auto flex w-full max-w-xl flex-1 flex-col gap-6 p-4 md:p-6"
    >
        <div>
            <p class="mb-2 text-xs font-bold tracking-[0.22em] text-[#8B6B3D]">
                USUÁRIOS
            </p>
            <h1
                class="m-0 font-[family-name:var(--font-asf-display,Newsreader,serif)] text-[clamp(28px,3vw,36px)] font-medium text-[#16140F]"
            >
                Editar usuário
            </h1>
            <p class="mt-3 mb-0 text-[15px] leading-relaxed text-[#6B6455]">
                Atualize os dados de acesso. O e-mail e a inativação só podem
                ser alterados por administrador ou desenvolvedor.
            </p>
        </div>

        <Form
            v-bind="update.form(editingUser.id)"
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
                        autocomplete="name"
                        name="name"
                        v-model="form.name"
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
                        autocomplete="email"
                        name="email"
                        v-model="form.email"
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
                        autocomplete="tel"
                        name="phone"
                        v-model="form.phone"
                        placeholder="(61) 98277-7896"
                        class="w-full rounded-xl border border-[#16140F]/15 bg-white px-[18px] py-[14px] text-[15px] text-[#16140F] outline-none focus:border-[#A9834C]"
                    />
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
                        v-model="form.user_profile_id"
                        class="w-full rounded-xl border border-[#16140F]/15 bg-white px-[18px] py-[14px] text-[15px] text-[#16140F] outline-none focus:border-[#A9834C]"
                    >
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
                            @change="
                                isPartner = ($event.target as HTMLInputElement).checked
                            "
                        />
                        <span>
                            <span class="block text-xs font-bold tracking-[0.12em] text-[#6B6455]">
                                Sócio
                            </span>
                            <span class="mt-1 block text-[13px] text-[#6B6455]">
                                Exibe esta pessoa na seção de sócios do site.
                            </span>
                        </span>
                    </label>
                    <input type="hidden" name="is_partner" :value="isPartner ? '1' : '0'" />
                    <InputError :message="errors.is_partner" class="mt-2" />
                </div>

                <div
                    class="rounded-xl border border-[#16140F]/10 bg-white px-[18px] py-[16px]"
                >
                    <label class="flex items-start gap-3 text-[#16140F]">
                        <input
                            type="checkbox"
                            class="mt-1 size-4 accent-[#A9834C]"
                            :checked="isInactive"
                            @change="onInactiveChange"
                        />
                        <span>
                            <span class="block text-xs font-bold tracking-[0.12em] text-[#6B6455]">
                                Inativar usuário
                            </span>
                            <span class="mt-1 block text-[13px] text-[#6B6455]">
                                Contas inativadas não conseguem entrar no sistema.
                            </span>
                        </span>
                    </label>
                    <input type="hidden" name="inactive" :value="isInactive ? '1' : '0'" />

                    <label
                        class="mt-4 mb-2 block text-xs font-bold tracking-[0.12em] text-[#6B6455]"
                        for="inactivated_at"
                    >
                        Data da inativação
                    </label>
                    <input
                        id="inactivated_at"
                        type="datetime-local"
                        name="inactivated_at"
                        :value="inactivatedAt"
                        :disabled="!isInactive"
                        :required="isInactive"
                        class="w-full rounded-xl border border-[#16140F]/15 bg-white px-[18px] py-[14px] text-[15px] text-[#16140F] outline-none focus:border-[#A9834C] disabled:opacity-60"
                        @input="
                            inactivatedAt = ($event.target as HTMLInputElement).value
                        "
                    />
                    <InputError :message="errors.inactive" class="mt-2" />
                    <InputError :message="errors.inactivated_at" class="mt-2" />
                </div>

                <div class="mt-2 flex flex-wrap gap-3">
                    <button
                        type="submit"
                        class="asf-btn-dark cursor-pointer rounded-full border-0 bg-[#16140F] px-6 py-3.5 text-[14px] font-bold text-white disabled:cursor-not-allowed disabled:opacity-60"
                        :disabled="processing"
                    >
                        {{ processing ? 'Salvando...' : 'Salvar alterações' }}
                    </button>
                    <Link
                        :href="usersIndex()"
                        class="inline-flex items-center rounded-full border border-[#16140F]/20 px-6 py-3.5 text-[14px] font-bold text-[#16140F] no-underline"
                    >
                        Voltar
                    </Link>
                </div>
            </div>
        </Form>
    </div>
</template>

<style scoped>
.asf-edit-user {
    font-family: 'Manrope', system-ui, sans-serif;
}

.asf-edit-user .asf-btn-dark {
    color: #ffffff !important;
}
</style>
