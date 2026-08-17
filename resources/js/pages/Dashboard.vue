<script setup lang="ts">
import { Head, Link, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
import { adminSectionFromUrl } from '@/data/adminNav';
import { ASF } from '@/data/asf';
import { edit as editProfile } from '@/routes/profile';
import { site as siteSettings } from '@/routes/settings';
import { edit as editUser, register as registerUser } from '@/routes/users';

type ListedUser = {
    id: number;
    name: string;
    email: string;
    role_label: string;
    inactivated_at: string | null;
    initials: string;
};

type DashboardStat = {
    label: string;
    value: string;
    hint: string;
    href?: string;
};

const props = defineProps<{
    users: ListedUser[];
    stats: DashboardStat[];
}>();

const page = usePage();
const section = computed(() => adminSectionFromUrl(page.url));

const activity = [
    { text: 'Nayara França publicou o artigo "Recurso administrativo".', when: 'há 2 horas' },
    { text: 'Novo contato recebido pela área de Direito Empresarial.', when: 'há 5 horas' },
    { text: 'Permissão de Bruno Gabriel alterada para Equipe.', when: 'ontem' },
    { text: 'Foto da equipe atualizada na página inicial.', when: 'há 2 dias' },
];

const health = [
    { label: 'Site no ar', status: 'Operacional', tone: 'ok' },
    { label: 'Formulários de contato', status: 'Operacional', tone: 'ok' },
    { label: 'Integração WhatsApp', status: 'Operacional', tone: 'ok' },
    { label: 'Agendamento de consulta', status: 'Em breve', tone: 'warn' },
];

const leads = [
    { name: 'Ana Paula Ribeiro', area: 'Concursos', channel: 'WhatsApp', when: 'há 1 hora', status: 'Novo', tone: 'warn' },
    { name: 'Marcos Vinícius', area: 'Direito Empresarial', channel: 'WhatsApp', when: 'há 5 horas', status: 'Novo', tone: 'warn' },
    { name: 'Carla Menezes', area: 'Servidores Públicos', channel: 'Formulário', when: 'ontem', status: 'Em atendimento', tone: 'ok' },
    { name: 'Rodrigo Alves', area: 'Concursos', channel: 'WhatsApp', when: 'há 2 dias', status: 'Em atendimento', tone: 'ok' },
    { name: 'Juliana Prado', area: 'Direito Empresarial', channel: 'Formulário', when: 'há 4 dias', status: 'Concluído', tone: 'muted' },
];

function badgeClass(tone: string) {
    if (tone === 'ok') {
        return 'border-[#4A7C59]/30 bg-[#4A7C59]/14 text-[#3D6B4C]';
    }

    if (tone === 'warn') {
        return 'border-[#A9834C]/38 bg-[#A9834C]/16 text-[#7A5A28]';
    }

    return 'border-[#16140F]/14 bg-[#16140F]/6 text-[#6B6455]';
}
</script>

<template>
    <Head title="Painel admin" />

    <div v-if="section === 'overview'">
        <div class="mb-8 grid grid-cols-[repeat(auto-fit,minmax(200px,1fr))] gap-5">
            <component
                :is="stat.href ? Link : 'article'"
                v-for="stat in props.stats"
                :key="stat.label"
                :href="stat.href"
                class="rounded-2xl border border-[#16140F]/10 bg-[#FBF8F2] p-6 text-[#16140F] no-underline"
                :class="stat.href ? 'cursor-pointer transition-colors hover:border-[#A9834C]/55 hover:bg-[#F8F3EA]' : ''"
            >
                <p class="mb-3 text-[11px] font-bold tracking-[0.14em] text-[#8B6B3D]">
                    {{ stat.label }}
                </p>
                <p class="mb-1.5 font-[family-name:var(--font-asf-display)] text-[36px] font-semibold">
                    {{ stat.value }}
                </p>
                <p class="m-0 text-xs text-[#6B6455]">
                    {{ stat.hint }}
                    <span v-if="stat.href" class="ml-1 font-bold text-[#8B6B3D]">Ver detalhes →</span>
                </p>
            </component>
        </div>
        <div class="grid grid-cols-[repeat(auto-fit,minmax(320px,1fr))] gap-5">
            <article class="rounded-2xl border border-[#16140F]/10 bg-[#FBF8F2] p-7">
                <h2 class="mb-5 font-[family-name:var(--font-asf-display)] text-xl font-semibold">
                    Atividade recente
                </h2>
                <div class="flex flex-col gap-4">
                    <div
                        v-for="item in activity"
                        :key="item.text"
                        class="flex items-start gap-3.5"
                    >
                        <span class="mt-[7px] size-2 shrink-0 rounded-full bg-[#A9834C]" />
                        <span class="flex flex-col gap-[3px]">
                            <span class="text-sm leading-normal text-[#2A2620]">{{ item.text }}</span>
                            <span class="text-xs text-[#6B6455]">{{ item.when }}</span>
                        </span>
                    </div>
                </div>
            </article>
            <article class="rounded-2xl border border-[#16140F]/10 bg-[#FBF8F2] p-7">
                <h2 class="mb-5 font-[family-name:var(--font-asf-display)] text-xl font-semibold">
                    Status do site
                </h2>
                <div class="flex flex-col gap-3.5">
                    <div
                        v-for="item in health"
                        :key="item.label"
                        class="flex items-center justify-between gap-4 border-b border-[#16140F]/8 pb-3.5 last:border-0 last:pb-0"
                    >
                        <span class="text-sm text-[#2A2620]">{{ item.label }}</span>
                        <span
                            class="rounded-full border px-3.5 py-1.5 text-xs font-bold whitespace-nowrap"
                            :class="badgeClass(item.tone)"
                        >
                            {{ item.status }}
                        </span>
                    </div>
                </div>
            </article>
        </div>
    </div>

    <div v-else-if="section === 'users'">
        <article class="mb-6 rounded-2xl border border-[#16140F]/10 bg-[#FBF8F2] p-7">
            <h2 class="mb-1.5 font-[family-name:var(--font-asf-display)] text-xl font-semibold">
                Conceder acesso
            </h2>
            <p class="mb-[22px] text-sm text-[#6B6455]">
                Envie um convite e defina o nível de permissão do novo usuário.
            </p>
            <form
                class="grid grid-cols-[repeat(auto-fit,minmax(200px,1fr))] items-end gap-4"
                @submit.prevent
            >
                <label class="flex flex-col gap-2">
                    <span class="text-[11px] font-bold tracking-[0.12em] text-[#8B6B3D]">NOME</span>
                    <input
                        type="text"
                        name="name"
                        placeholder="Nome completo"
                        class="rounded-[10px] border border-[#16140F]/18 bg-[#F5EFE3] px-4 py-[13px] text-sm text-[#16140F] outline-none"
                    />
                </label>
                <label class="flex flex-col gap-2">
                    <span class="text-[11px] font-bold tracking-[0.12em] text-[#8B6B3D]">E-MAIL</span>
                    <input
                        type="email"
                        name="email"
                        placeholder="nome@asfadvogados.com"
                        class="rounded-[10px] border border-[#16140F]/18 bg-[#F5EFE3] px-4 py-[13px] text-sm text-[#16140F] outline-none"
                    />
                </label>
                <label class="flex flex-col gap-2">
                    <span class="text-[11px] font-bold tracking-[0.12em] text-[#8B6B3D]">PERMISSÃO</span>
                    <select
                        name="role"
                        class="rounded-[10px] border border-[#16140F]/18 bg-[#F5EFE3] px-4 py-[13px] text-sm text-[#16140F] outline-none"
                    >
                        <option>Administrador</option>
                        <option>Desenvolvedor</option>
                        <option>Equipe</option>
                        <option>Cliente</option>
                    </select>
                </label>
                <Link
                    :href="registerUser()"
                    class="asf-btn-dark inline-flex items-center justify-center rounded-full bg-[#16140F] px-6 py-3.5 text-center text-sm font-bold text-[#F5EFE3] no-underline"
                >
                    Enviar convite
                </Link>
            </form>
        </article>

        <article class="overflow-hidden rounded-2xl border border-[#16140F]/10 bg-[#FBF8F2]">
            <div class="border-b border-[#16140F]/10 px-7 py-6">
                <h2 class="m-0 font-[family-name:var(--font-asf-display)] text-xl font-semibold">
                    Usuários e permissões
                </h2>
            </div>
            <div
                v-for="item in users"
                :key="item.id"
                class="flex flex-wrap items-center gap-4 border-b border-[#16140F]/7 px-7 py-[18px] last:border-0"
            >
                <span
                    class="flex size-10 shrink-0 items-center justify-center rounded-full bg-[#EFE6D4] font-[family-name:var(--font-asf-display)] text-[15px] font-semibold text-[#8B6B3D]"
                >
                    {{ item.initials }}
                </span>
                <span class="flex min-w-[180px] flex-1 flex-col leading-snug">
                    <span class="text-[15px] font-bold">{{ item.name }}</span>
                    <span class="text-[13px] text-[#6B6455]">{{ item.email }}</span>
                </span>
                <span
                    class="rounded-full border border-[#16140F]/18 bg-[#F5EFE3] px-3.5 py-2 text-[13px] font-semibold"
                >
                    {{ item.role_label }}
                </span>
                <span
                    class="rounded-full border px-[18px] py-2 text-xs font-bold"
                    :class="
                        item.inactivated_at
                            ? 'border-[#16140F]/16 bg-[#16140F]/6 text-[#6B6455]'
                            : 'border-[#4A7C59]/30 bg-[#4A7C59]/14 text-[#3D6B4C]'
                    "
                >
                    {{ item.inactivated_at ? 'Inativo' : 'Ativo' }}
                </span>
                <Link
                    :href="editUser(item.id)"
                    class="text-[13px] font-bold text-[#8B6B3D] no-underline"
                >
                    Editar
                </Link>
            </div>
        </article>
    </div>

    <div v-else-if="section === 'leads'">
        <article class="overflow-hidden rounded-2xl border border-[#16140F]/10 bg-[#FBF8F2]">
            <div class="border-b border-[#16140F]/10 px-7 py-6">
                <h2 class="m-0 font-[family-name:var(--font-asf-display)] text-xl font-semibold">
                    Contatos recebidos pelo site
                </h2>
            </div>
            <div
                v-for="lead in leads"
                :key="lead.name + lead.when"
                class="flex flex-wrap items-center gap-4 border-b border-[#16140F]/7 px-7 py-[18px] last:border-0"
            >
                <span class="flex min-w-[200px] flex-1 flex-col leading-snug">
                    <span class="text-[15px] font-bold">{{ lead.name }}</span>
                    <span class="text-[13px] text-[#6B6455]">{{ lead.area }} · {{ lead.channel }}</span>
                </span>
                <span class="text-xs text-[#6B6455]">{{ lead.when }}</span>
                <span
                    class="rounded-full border px-3.5 py-1.5 text-xs font-bold"
                    :class="badgeClass(lead.tone)"
                >
                    {{ lead.status }}
                </span>
            </div>
        </article>
    </div>

    <div v-else class="grid grid-cols-[repeat(auto-fit,minmax(320px,1fr))] gap-5">
        <article class="rounded-2xl border border-[#16140F]/10 bg-[#FBF8F2] p-7">
            <h2 class="mb-5 font-[family-name:var(--font-asf-display)] text-xl font-semibold">
                Modo manutenção
            </h2>
            <p class="mb-5 text-sm leading-relaxed text-[#6B6455]">
                Ative ou desative a página de manutenção nas configurações do site.
            </p>
            <div class="flex flex-wrap gap-3">
                <Link
                    :href="siteSettings()"
                    class="asf-btn-dark rounded-full bg-[#16140F] px-[26px] py-3.5 text-sm font-bold text-[#F5EFE3] no-underline"
                >
                    Abrir configurações
                </Link>
                <Link
                    href="/manutencao"
                    target="_blank"
                    rel="noopener"
                    class="inline-flex items-center rounded-full border border-[#16140F]/18 px-5 py-3.5 text-[13px] font-bold text-[#16140F] no-underline"
                >
                    Ver página
                </Link>
            </div>
        </article>

        <article class="rounded-2xl border border-[#16140F]/10 bg-[#FBF8F2] p-7">
            <h2 class="mb-5 font-[family-name:var(--font-asf-display)] text-xl font-semibold">
                Contato exibido no site
            </h2>
            <div class="flex flex-col gap-4">
                <label class="flex flex-col gap-2">
                    <span class="text-[11px] font-bold tracking-[0.12em] text-[#8B6B3D]">
                        WHATSAPP
                    </span>
                    <input
                        type="text"
                        :value="ASF.whatsappDisplay"
                        readonly
                        class="rounded-[10px] border border-[#16140F]/18 bg-[#F5EFE3] px-4 py-[13px] text-sm text-[#16140F] outline-none"
                    />
                </label>
                <label class="flex flex-col gap-2">
                    <span class="text-[11px] font-bold tracking-[0.12em] text-[#8B6B3D]">
                        ENDEREÇO
                    </span>
                    <input
                        type="text"
                        :value="ASF.addressLines.join(' — ')"
                        readonly
                        class="rounded-[10px] border border-[#16140F]/18 bg-[#F5EFE3] px-4 py-[13px] text-sm text-[#16140F] outline-none"
                    />
                </label>
                <Link
                    :href="editProfile()"
                    class="asf-btn-dark self-start rounded-full bg-[#16140F] px-6 py-3 text-[13px] font-bold text-[#F5EFE3] no-underline"
                >
                    Ir para perfil
                </Link>
            </div>
        </article>
    </div>
</template>
