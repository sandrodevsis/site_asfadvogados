<script setup lang="ts">
import { Form, Head, Link } from '@inertiajs/vue3';
import { ref } from 'vue';
import InputError from '@/components/InputError.vue';
import PasskeyVerify from '@/components/PasskeyVerify.vue';
import { defaultWhatsappMessage, whatsappLink } from '@/data/asf';
import { store } from '@/routes/login';
import { request } from '@/routes/password';
/* @chisel-passkeys */
/* @end-chisel-passkeys */

defineOptions({
    layout: {
        title: 'Acessar sua conta',
        description: 'Entre com os dados enviados pelo escritório.',
    },
});

defineProps<{
    status?: string;
    canResetPassword: boolean;
}>();

const showPassword = ref(false);
</script>

<template>
    <Head title="Área do Cliente" />

    <div
        v-if="status"
        class="mb-4 rounded-[10px] border border-[#A9834C]/40 bg-[#A9834C]/14 px-4 py-3 text-center text-sm font-medium text-[#E0C79B]"
    >
        {{ status }}
    </div>

    <!-- @chisel-passkeys -->
    <PasskeyVerify
        theme="auth"
        label="Entrar com passkey"
        loading-label="Autenticando..."
        separator="ou continue com e-mail"
    />
    <!-- @end-chisel-passkeys -->

    <Form
        v-bind="store.form()"
        :reset-on-success="['password']"
        v-slot="{ errors, processing }"
        class="flex flex-col gap-5"
    >
        <label class="auth-label" for="email">E-mail ou CPF</label>
        <input
            id="email"
            type="text"
            name="email"
            required
            autofocus
            :tabindex="1"
            autocomplete="username"
            placeholder="seu@email.com"
            class="auth-input"
        />
        <InputError :message="errors.email" />

        <label class="auth-label" for="password">Senha</label>
        <div class="relative">
            <input
                id="password"
                :type="showPassword ? 'text' : 'password'"
                name="password"
                required
                :tabindex="2"
                autocomplete="current-password"
                placeholder="••••••••"
                class="auth-input pr-[76px]"
            />
            <button
                type="button"
                class="absolute top-1/2 right-3.5 -translate-y-1/2 cursor-pointer border-0 bg-transparent px-1.5 py-1.5 text-xs font-bold tracking-[0.08em] text-[#A9834C]"
                @click="showPassword = !showPassword"
            >
                {{ showPassword ? 'OCULTAR' : 'MOSTRAR' }}
            </button>
        </div>
        <InputError :message="errors.password" />

        <div class="flex flex-wrap items-center justify-between gap-3">
            <label
                class="flex cursor-pointer items-center gap-2 text-sm text-[#F5EFE3]/70"
            >
                <input
                    id="remember"
                    type="checkbox"
                    name="remember"
                    :tabindex="3"
                    class="h-4 w-4 cursor-pointer accent-[#A9834C]"
                />
                <span>Manter conectado</span>
            </label>
            <Link
                v-if="canResetPassword"
                :href="request()"
                class="auth-link"
                :tabindex="5"
            >
                Esqueci minha senha
            </Link>
        </div>

        <button
            type="submit"
            class="auth-btn-primary mt-1"
            :tabindex="4"
            :disabled="processing"
            data-test="login-button"
        >
            {{ processing ? 'Entrando…' : 'Entrar' }}
        </button>

        <div class="auth-divider my-2">AINDA NÃO É CLIENTE?</div>

        <a
            :href="whatsappLink(defaultWhatsappMessage)"
            target="_blank"
            rel="noopener"
            class="block rounded-full border border-[#F5EFE3]/28 bg-transparent py-[15px] text-center text-sm font-bold text-[#F5EFE3] no-underline transition-colors hover:border-[#A9834C]"
        >
            Falar com o escritório no WhatsApp
        </a>

        <p class="mt-2 text-center text-[13px] text-[#6B6455]">
            <Link href="/" class="text-[#6B6455] no-underline">
                ← Voltar ao site
            </Link>
        </p>
    </Form>
</template>
