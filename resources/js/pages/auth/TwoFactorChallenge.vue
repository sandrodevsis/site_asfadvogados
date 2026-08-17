<script setup lang="ts">
import { Form, Head, setLayoutProps } from '@inertiajs/vue3';
import { computed, ref, watchEffect } from 'vue';
import InputError from '@/components/InputError.vue';
import {
    InputOTP,
    InputOTPGroup,
    InputOTPSlot,
} from '@/components/ui/input-otp';
import { store } from '@/routes/two-factor/login';
import type { TwoFactorConfigContent } from '@/types';

const showRecoveryInput = ref<boolean>(false);
const code = ref<string>('');

const authConfigContent = computed<TwoFactorConfigContent>(() => {
    if (showRecoveryInput.value) {
        return {
            title: 'Código de recuperação',
            description:
                'Informe um dos seus códigos de recuperação de emergência para acessar sua conta.',
            buttonText: 'usar código de autenticação',
        };
    }

    return {
        title: 'Código de autenticação',
        description:
            'Digite o código gerado pelo seu aplicativo autenticador.',
        buttonText: 'usar código de recuperação',
    };
});

watchEffect(() => {
    setLayoutProps({
        title: authConfigContent.value.title,
        description: authConfigContent.value.description,
    });
});

const toggleRecoveryMode = (clearErrors: () => void): void => {
    showRecoveryInput.value = !showRecoveryInput.value;
    clearErrors();
    code.value = '';
};
</script>

<template>
    <Head title="Autenticação em duas etapas" />

    <div class="space-y-4">
        <template v-if="!showRecoveryInput">
            <Form
                v-bind="store.form()"
                class="space-y-4"
                reset-on-error
                @error="code = ''"
                #default="{ errors, processing, clearErrors }"
            >
                <input type="hidden" name="code" :value="code" />
                <div
                    class="flex flex-col items-center justify-center space-y-3 text-center"
                >
                    <div class="flex w-full items-center justify-center">
                        <InputOTP
                            id="otp"
                            v-model="code"
                            :maxlength="6"
                            :disabled="processing"
                            autofocus
                        >
                            <InputOTPGroup>
                                <InputOTPSlot
                                    v-for="index in 6"
                                    :key="index"
                                    :index="index - 1"
                                />
                            </InputOTPGroup>
                        </InputOTP>
                    </div>
                    <InputError :message="errors.code" />
                </div>
                <button
                    type="submit"
                    class="auth-btn-primary"
                    :disabled="processing"
                >
                    Continuar
                </button>
                <div class="auth-footer-text">
                    <span>ou você pode </span>
                    <button
                        type="button"
                        class="auth-link font-semibold underline underline-offset-2"
                        @click="() => toggleRecoveryMode(clearErrors)"
                    >
                        {{ authConfigContent.buttonText }}
                    </button>
                </div>
            </Form>
        </template>

        <template v-else>
            <Form
                v-bind="store.form()"
                class="space-y-4"
                reset-on-error
                #default="{ errors, processing, clearErrors }"
            >
                <label class="auth-label" for="recovery_code">
                    Código de recuperação
                </label>
                <input
                    id="recovery_code"
                    name="recovery_code"
                    type="text"
                    placeholder="Digite o código de recuperação"
                    :autofocus="showRecoveryInput"
                    required
                    class="auth-input"
                />
                <InputError :message="errors.recovery_code" />
                <button
                    type="submit"
                    class="auth-btn-primary"
                    :disabled="processing"
                >
                    Continuar
                </button>

                <div class="auth-footer-text">
                    <span>ou você pode </span>
                    <button
                        type="button"
                        class="auth-link font-semibold underline underline-offset-2"
                        @click="() => toggleRecoveryMode(clearErrors)"
                    >
                        {{ authConfigContent.buttonText }}
                    </button>
                </div>
            </Form>
        </template>
    </div>
</template>
