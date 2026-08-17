<script setup lang="ts">
import { Link, usePage } from '@inertiajs/vue3';
import {
    ExternalLink,
    LayoutGrid,
    MessageCircle,
    Settings,
    Users,
} from '@lucide/vue';
import { computed } from 'vue';
import AppLogo from '@/components/AppLogo.vue';
import NavFooter from '@/components/NavFooter.vue';
import NavMain from '@/components/NavMain.vue';
import NavUser from '@/components/NavUser.vue';
import {
    Sidebar,
    SidebarContent,
    SidebarFooter,
    SidebarHeader,
    SidebarMenu,
    SidebarMenuButton,
    SidebarMenuItem,
} from '@/components/ui/sidebar';
import { defaultWhatsappMessage, whatsappLink } from '@/data/asf';
import { dashboard, home } from '@/routes';
import { edit as editProfile } from '@/routes/profile';
import { index as usersIndex } from '@/routes/users';
import type { NavItem, UserRole } from '@/types';

const page = usePage();

const role = computed(() => page.props.auth.user?.role as UserRole | undefined);
const canManageUsers = computed(
    () => role.value === 'administrador' || role.value === 'desenvolvedor',
);
const isClient = computed(() => role.value === 'cliente');

const mainNavItems = computed<NavItem[]>(() => {
    const items: NavItem[] = [];

    if (canManageUsers.value) {
        items.push({
            title: 'Visão geral',
            href: dashboard(),
            icon: LayoutGrid,
        });
        items.push({
            title: 'Usuários e permissões',
            href: usersIndex(),
            icon: Users,
        });
    }

    if (isClient.value) {
        items.push({
            title: 'Meus processos',
            href: dashboard(),
            icon: LayoutGrid,
        });
    } else if (!canManageUsers.value) {
        items.push({
            title: 'Meu dia',
            href: dashboard(),
            icon: LayoutGrid,
        });
    }

    items.push({
        title: isClient.value ? 'Minha conta' : 'Perfil',
        href: editProfile(),
        icon: Settings,
    });

    return items;
});

const footerNavItems = computed<NavItem[]>(() => [
    {
        title: 'Site público',
        href: home(),
        icon: ExternalLink,
    },
    {
        title: isClient.value ? 'Falar com meu advogado' : 'WhatsApp',
        href: whatsappLink(
            isClient.value
                ? 'Olá! Sou cliente da ASF e gostaria de falar sobre o meu processo.'
                : defaultWhatsappMessage,
        ),
        icon: MessageCircle,
    },
]);
</script>

<template>
    <Sidebar collapsible="icon" variant="inset">
        <SidebarHeader>
            <SidebarMenu>
                <SidebarMenuItem>
                    <SidebarMenuButton size="lg" as-child>
                        <Link :href="dashboard()">
                            <AppLogo />
                        </Link>
                    </SidebarMenuButton>
                </SidebarMenuItem>
            </SidebarMenu>
        </SidebarHeader>

        <SidebarContent>
            <NavMain :items="mainNavItems" />
        </SidebarContent>

        <SidebarFooter>
            <NavFooter :items="footerNavItems" />
            <NavUser />
        </SidebarFooter>
    </Sidebar>
    <slot />
</template>
