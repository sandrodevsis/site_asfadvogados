<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { computed } from 'vue';
import { dashboard } from '@/routes';

type SummaryCard = {
    label: string;
    value: string;
    hint: string;
};

type DailyPoint = {
    date: string;
    label: string;
    count: number;
};

type LoggedInUser = {
    id: number;
    name: string;
    email: string;
    role_label: string;
    last_activity_at: string;
    last_activity_label: string;
};

const props = defineProps<{
    summary: SummaryCard[];
    visits: DailyPoint[];
    logins: DailyPoint[];
    logged_in_users: LoggedInUser[];
    session_lifetime_minutes: number;
}>();

const maxVisits = computed(() => Math.max(1, ...props.visits.map((item) => item.count)));
const maxLogins = computed(() => Math.max(1, ...props.logins.map((item) => item.count)));

const recentVisits = computed(() => [...props.visits].reverse());
const recentLogins = computed(() => [...props.logins].reverse());

function barHeight(count: number, max: number): string {
    return `${Math.max(4, Math.round((count / max) * 100))}%`;
}
</script>

<template>
    <Head title="Métricas do site" />

    <div class="mb-6">
        <Link
            :href="dashboard()"
            class="inline-flex items-center rounded-full border border-[#16140F]/22 bg-transparent px-[22px] py-3 text-[13px] font-bold text-[#16140F] no-underline"
        >
            ← Voltar
        </Link>
    </div>

    <div class="mb-8 grid grid-cols-[repeat(auto-fit,minmax(200px,1fr))] gap-5">
        <article
            v-for="card in summary"
            :key="card.label"
            class="rounded-2xl border border-[#16140F]/10 bg-[#FBF8F2] p-6"
        >
            <p class="mb-3 text-[11px] font-bold tracking-[0.14em] text-[#8B6B3D]">
                {{ card.label }}
            </p>
            <p class="mb-1.5 font-[family-name:var(--font-asf-display)] text-[36px] font-semibold">
                {{ card.value }}
            </p>
            <p class="m-0 text-xs text-[#6B6455]">{{ card.hint }}</p>
        </article>
    </div>

    <div class="mb-8 grid grid-cols-1 gap-5 xl:grid-cols-2">
        <article class="rounded-2xl border border-[#16140F]/10 bg-[#FBF8F2] p-7">
            <h2 class="m-0 mb-1.5 font-[family-name:var(--font-asf-display)] text-xl font-semibold">
                Visitas à página inicial
            </h2>
            <p class="m-0 mb-6 text-sm text-[#6B6455]">Últimos 30 dias</p>
            <div class="flex h-40 items-end gap-1 overflow-x-auto pb-2">
                <div
                    v-for="point in visits"
                    :key="`visit-${point.date}`"
                    class="flex min-w-[10px] flex-1 flex-col items-center justify-end gap-1"
                    :title="`${point.label}: ${point.count}`"
                >
                    <span
                        class="w-full rounded-t bg-[#A9834C]"
                        :style="{ height: barHeight(point.count, maxVisits) }"
                    />
                </div>
            </div>
            <div class="mt-5 max-h-64 overflow-auto">
                <div
                    v-for="point in recentVisits"
                    :key="`visit-row-${point.date}`"
                    class="flex items-center justify-between border-b border-[#16140F]/7 py-2.5 text-sm last:border-0"
                >
                    <span class="text-[#6B6455]">{{ point.label }}</span>
                    <span class="font-bold text-[#16140F]">{{ point.count }}</span>
                </div>
            </div>
        </article>

        <article class="rounded-2xl border border-[#16140F]/10 bg-[#FBF8F2] p-7">
            <h2 class="m-0 mb-1.5 font-[family-name:var(--font-asf-display)] text-xl font-semibold">
                Logins no painel
            </h2>
            <p class="m-0 mb-6 text-sm text-[#6B6455]">Últimos 30 dias</p>
            <div class="flex h-40 items-end gap-1 overflow-x-auto pb-2">
                <div
                    v-for="point in logins"
                    :key="`login-${point.date}`"
                    class="flex min-w-[10px] flex-1 flex-col items-center justify-end gap-1"
                    :title="`${point.label}: ${point.count}`"
                >
                    <span
                        class="w-full rounded-t bg-[#16140F]"
                        :style="{ height: barHeight(point.count, maxLogins) }"
                    />
                </div>
            </div>
            <div class="mt-5 max-h-64 overflow-auto">
                <div
                    v-for="point in recentLogins"
                    :key="`login-row-${point.date}`"
                    class="flex items-center justify-between border-b border-[#16140F]/7 py-2.5 text-sm last:border-0"
                >
                    <span class="text-[#6B6455]">{{ point.label }}</span>
                    <span class="font-bold text-[#16140F]">{{ point.count }}</span>
                </div>
            </div>
        </article>
    </div>

    <article class="rounded-2xl border border-[#16140F]/10 bg-[#FBF8F2] p-7">
        <div class="mb-5 flex flex-wrap items-end justify-between gap-3">
            <div>
                <h2 class="m-0 mb-1.5 font-[family-name:var(--font-asf-display)] text-xl font-semibold">
                    Usuários logados agora
                </h2>
                <p class="m-0 text-sm text-[#6B6455]">
                    Sessões ativas nos últimos {{ session_lifetime_minutes }} minutos
                </p>
            </div>
            <span class="text-[13px] font-bold text-[#8B6B3D]">
                {{ logged_in_users.length }}
                {{ logged_in_users.length === 1 ? 'usuário' : 'usuários' }}
            </span>
        </div>

        <div
            v-if="logged_in_users.length === 0"
            class="rounded-[10px] border border-[#16140F]/10 bg-[#F5EFE3] px-4 py-[18px] text-sm text-[#6B6455]"
        >
            Nenhum usuário com sessão ativa no momento.
        </div>

        <div v-else class="flex flex-col">
            <div
                v-for="user in logged_in_users"
                :key="user.id"
                class="flex flex-wrap items-center gap-4 border-b border-[#16140F]/7 py-[16px] last:border-0"
            >
                <span class="flex min-w-[200px] flex-1 flex-col leading-snug">
                    <span class="text-[15px] font-bold">{{ user.name }}</span>
                    <span class="text-xs text-[#6B6455]">{{ user.email }}</span>
                </span>
                <span class="text-[13px] text-[#6B6455]">{{ user.role_label }}</span>
                <span class="text-xs text-[#8B6B3D]">ativo {{ user.last_activity_label }}</span>
            </div>
        </div>
    </article>
</template>
