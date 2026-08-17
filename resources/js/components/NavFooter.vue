<script setup lang="ts">
import {
    SidebarGroup,
    SidebarGroupContent,
    SidebarMenu,
    SidebarMenuButton,
    SidebarMenuItem,
} from '@/components/ui/sidebar';
import { toUrl } from '@/lib/utils';
import type { NavItem } from '@/types';

type Props = {
    items: NavItem[];
    class?: string;
};

defineProps<Props>();

function isExternal(href: NavItem['href']): boolean {
    const url = toUrl(href);
    return url.startsWith('http://') || url.startsWith('https://');
}
</script>

<template>
    <SidebarGroup
        :class="`group-data-[collapsible=icon]:p-0 ${$props.class || ''}`"
    >
        <SidebarGroupContent>
            <SidebarMenu>
                <SidebarMenuItem v-for="item in items" :key="item.title">
                    <SidebarMenuButton
                        class="text-sidebar-foreground/70 hover:text-sidebar-foreground"
                        as-child
                    >
                        <a
                            :href="toUrl(item.href)"
                            :target="isExternal(item.href) ? '_blank' : undefined"
                            :rel="
                                isExternal(item.href)
                                    ? 'noopener noreferrer'
                                    : undefined
                            "
                        >
                            <component :is="item.icon" />
                            <span>{{ item.title }}</span>
                        </a>
                    </SidebarMenuButton>
                </SidebarMenuItem>
            </SidebarMenu>
        </SidebarGroupContent>
    </SidebarGroup>
</template>
