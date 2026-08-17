<script setup lang="ts">
import { Form, Head, Link } from '@inertiajs/vue3';
import InputError from '@/components/InputError.vue';
import { login } from '@/routes';
import { email } from '@/routes/password';

defineOptions({
    layout: {
        title: 'Esqueceu a senha?',
        description: 'Informe seu e-mail para receber o link de redefinição.',
    },
});

defineProps<{
    status?: string;
}>();
</script>

<template>
    <Head title="Recuperar senha" />

    <div
        v-if="status"
        class="mb-4 rounded-[10px] border border-[#A9834C]/40 bg-[#A9834C]/14 px-4 py-3 text-center text-sm font-medium text-[#E0C79B]"
    >
        {{ status }}
    </div>

    <Form v-bind="email.form()" v-slot="{ errors, processing }">
        <label class="auth-label" for="email">E-mail</label>
        <input
            id="email"
            type="email"
            name="email"
            autocomplete="off"
            autofocus
            placeholder="voce@empresa.com"
            class="auth-input"
        />
        <InputError :message="errors.email" class="mt-2" />

        <button
            type="submit"
            class="auth-btn-primary mt-6"
            :disabled="processing"
            data-test="email-password-reset-link-button"
        >
            {{
                processing
                    ? 'Enviando...'
                    : 'Enviar link de redefinição'
            }}
        </button>
    </Form>

    <p class="auth-footer-text mt-6">
        Ou volte para
        <Link :href="login()" class="auth-link font-bold">entrar</Link>
    </p>
</template>
