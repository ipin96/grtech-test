<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItem } from '@/types';
import { Head } from '@inertiajs/vue3';
import { ref, onMounted } from 'vue'
import { ReloadOutlined } from '@ant-design/icons-vue'
import axios from 'axios';

const breadcrumbs: BreadcrumbItem[] = [
    { title: 'Quote Daily', href: '/quote-daily' },
];

const columns = [
    { title: 'Author', dataIndex: 'a', key: 'a' },
    { title: 'Quote', dataIndex: 'q', key: 'q' }
];

const quotesData = ref([]);
const loading = ref(false);

const handleQuoteDaily = async () => {
    loading.value = true;
    const token = '2|MP1shr184cLmu94sgGdotvurts0hGctrJ28rluSU7013c9a1'

    try {
        const response = await axios.get('/api/daily-quotes', {
            headers: {
                'Authorization': `Bearer ${token}`,
                'Accept': 'application/json'
            }
        });
        quotesData.value = response.data.quotes;

    } catch (error) {
        console.error("Error fetching quotes:", error);
    } finally {
        loading.value = false;
    }
};

onMounted(() => {
    handleQuoteDaily();
});
</script>
<template>

    <Head title="Quote Daily" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="flex h-full flex-1 flex-col gap-4 overflow-x-auto rounded-xl p-4">

            <div class="flex w-full flex-row justify-between">
                <button type="button" @click="handleQuoteDaily" :disabled="loading"
                    class="flex w-52 h-8 items-center justify-center rounded-md bg-teal-400 text-sm font-semibold text-white transition-colors hover:bg-teal-600 disabled:bg-gray-300">
                    <ReloadOutlined v-if="!loading" />
                    <span v-else class="animate-spin mr-2">...</span>
                    <span class="mx-2">Refresh Quote Daily</span>
                </button>
            </div>

            <a-table :columns="columns" :data-source="quotesData" :loading="loading" row-key="q">
                <template #bodyCell="{ column, record }">
                    <template v-if="column.key === 'q'">
                        <span class="italic font-serif">"{{ record.q }}"</span>
                    </template>
                </template>
            </a-table>
        </div>
    </AppLayout>
</template>