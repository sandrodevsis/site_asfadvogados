<script setup lang="ts">
import { Form } from '@inertiajs/vue3';
import { useTemplateRef } from 'vue';
import ProfileController from '@/actions/App/Http/Controllers/Settings/ProfileController';
import InputError from '@/components/InputError.vue';
import PasswordInput from '@/components/PasswordInput.vue';
import {
    Dialog,
    DialogClose,
    DialogContent,
    DialogDescription,
    DialogFooter,
    DialogHeader,
    DialogTitle,
    DialogTrigger,
} from '@/components/ui/dialog';

const passwordInput = useTemplateRef('passwordInput');
</script>

<template>
    <div class="mt-8 border-t border-[#16140F]/10 pt-8">
        <p class="mb-2 text-[11px] font-bold tracking-[0.2em] text-[#8B6B3D]">
            ZONA DE RISCO
        </p>
        <h2 class="m-0 font-[family-name:var(--font-asf-display)] text-[22px] font-semibold text-[#16140F]">
            Excluir conta
        </h2>
        <p class="mt-2 mb-5 text-sm leading-relaxed text-[#6B6455]">
            Esta ação remove a conta e todos os dados associados. Não pode ser desfeita.
        </p>

        <div class="rounded-[10px] border border-[#9E4A3C]/25 bg-[#9E4A3C]/8 p-5">
            <p class="m-0 mb-4 text-sm text-[#8C4234]">
                Prossiga com cuidado. A exclusão é permanente.
            </p>
            <Dialog>
                <DialogTrigger as-child>
                    <button
                        type="button"
                        data-test="delete-user-button"
                        class="rounded-full border-0 bg-[#8C4234] px-6 py-3 text-[13px] font-bold text-[#F5EFE3]"
                    >
                        Excluir conta
                    </button>
                </DialogTrigger>
                <DialogContent>
                    <Form
                        v-bind="ProfileController.destroy.form()"
                        reset-on-success
                        @error="() => passwordInput?.focus()"
                        :options="{
                            preserveScroll: true,
                        }"
                        class="space-y-6"
                        v-slot="{ errors, processing, reset, clearErrors }"
                    >
                        <DialogHeader class="space-y-3">
                            <DialogTitle>Excluir esta conta?</DialogTitle>
                            <DialogDescription>
                                Depois de excluída, todos os dados serão
                                removidos. Informe a senha para confirmar.
                            </DialogDescription>
                        </DialogHeader>

                        <div class="grid gap-2">
                            <PasswordInput
                                id="password"
                                name="password"
                                ref="passwordInput"
                                placeholder="Senha"
                            />
                            <InputError :message="errors.password" />
                        </div>

                        <DialogFooter class="gap-2">
                            <DialogClose as-child>
                                <button
                                    type="button"
                                    class="rounded-full border border-[#16140F]/18 bg-transparent px-5 py-2.5 text-[13px] font-bold text-[#16140F]"
                                    @click="
                                        () => {
                                            clearErrors();
                                            reset();
                                        }
                                    "
                                >
                                    Cancelar
                                </button>
                            </DialogClose>

                            <button
                                type="submit"
                                :disabled="processing"
                                data-test="confirm-delete-user-button"
                                class="rounded-full border-0 bg-[#8C4234] px-5 py-2.5 text-[13px] font-bold text-[#F5EFE3]"
                            >
                                Excluir conta
                            </button>
                        </DialogFooter>
                    </Form>
                </DialogContent>
            </Dialog>
        </div>
    </div>
</template>
