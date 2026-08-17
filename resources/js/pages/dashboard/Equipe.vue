<script setup lang="ts">
import { Head, usePage } from '@inertiajs/vue3';
import { computed, ref } from 'vue';
import { teamSectionFromUrl } from '@/data/teamNav';

type Task = {
    text: string;
    meta: string;
    priority: 'Urgente' | 'Alta' | 'Normal';
    done: boolean;
};

const page = usePage();
const section = computed(() => teamSectionFromUrl(page.url));

const tasks = ref<Task[]>([
    {
        text: 'Protocolar recurso administrativo — cliente Ana Paula',
        meta: 'Concursos · vence hoje',
        priority: 'Urgente',
        done: false,
    },
    {
        text: 'Revisar manifestação do PAD — cliente Carla Menezes',
        meta: 'Servidores · vence amanhã',
        priority: 'Alta',
        done: false,
    },
    {
        text: 'Retornar contato de Marcos Vinícius',
        meta: 'Direito Empresarial · recebido há 5h',
        priority: 'Alta',
        done: false,
    },
    {
        text: 'Atualizar planilha de prazos da semana',
        meta: 'Controladoria Jurídica',
        priority: 'Normal',
        done: true,
    },
    {
        text: 'Enviar documentos assinados para o cliente Rodrigo Alves',
        meta: 'Concursos',
        priority: 'Normal',
        done: true,
    },
]);

const pendingTasks = computed(() => tasks.value.filter((task) => !task.done).length);

const stats = computed(() => [
    { label: 'TAREFAS DE HOJE', value: String(pendingTasks.value), hint: 'pendentes' },
    { label: 'PRAZOS NA SEMANA', value: '4', hint: '1 vence hoje' },
    { label: 'PROCESSOS ATIVOS', value: '4', hint: 'sob minha responsabilidade' },
    { label: 'ATENDIMENTOS ABERTOS', value: '4', hint: '2 aguardando resposta' },
]);

const agenda = [
    { day: '12', month: 'AGO', title: 'Prazo final — recurso TAF (Ana Paula)', meta: 'Concursos · protocolo até 18h' },
    { day: '13', month: 'AGO', title: 'Manifestação da comissão do PAD', meta: 'Servidores · Carla Menezes' },
    { day: '14', month: 'AGO', title: 'Reunião de alinhamento do time', meta: '9h · sala de reuniões' },
    { day: '19', month: 'AGO', title: 'Prazo — recurso prova discursiva', meta: 'Concursos · Rodrigo Alves' },
];

const cases = [
    {
        client: 'Ana Paula Ribeiro',
        title: 'Reversão de eliminação no TAF',
        number: '0801234-56.2026',
        area: 'Concursos',
        deadline: '12/08/2026',
        status: 'Em andamento',
        statusTone: 'ok' as const,
    },
    {
        client: 'Rodrigo Alves',
        title: 'Recurso — prova discursiva',
        number: '0805566-11.2026',
        area: 'Concursos',
        deadline: '19/08/2026',
        status: 'Em andamento',
        statusTone: 'ok' as const,
    },
    {
        client: 'Carla Menezes',
        title: 'Defesa em PAD',
        number: '0009876-54.2026',
        area: 'Servidores',
        deadline: '13/08/2026',
        status: 'Aguardando prazo',
        statusTone: 'urgent' as const,
    },
    {
        client: 'Marcos Vinícius',
        title: 'Revisão de contrato bancário',
        number: '0803344-88.2026',
        area: 'Empresarial',
        deadline: '25/08/2026',
        status: 'Em análise',
        statusTone: 'ok' as const,
    },
    {
        client: 'Juliana Prado',
        title: 'Reestruturação de passivos',
        number: '0807722-30.2026',
        area: 'Empresarial',
        deadline: '02/09/2026',
        status: 'Concluído',
        statusTone: 'muted' as const,
    },
];

const clients = [
    {
        name: 'Ana Paula Ribeiro',
        subject: 'Dúvida sobre prazo do recurso',
        when: 'há 1 hora',
        status: 'Novo',
        tone: 'gold' as const,
        initials: 'AP',
    },
    {
        name: 'Marcos Vinícius',
        subject: 'Primeira consulta — dívidas bancárias',
        when: 'há 5 horas',
        status: 'Novo',
        tone: 'gold' as const,
        initials: 'MV',
    },
    {
        name: 'Carla Menezes',
        subject: 'Envio de documentos do PAD',
        when: 'ontem',
        status: 'Em atendimento',
        tone: 'ok' as const,
        initials: 'CM',
    },
    {
        name: 'Rodrigo Alves',
        subject: 'Retorno sobre andamento do processo',
        when: 'há 2 dias',
        status: 'Em atendimento',
        tone: 'ok' as const,
        initials: 'RA',
    },
    {
        name: 'Juliana Prado',
        subject: 'Assinatura de procuração',
        when: 'há 4 dias',
        status: 'Concluído',
        tone: 'muted' as const,
        initials: 'JP',
    },
];

const team = [
    { name: 'Silas Adauto', role: 'Sócio-fundador', status: 'Disponível', tone: 'ok' as const, initials: 'SA' },
    { name: 'Nayara França', role: 'Sócia-fundadora', status: 'Em audiência', tone: 'gold' as const, initials: 'NF' },
    { name: 'Bruno Gabriel', role: 'Concursos', status: 'Disponível', tone: 'ok' as const, initials: 'BG' },
    { name: 'Thaís Santos', role: 'Marketing', status: 'Disponível', tone: 'ok' as const, initials: 'TS' },
    { name: 'Vitória', role: 'Controladoria Jurídica', status: 'Disponível', tone: 'ok' as const, initials: 'V' },
    { name: 'Rebeca', role: 'Marketing', status: 'Ausente', tone: 'muted' as const, initials: 'R' },
];

function badgeClass(tone: 'urgent' | 'gold' | 'ok' | 'muted') {
    if (tone === 'urgent') {
        return 'border-[#9E4A3C]/32 bg-[#9E4A3C]/14 text-[#8C4234]';
    }

    if (tone === 'gold') {
        return 'border-[#A9834C]/35 bg-[#A9834C]/14 text-[#7A5A28]';
    }

    if (tone === 'ok') {
        return 'border-[#4A7C59]/30 bg-[#4A7C59]/14 text-[#3D6B4C]';
    }

    return 'border-[#16140F]/14 bg-[#16140F]/6 text-[#6B6455]';
}

function priorityTone(priority: Task['priority']) {
    if (priority === 'Urgente') {
        return 'urgent' as const;
    }

    if (priority === 'Alta') {
        return 'gold' as const;
    }

    return 'muted' as const;
}

function toggleTask(index: number) {
    const task = tasks.value[index];

    if (!task) {
        return;
    }

    task.done = !task.done;
}
</script>

<template>
    <Head title="Painel da equipe" />

    <div v-if="section === 'today'">
        <div class="mb-8 grid grid-cols-[repeat(auto-fit,minmax(200px,1fr))] gap-5">
            <article
                v-for="stat in stats"
                :key="stat.label"
                class="rounded-2xl border border-[#16140F]/10 bg-[#FBF8F2] p-6"
            >
                <p class="mb-3 text-[11px] font-bold tracking-[0.14em] text-[#8B6B3D]">
                    {{ stat.label }}
                </p>
                <p class="mb-1.5 font-[family-name:var(--font-asf-display)] text-[36px] font-semibold">
                    {{ stat.value }}
                </p>
                <p class="m-0 text-xs text-[#6B6455]">{{ stat.hint }}</p>
            </article>
        </div>
        <div class="grid grid-cols-[repeat(auto-fit,minmax(320px,1fr))] gap-5">
            <article class="rounded-2xl border border-[#16140F]/10 bg-[#FBF8F2] p-7">
                <h2 class="mb-5 font-[family-name:var(--font-asf-display)] text-xl font-semibold">
                    Minhas tarefas de hoje
                </h2>
                <div class="flex flex-col">
                    <label
                        v-for="(task, index) in tasks"
                        :key="task.text"
                        class="flex cursor-pointer items-start gap-3 border-b border-[#16140F]/8 py-3.5 last:border-0"
                    >
                        <input
                            type="checkbox"
                            :checked="task.done"
                            class="mt-0.5 size-[17px] shrink-0 accent-[#A9834C]"
                            @change="toggleTask(index)"
                        />
                        <span class="flex flex-1 flex-col gap-1">
                            <span
                                class="text-sm leading-normal"
                                :class="task.done ? 'text-[#9A9382] line-through' : 'text-[#2A2620]'"
                            >
                                {{ task.text }}
                            </span>
                            <span class="text-xs text-[#6B6455]">{{ task.meta }}</span>
                        </span>
                        <span
                            class="inline-block self-start rounded-full border px-3.5 py-1.5 text-[11px] font-bold tracking-[0.05em] whitespace-nowrap"
                            :class="badgeClass(priorityTone(task.priority))"
                        >
                            {{ task.priority }}
                        </span>
                    </label>
                </div>
            </article>
            <article class="rounded-2xl border border-[#16140F]/10 bg-[#FBF8F2] p-7">
                <h2 class="mb-5 font-[family-name:var(--font-asf-display)] text-xl font-semibold">
                    Agenda da semana
                </h2>
                <div class="flex flex-col gap-4">
                    <div
                        v-for="item in agenda"
                        :key="item.title"
                        class="flex items-start gap-4 border-b border-[#16140F]/8 pb-4 last:border-0 last:pb-0"
                    >
                        <span
                            class="flex shrink-0 flex-col items-center rounded-[10px] border border-[#16140F]/12 bg-[#F5EFE3] px-3 py-2"
                        >
                            <span class="font-[family-name:var(--font-asf-display)] text-[19px] leading-none font-semibold">
                                {{ item.day }}
                            </span>
                            <span class="mt-[3px] text-[10px] tracking-[0.1em] text-[#6B6455]">
                                {{ item.month }}
                            </span>
                        </span>
                        <span class="flex flex-col gap-1">
                            <span class="text-sm leading-[1.45] font-semibold">{{ item.title }}</span>
                            <span class="text-xs text-[#6B6455]">{{ item.meta }}</span>
                        </span>
                    </div>
                </div>
            </article>
        </div>
    </div>

    <article
        v-else-if="section === 'cases'"
        class="overflow-hidden rounded-2xl border border-[#16140F]/10 bg-[#FBF8F2]"
    >
        <div
            class="flex flex-wrap items-center justify-between gap-3.5 border-b border-[#16140F]/10 px-7 py-6"
        >
            <h2 class="m-0 font-[family-name:var(--font-asf-display)] text-xl font-semibold">
                Processos sob minha responsabilidade
            </h2>
            <span class="text-[13px] text-[#6B6455]">{{ cases.length }} processos</span>
        </div>
        <div
            v-for="item in cases"
            :key="item.number"
            class="flex flex-wrap items-center gap-4 border-b border-[#16140F]/7 px-7 py-[18px] last:border-0"
        >
            <span class="flex min-w-[220px] flex-1 flex-col leading-snug">
                <span class="text-[15px] font-bold">{{ item.client }}</span>
                <span class="text-[13px] text-[#6B6455]">{{ item.title }} · {{ item.number }}</span>
            </span>
            <span
                class="inline-block rounded-full border px-3.5 py-1.5 text-[11px] font-bold tracking-[0.05em] whitespace-nowrap"
                :class="badgeClass('gold')"
            >
                {{ item.area }}
            </span>
            <span class="min-w-[120px] text-xs text-[#6B6455]">Prazo: {{ item.deadline }}</span>
            <span
                class="inline-block rounded-full border px-3.5 py-1.5 text-[11px] font-bold tracking-[0.05em] whitespace-nowrap"
                :class="badgeClass(item.statusTone)"
            >
                {{ item.status }}
            </span>
        </div>
    </article>

    <article
        v-else-if="section === 'clients'"
        class="overflow-hidden rounded-2xl border border-[#16140F]/10 bg-[#FBF8F2]"
    >
        <div class="border-b border-[#16140F]/10 px-7 py-6">
            <h2 class="m-0 font-[family-name:var(--font-asf-display)] text-xl font-semibold">
                Atendimentos em aberto
            </h2>
        </div>
        <div
            v-for="client in clients"
            :key="client.name"
            class="flex flex-wrap items-center gap-4 border-b border-[#16140F]/7 px-7 py-[18px] last:border-0"
        >
            <span
                class="flex size-10 shrink-0 items-center justify-center rounded-full bg-[#EFE6D4] font-[family-name:var(--font-asf-display)] text-[15px] font-semibold text-[#8B6B3D]"
            >
                {{ client.initials }}
            </span>
            <span class="flex min-w-[200px] flex-1 flex-col leading-snug">
                <span class="text-[15px] font-bold">{{ client.name }}</span>
                <span class="text-[13px] text-[#6B6455]">{{ client.subject }}</span>
            </span>
            <span class="text-xs text-[#6B6455]">{{ client.when }}</span>
            <span
                class="inline-block rounded-full border px-3.5 py-1.5 text-[11px] font-bold tracking-[0.05em] whitespace-nowrap"
                :class="badgeClass(client.tone)"
            >
                {{ client.status }}
            </span>
        </div>
    </article>

    <div v-else-if="section === 'team'" class="grid grid-cols-[repeat(auto-fit,minmax(240px,1fr))] gap-5">
        <article
            v-for="member in team"
            :key="member.name"
            class="flex flex-col gap-3.5 rounded-2xl border border-[#16140F]/10 bg-[#FBF8F2] p-[26px]"
        >
            <span
                class="flex size-[52px] items-center justify-center rounded-full bg-[#EFE6D4] font-[family-name:var(--font-asf-display)] text-[19px] font-semibold text-[#8B6B3D]"
            >
                {{ member.initials }}
            </span>
            <span class="flex flex-col gap-1">
                <span class="font-[family-name:var(--font-asf-display)] text-[19px] font-semibold">
                    {{ member.name }}
                </span>
                <span class="text-[13px] font-semibold text-[#8B6B3D]">{{ member.role }}</span>
            </span>
            <span
                class="inline-block self-start rounded-full border px-3.5 py-1.5 text-[11px] font-bold tracking-[0.05em] whitespace-nowrap"
                :class="badgeClass(member.tone)"
            >
                {{ member.status }}
            </span>
        </article>
    </div>
</template>
