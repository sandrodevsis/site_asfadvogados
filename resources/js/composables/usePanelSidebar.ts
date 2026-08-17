import { onMounted, ref } from 'vue';

const STORAGE_KEY = 'asf-panel-collapsed';

export function usePanelSidebar() {
    const collapsed = ref(false);

    onMounted(() => {
        collapsed.value = window.localStorage.getItem(STORAGE_KEY) === '1';
    });

    function toggleCollapsed(): void {
        collapsed.value = !collapsed.value;
        window.localStorage.setItem(STORAGE_KEY, collapsed.value ? '1' : '0');
    }

    return {
        collapsed,
        toggleCollapsed,
    };
}
