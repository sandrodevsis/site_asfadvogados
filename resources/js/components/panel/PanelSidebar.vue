<script setup lang="ts">
import { Link, router, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
import {
    DropdownMenu,
    DropdownMenuContent,
    DropdownMenuItem,
    DropdownMenuSeparator,
    DropdownMenuTrigger,
} from '@/components/ui/dropdown-menu';
import PanelNavIcon from '@/components/panel/PanelNavIcon.vue';
import type { PanelIconName } from '@/types/panel';
import { ASF } from '@/data/asf';
import { home, logout } from '@/routes';
import { edit as editProfile } from '@/routes/profile';
import { edit as editSecurity } from '@/routes/security';
import type { RouteDefinition } from '@/wayfinder';

export type PanelSidebarItem = {
    key: string;
    label: string;
    icon: PanelIconName;
    href: RouteDefinition<'get'>;
    countKey?: string;
};

export type PanelSidebarGroup = {
    label: string;
    items: PanelSidebarItem[];
};

const props = defineProps<{
    brandLabel: string;
    groups: PanelSidebarGroup[];
    activeKey: string;
    collapsed: boolean;
    counts?: Record<string, number>;
    userSubtitle?: string;
}>();

const emit = defineEmits<{
    toggle: [];
}>();

const page = usePage();
const user = computed(() => page.props.auth.user);

const initials = computed(() => {
    const parts = (user.value?.name ?? '').trim().split(/\s+/).filter(Boolean);

    return parts
        .slice(0, 2)
        .map((part) => part.charAt(0).toUpperCase())
        .join('');
});

function handleLogout(): void {
    router.flushAll();
}

function itemCount(item: PanelSidebarItem): number {
    if (!item.countKey || props.collapsed) {
        return 0;
    }

    return Number(props.counts?.[item.countKey] ?? 0);
}

function itemClass(key: string): string {
    const active = props.activeKey === key;

    return [
        'flex w-full items-center rounded-[10px] no-underline transition-colors',
        props.collapsed
            ? 'justify-center gap-0 px-0 py-[11px]'
            : 'justify-start gap-3 px-3 py-2.5',
        active
            ? 'border border-[#A9834C]/35 bg-[#F3EADA] font-bold text-[#16140F]'
            : 'border border-transparent font-medium text-[#4A4536]',
    ].join(' ');
}
</script>

<template>
    <aside
        class="sticky top-0 flex h-dvh shrink-0 flex-col border-r border-[#16140F]/10 bg-[#FFFCF6] transition-[width,padding] duration-200"
        :class="collapsed ? 'w-[78px] px-3.5 py-5' : 'w-[272px] px-[18px] py-[22px]'"
    >
        <div
            class="flex items-center gap-2.5 border-b border-[#16140F]/8 pb-[18px]"
            :class="collapsed ? 'flex-col justify-center' : 'justify-between'"
        >
            <Link
                :href="home()"
                class="flex min-w-0 items-center gap-[11px] text-[#16140F] no-underline"
            >
                <img
                    :src="ASF.images.logo"
                    :alt="ASF.name"
                    class="size-[38px] shrink-0 rounded-[9px] object-cover"
                />
                <span
                    v-show="!collapsed"
                    class="flex min-w-0 flex-col leading-[1.2]"
                >
                    <span
                        class="whitespace-nowrap font-[family-name:var(--font-asf-display)] text-[17px] font-semibold tracking-[0.01em]"
                    >
                        ASF ADVOGADOS
                    </span>
                    <span
                        class="whitespace-nowrap text-[9px] font-bold tracking-[0.18em] text-[#9A9382]"
                    >
                        {{ brandLabel }}
                    </span>
                </span>
            </Link>
            <button
                type="button"
                class="flex size-7 shrink-0 cursor-pointer items-center justify-center rounded-lg border border-[#16140F]/14 bg-[#FBF8F2] text-xs leading-none text-[#6B6455]"
                :title="collapsed ? 'Expandir menu' : 'Recolher menu'"
                @click="emit('toggle')"
            >
                {{ collapsed ? '›' : '‹' }}
            </button>
        </div>

        <nav class="flex flex-1 flex-col gap-0.5 overflow-y-auto py-1.5">
            <template v-for="(group, groupIndex) in groups" :key="group.label">
                <p
                    v-show="!collapsed"
                    class="mb-2 px-3 text-[10px] font-bold tracking-[0.16em] text-[#A8A192]"
                    :class="groupIndex === 0 ? 'mt-5' : 'mt-5'"
                >
                    {{ group.label }}
                </p>
                <hr
                    v-show="collapsed"
                    class="mx-1.5 my-3.5 border-0 border-t border-[#16140F]/10"
                    :class="groupIndex === 0 ? 'mt-3.5' : ''"
                />
                <Link
                    v-for="item in group.items"
                    :key="item.key"
                    :href="item.href"
                    :title="item.label"
                    :class="itemClass(item.key)"
                >
                    <PanelNavIcon :name="item.icon" />
                    <span
                        v-show="!collapsed"
                        class="min-w-0 flex-1 truncate text-left text-sm"
                    >
                        {{ item.label }}
                    </span>
                    <span
                        v-show="itemCount(item) > 0"
                        class="shrink-0 text-xs font-semibold text-[#A9834C]"
                    >
                        {{ itemCount(item) }}
                    </span>
                </Link>
            </template>
        </nav>

        <DropdownMenu>
            <DropdownMenuTrigger
                class="mt-auto flex w-full cursor-pointer items-center gap-[11px] border-0 border-t border-[#16140F]/8 bg-transparent pt-4 text-left"
                :class="collapsed ? 'justify-center' : 'justify-start'"
            >
                <span
                    class="flex size-9 shrink-0 items-center justify-center rounded-full bg-[#16140F] font-[family-name:var(--font-asf-display)] text-[15px] font-semibold text-[#F5EFE3]"
                >
                    {{ initials }}
                </span>
                <span
                    v-show="!collapsed"
                    class="flex min-w-0 flex-col leading-[1.3]"
                >
                    <span class="truncate text-[13px] font-bold text-[#16140F]">
                        {{ user?.name }}
                    </span>
                    <span class="truncate text-[11px] text-[#9A9382]">
                        {{ userSubtitle ?? user?.role_label }}
                    </span>
                </span>
            </DropdownMenuTrigger>
            <DropdownMenuContent
                side="top"
                align="start"
                :side-offset="12"
                class="min-w-[220px] rounded-[12px] border border-[#16140F]/10 bg-[#FBF8F2] p-2 text-[#16140F] shadow-lg"
            >
                <div class="px-2 py-2">
                    <p class="m-0 text-[13px] font-bold text-[#16140F]">
                        {{ user?.name }}
                    </p>
                    <p class="m-0 text-[11px] text-[#6B6455]">
                        {{ userSubtitle ?? user?.role_label }}
                    </p>
                </div>
                <DropdownMenuSeparator class="bg-[#16140F]/10" />
                <DropdownMenuItem :as-child="true" class="rounded-[8px] p-0">
                    <Link
                        :href="editProfile()"
                        class="block w-full cursor-pointer px-3 py-2.5 text-[13px] font-semibold text-[#16140F] no-underline"
                    >
                        Perfil
                    </Link>
                </DropdownMenuItem>
                <DropdownMenuItem :as-child="true" class="rounded-[8px] p-0">
                    <Link
                        :href="editSecurity()"
                        class="block w-full cursor-pointer px-3 py-2.5 text-[13px] font-semibold text-[#16140F] no-underline"
                    >
                        Segurança
                    </Link>
                </DropdownMenuItem>
                <DropdownMenuSeparator class="bg-[#16140F]/10" />
                <DropdownMenuItem :as-child="true" class="rounded-[8px] p-0">
                    <Link
                        :href="logout()"
                        as="button"
                        class="block w-full cursor-pointer px-3 py-2.5 text-left text-[13px] font-semibold text-[#16140F]"
                        @click="handleLogout"
                    >
                        Sair
                    </Link>
                </DropdownMenuItem>
            </DropdownMenuContent>
        </DropdownMenu>
    </aside>
</template>
