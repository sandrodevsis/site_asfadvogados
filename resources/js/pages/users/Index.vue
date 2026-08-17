<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { dashboard } from '@/routes';
import {
    edit as editUser,
    index as usersIndex,
    register as registerUser,
} from '@/routes/users';

type ListedUser = {
    id: number;
    name: string;
    email: string;
    phone: string | null;
    role_label: string;
    is_partner: boolean;
    inactivated_at: string | null;
};

defineProps<{
    users: ListedUser[];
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
        ],
    },
});

function formatDate(value: string | null): string {
    if (!value) {
        return '—';
    }

    return new Date(value).toLocaleString('pt-BR');
}
</script>

<template>
    <Head title="Usuários" />

    <div class="asf-users mx-auto flex w-full max-w-5xl flex-1 flex-col gap-6 p-4 md:p-6">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div>
                <p class="mb-2 text-xs font-bold tracking-[0.22em] text-[#8B6B3D]">
                    USUÁRIOS
                </p>
                <h1
                    class="m-0 font-[family-name:var(--font-asf-display,Newsreader,serif)] text-[clamp(28px,3vw,36px)] font-medium text-[#16140F]"
                >
                    Gestão de acessos
                </h1>
                <p class="mt-3 mb-0 text-[15px] leading-relaxed text-[#6B6455]">
                    Edite dados, e-mail e inative usuários. Somente
                    administradores e desenvolvedores têm este acesso.
                </p>
            </div>
            <Link
                :href="registerUser()"
                class="asf-btn-dark inline-flex items-center rounded-full bg-[#16140F] px-6 py-3.5 text-[14px] font-bold text-white no-underline"
            >
                Cadastrar usuário
            </Link>
        </div>

        <div
            class="overflow-hidden rounded-[20px] border border-[#16140F]/10 bg-[#FBF8F2]"
        >
            <div class="overflow-x-auto">
                <table class="w-full min-w-[720px] border-collapse text-left text-sm">
                    <thead>
                        <tr class="border-b border-[#16140F]/10 text-xs tracking-[0.08em] text-[#6B6455]">
                            <th class="px-5 py-4 font-bold">Nome</th>
                            <th class="px-5 py-4 font-bold">E-mail</th>
                            <th class="px-5 py-4 font-bold">Perfil</th>
                            <th class="px-5 py-4 font-bold">Sócio</th>
                            <th class="px-5 py-4 font-bold">Status</th>
                            <th class="px-5 py-4 font-bold">Inativação</th>
                            <th class="px-5 py-4 font-bold"></th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr
                            v-for="item in users"
                            :key="item.id"
                            class="border-b border-[#16140F]/8 text-[#16140F] last:border-0"
                        >
                            <td class="px-5 py-4 font-medium">{{ item.name }}</td>
                            <td class="px-5 py-4">{{ item.email }}</td>
                            <td class="px-5 py-4">{{ item.role_label }}</td>
                            <td class="px-5 py-4">
                                <span
                                    v-if="item.is_partner"
                                    class="rounded-full bg-[#A9834C]/16 px-3 py-1 text-xs font-bold text-[#8B6B3D]"
                                >
                                    Sócio
                                </span>
                                <span v-else class="text-[#6B6455]">—</span>
                            </td>
                            <td class="px-5 py-4">
                                <span
                                    class="rounded-full px-3 py-1 text-xs font-bold"
                                    :class="
                                        item.inactivated_at
                                            ? 'bg-[#16140F]/8 text-[#6B6455]'
                                            : 'bg-[#A9834C]/16 text-[#8B6B3D]'
                                    "
                                >
                                    {{ item.inactivated_at ? 'Inativo' : 'Ativo' }}
                                </span>
                            </td>
                            <td class="px-5 py-4 text-[#6B6455]">
                                {{ formatDate(item.inactivated_at) }}
                            </td>
                            <td class="px-5 py-4 text-right">
                                <Link
                                    :href="editUser(item.id)"
                                    class="text-[13px] font-bold text-[#8B6B3D] no-underline"
                                >
                                    Editar
                                </Link>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</template>

<style scoped>
.asf-users {
    font-family: 'Manrope', system-ui, sans-serif;
}

.asf-users .asf-btn-dark {
    color: #ffffff !important;
}
</style>
