<script setup lang="ts">
import { usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
import AdminLayout from '@/layouts/AdminLayout.vue';
import ClientLayout from '@/layouts/ClientLayout.vue';
import TeamLayout from '@/layouts/TeamLayout.vue';
import type { UserRole } from '@/types';

const page = usePage();
const role = computed(() => page.props.auth.user?.role as UserRole | undefined);
const canManageUsers = computed(
    () => role.value === 'administrador' || role.value === 'desenvolvedor',
);
const isClient = computed(() => role.value === 'cliente');
</script>

<template>
    <AdminLayout v-if="canManageUsers">
        <slot />
    </AdminLayout>

    <TeamLayout v-else-if="!isClient">
        <slot />
    </TeamLayout>

    <ClientLayout v-else>
        <slot />
    </ClientLayout>
</template>
