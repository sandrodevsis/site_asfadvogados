<script setup lang="ts">
import { Head, Link, router, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
import {
    DropdownMenu,
    DropdownMenuContent,
    DropdownMenuItem,
    DropdownMenuSeparator,
    DropdownMenuTrigger,
} from '@/components/ui/dropdown-menu';
import { ASF, whatsappLink } from '@/data/asf';
import { dashboard, logout } from '@/routes';
import { edit as editProfile } from '@/routes/profile';
import { edit as editSecurity } from '@/routes/security';

const page = usePage();
const user = computed(() => page.props.auth.user);

const lawyerWhatsapp = whatsappLink(
    'Olá! Sou cliente da ASF e gostaria de falar sobre o meu processo.',
);

const initials = computed(() => {
    const parts = (user.value?.name ?? '').trim().split(/\s+/).filter(Boolean);

    return parts
        .slice(0, 2)
        .map((part) => part.charAt(0).toUpperCase())
        .join('');
});

function handleLogout() {
    router.flushAll();
}
</script>

<template>
    <Head>
        <link rel="preconnect" href="https://fonts.googleapis.com" />
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin="" />
        <link
            href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&family=Newsreader:ital,wght@0,400;0,500;0,600;1,400;1,500&display=swap"
            rel="stylesheet"
        />
    </Head>

    <div class="asf-client min-h-dvh bg-[#F5EFE3] text-[#16140F]">
        <header class="bg-[#16140F] px-6 py-5 md:px-10">
            <div class="mx-auto flex max-w-[1180px] flex-wrap items-center justify-between gap-4">
                <Link
                    :href="dashboard()"
                    class="flex items-center gap-3 text-[#F5EFE3] no-underline"
                >
                    <img
                        :src="ASF.images.logo"
                        :alt="ASF.name"
                        class="size-10 rounded-[9px] object-cover"
                    />
                    <span class="flex flex-col leading-none">
                        <span class="font-[family-name:var(--font-asf-display)] text-[22px] font-semibold">
                            ASF
                        </span>
                        <span class="text-[8px] font-bold tracking-[0.18em] text-[#F5EFE3]/55">
                            ÁREA DO CLIENTE
                        </span>
                    </span>
                </Link>

                <div class="flex flex-wrap items-center gap-4">
                    <a
                        :href="lawyerWhatsapp"
                        target="_blank"
                        rel="noopener"
                        class="rounded-full bg-[#A9834C] px-[22px] py-[11px] text-[13px] font-bold text-[#16140F] no-underline"
                    >
                        Falar com meu advogado
                    </a>
                    <DropdownMenu>
                        <DropdownMenuTrigger
                            class="flex cursor-pointer items-center gap-3 rounded-full border-0 bg-transparent p-0 text-left"
                        >
                            <span
                                class="flex size-[38px] items-center justify-center rounded-full bg-[#A9834C] font-[family-name:var(--font-asf-display)] text-base font-semibold text-[#16140F]"
                            >
                                {{ initials }}
                            </span>
                            <span class="hidden flex-col leading-snug sm:flex">
                                <span class="text-[13px] font-bold text-[#F5EFE3]">
                                    {{ user?.name }}
                                </span>
                                <span class="text-[11px] text-[#F5EFE3]/50">
                                    {{ user?.role_label }}
                                </span>
                            </span>
                        </DropdownMenuTrigger>
                        <DropdownMenuContent
                            align="end"
                            :side-offset="10"
                            class="min-w-[220px] rounded-[12px] border border-[#16140F]/10 bg-[#FBF8F2] p-2 text-[#16140F] shadow-lg"
                        >
                            <div class="px-2 py-2">
                                <p class="m-0 text-[13px] font-bold text-[#16140F]">
                                    {{ user?.name }}
                                </p>
                                <p class="m-0 text-[11px] text-[#6B6455]">
                                    {{ user?.role_label }}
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
                                    data-test="logout-button"
                                    @click="handleLogout"
                                >
                                    Sair
                                </Link>
                            </DropdownMenuItem>
                        </DropdownMenuContent>
                    </DropdownMenu>
                </div>
            </div>
        </header>

        <div class="mx-auto max-w-[1180px] px-6 py-11 pb-[72px] md:px-10">
            <slot />
        </div>
    </div>
</template>

<style>
.asf-client {
    font-family: 'Manrope', system-ui, sans-serif;
    --font-asf-display: 'Newsreader', Georgia, serif;
}

.asf-client .asf-btn-dark,
.asf-client .asf-btn-dark:visited,
.asf-client .asf-btn-dark:hover,
.asf-client .asf-btn-dark:active {
    color: #f5efe3 !important;
}
</style>
