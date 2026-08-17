<script setup lang="ts">
import { Form, Head } from '@inertiajs/vue3';
import InputError from '@/components/InputError.vue';
import PasskeyVerify from '@/components/PasskeyVerify.vue';
/* @chisel-passkeys */
import {
    index as confirmOptions,
    store as confirmStore,
} from '@/actions/Laravel/Passkeys/Http/Controllers/PasskeyConfirmationController';
/* @end-chisel-passkeys */
import { store } from '@/routes/password/confirm';

defineOptions({
    layout: {
        title: 'Confirme sua senha',
        description:
            'Área segura. Confirme sua senha para continuar.',
    },
});
</script>

<template>
    <Head title="Confirmar senha" />

    <!-- @chisel-passkeys -->
    <PasskeyVerify
        theme="auth"
        :routes="{
            options: confirmOptions(),
            submit: confirmStore(),
        }"
        label="Confirmar com passkey"
        loading-label="Confirmando..."
        separator="ou confirme com senha"
    />
    <!-- @end-chisel-passkeys -->

    <Form
        v-bind="store.form()"
        reset-on-success
        v-slot="{ errors, processing }"
        class="flex flex-col"
    >
        <label class="auth-label" for="password">Senha</label>
        <input
            id="password"
            type="password"
            name="password"
            required
            autocomplete="current-password"
            autofocus
            placeholder="••••••••"
            class="auth-input"
        />
        <InputError :message="errors.password" class="mt-2" />

        <button
            type="submit"
            class="auth-btn-primary mt-6"
            :disabled="processing"
            data-test="confirm-password-button"
        >
            {{ processing ? 'Confirmando...' : 'Confirmar senha' }}
        </button>
    </Form>
</template>
