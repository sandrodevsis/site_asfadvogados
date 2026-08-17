<script setup lang="ts">
import { Form, Head, Link } from '@inertiajs/vue3';
import { logout } from '@/routes';
import { send } from '@/routes/verification';

defineOptions({
    layout: {
        title: 'Verifique seu e-mail',
        description:
            'Clique no link que enviamos para o seu e-mail para ativar sua conta.',
    },
});

defineProps<{
    status?: string;
}>();
</script>

<template>
    <Head title="Verificação de e-mail" />

    <div
        v-if="status === 'verification-link-sent'"
        class="mb-4 rounded-[11px] bg-[#E7F6EF] px-4 py-3 text-center text-sm font-medium text-[#197a52]"
    >
        Um novo link de verificação foi enviado para o e-mail informado no
        cadastro.
    </div>

    <Form
        v-bind="send.form()"
        class="flex flex-col gap-4"
        v-slot="{ processing }"
    >
        <button
            type="submit"
            class="auth-btn-primary"
            :disabled="processing"
        >
            {{
                processing
                    ? 'Reenviando...'
                    : 'Reenviar e-mail de verificação'
            }}
        </button>

        <Link
            :href="logout()"
            as="button"
            class="auth-link mx-auto block text-sm"
        >
            Sair
        </Link>
    </Form>
</template>
