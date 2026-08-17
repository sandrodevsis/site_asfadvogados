<script setup lang="ts">
import { router } from '@inertiajs/vue3';
import { sortOrder as updateSortOrder } from '@/routes/content/site';

const props = defineProps<{
    slug: string;
    sortOrder: number;
    modulesCount: number;
}>();

function onChange(event: Event): void {
    const target = event.target as HTMLSelectElement;

    router.put(
        updateSortOrder.url(props.slug),
        { sort_order: Number(target.value) },
        { preserveScroll: true },
    );
}
</script>

<template>
    <label
        class="mb-6 flex flex-col gap-2 rounded-xl border border-[#16140F]/10 bg-[#F5EFE3] px-[18px] py-4"
    >
        <span class="text-[11px] font-bold tracking-[0.12em] text-[#8B6B3D]">
            ORDEM NO SITE
        </span>
        <select
            :value="sortOrder"
            class="max-w-[120px] cursor-pointer rounded-[10px] border border-[#16140F]/18 bg-[#FBF8F2] px-4 py-[13px] font-[family-name:var(--font-asf-display)] text-sm font-semibold text-[#A9834C] outline-none focus:border-[#A9834C]"
            @change="onChange"
        >
            <option v-for="n in modulesCount" :key="n" :value="n">
                {{ String(n).padStart(2, '0') }}
            </option>
        </select>
        <span class="text-[13px] text-[#6B6455]">
            Posição desta seção na página inicial. A alteração é salva imediatamente.
        </span>
    </label>
</template>
