<script setup lang="ts">
import { Form, Head } from '@inertiajs/vue3';
import { ref } from 'vue';
import InputError from '@/components/InputError.vue';
import { update } from '@/routes/password';

defineOptions({
    layout: {
        title: 'Redefinir senha',
        description: 'Digite sua nova senha abaixo.',
    },
});

const props = defineProps<{
    token: string;
    email: string;
    passwordRules: string;
}>();

const inputEmail = ref(props.email);
</script>

<template>
    <Head title="Redefinir senha" />

    <Form
        v-bind="update.form()"
        :transform="(data) => ({ ...data, token, email })"
        :reset-on-success="['password', 'password_confirmation']"
        v-slot="{ errors, processing }"
        class="flex flex-col"
    >
        <label class="auth-label" for="email">E-mail</label>
        <input
            id="email"
            type="email"
            name="email"
            autocomplete="email"
            v-model="inputEmail"
            readonly
            class="auth-input mb-4 bg-[#F6F7FB] text-[#5B6478]"
        />
        <InputError :message="errors.email" class="mb-3" />

        <label class="auth-label" for="password">Nova senha</label>
        <input
            id="password"
            type="password"
            name="password"
            autocomplete="new-password"
            autofocus
            placeholder="••••••••"
            :passwordrules="passwordRules"
            class="auth-input mb-4"
        />
        <InputError :message="errors.password" class="mb-3" />

        <label class="auth-label" for="password_confirmation">
            Confirmar senha
        </label>
        <input
            id="password_confirmation"
            type="password"
            name="password_confirmation"
            autocomplete="new-password"
            placeholder="••••••••"
            :passwordrules="passwordRules"
            class="auth-input"
        />
        <InputError :message="errors.password_confirmation" class="mt-2" />

        <button
            type="submit"
            class="auth-btn-primary mt-6"
            :disabled="processing"
            data-test="reset-password-button"
        >
            {{ processing ? 'Salvando...' : 'Redefinir senha' }}
        </button>
    </Form>
</template>
