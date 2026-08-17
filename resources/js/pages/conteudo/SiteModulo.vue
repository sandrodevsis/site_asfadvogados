<script setup lang="ts">
import { Head, Link, useForm, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
import { update } from '@/routes/content/site';
import type { SiteModuleContent, SiteModuleView } from '@/types/site-modules';

const props = defineProps<{
    module: SiteModuleView;
}>();

const page = usePage();
const savedMessage = computed(() => (page.props.status as string | undefined) ?? '');

const form = useForm({
    title: props.module.title,
    eyebrow: props.module.eyebrow,
    heading: props.module.heading,
    is_published: props.module.is_published ?? true,
    content: JSON.parse(JSON.stringify(props.module.content)) as SiteModuleContent,
});

function submit(): void {
    form.put(update.url(props.module.slug));
}
</script>

<template>
    <Head :title="module.title" />

    <form class="flex flex-col" @submit.prevent="submit">
        <article class="mb-6 rounded-2xl border border-[#16140F]/10 bg-[#FBF8F2] p-7">
            <h2 class="m-0 font-[family-name:var(--font-asf-display)] text-xl font-semibold">
                {{ module.title }}
            </h2>
            <p class="mt-1.5 mb-0 text-sm text-[#6B6455]">
                Esta seção ainda não possui um formulário dedicado.
            </p>
        </article>

        <div class="flex flex-wrap items-center gap-3.5">
            <button
                type="submit"
                class="asf-btn-dark cursor-pointer rounded-full border-0 bg-[#16140F] px-7 py-3.5 text-sm font-bold text-[#F5EFE3] disabled:opacity-60"
                :disabled="form.processing"
            >
                {{ form.processing ? 'Salvando...' : 'Salvar alterações' }}
            </button>
            <Link
                :href="`/#${module.anchor}`"
                target="_blank"
                rel="noopener"
                class="text-[13px] font-bold text-[#8B6B3D] no-underline"
            >
                Ver no site →
            </Link>
        </div>
        <p
            v-if="savedMessage"
            class="mt-[18px] mb-0 rounded-[10px] border border-[#4A7C59]/32 bg-[#4A7C59]/12 px-4 py-[13px] text-sm text-[#3D6B4C]"
        >
            {{ savedMessage }}
        </p>
    </form>
</template>
