<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { useCurrentUrl } from '@/composables/useCurrentUrl';
import { toUrl } from '@/lib/utils';
import { edit as editProfile } from '@/routes/profile';
import { edit as editSecurity } from '@/routes/security';
import type { NavItem } from '@/types';

const sidebarNavItems: NavItem[] = [
    {
        title: 'Perfil',
        href: editProfile(),
    },
    {
        title: 'Segurança',
        href: editSecurity(),
    },
];

const { isCurrentOrParentUrl } = useCurrentUrl();
</script>

<template>
    <div class="mx-auto flex w-full max-w-4xl flex-col gap-6">
        <nav class="flex flex-wrap gap-2.5" aria-label="Configurações da conta">
            <Link
                v-for="item in sidebarNavItems"
                :key="toUrl(item.href)"
                :href="item.href"
                class="inline-flex rounded-full border px-[18px] py-2.5 text-[13px] font-bold no-underline"
                :class="
                    isCurrentOrParentUrl(item.href)
                        ? 'border-[#16140F] bg-[#16140F] text-[#F5EFE3]'
                        : 'border-[#16140F]/18 bg-transparent text-[#16140F]'
                "
            >
                {{ item.title }}
            </Link>
        </nav>

        <section class="rounded-2xl border border-[#16140F]/10 bg-[#FBF8F2] p-7 md:p-8">
            <slot />
        </section>
    </div>
</template>
