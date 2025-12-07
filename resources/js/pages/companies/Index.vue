<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItem } from '@/types';
import { Head, router, useForm } from '@inertiajs/vue3';
import { ref, watch } from 'vue'
import { PlusCircleOutlined, EditOutlined, DeleteOutlined } from '@ant-design/icons-vue'
import {Modal, message} from 'ant-design-vue'

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Company',
        href: '/company',
    },
];

const data = defineProps({
    companies: Object,
    filters: Object
})

const editId = ref(null)
const modalTitle = ref('')
const buttonText = ref('')
const open = ref(false)

const form = useForm({
    id: '',
    name: '',
    email: '',
    website: '',
    logo: null as File | null
})

const resetForm = () => {
    editId.value = null
    const file = document.querySelector('input[type="file"]') as HTMLInputElement | null
    if (file) {
        file.value = ''
    }
    form.reset()
    form.clearErrors()
}

const search = ref(data?.filters?.search || '')

const columns = [
    {
        title: 'Name',
        dataIndex: 'name',
        key: 'name',
    },
    {
        title: 'Email',
        dataIndex: 'email',
        key: 'email',
    },
    {
        title: 'Logo',
        dataIndex: 'logo',
        key: 'logo',
    },
    {
        title: 'Website',
        key: 'website',
        dataIndex: 'website',
    },
    {
        title: 'Action',
        key: 'action',
    },
];

const handleTableChange = (page: any, filters: any) => {
    pagination.value.current = page.current

    router.get(route('company.index'),
        {
            search: search.value,
            page: page.current
        },
        {
            preserveState: true,
            preserveScroll: true
        }
    )
}

const pagination = ref({
    current: data?.companies?.current_page || 1,
    pageSize: data?.companies?.per_page || 10,
    total: data?.companies?.total || 0
})

/* Pagination */
watch(
    () => data?.companies,
    (newCompanies) => {
        if (newCompanies) {
            pagination.value = {
                current: data?.companies?.current_page || 1,
                pageSize: data?.companies?.per_page || 10,
                total: data?.companies?.total || 0
            }
        }
    },
    { deep: true }
);

/* Searchable */
watch(search,
    (value) => {
        pagination.value.current = 1
        router.get(route('company.index'),
            {
                search: value,
                page: 1
            },
            {
                preserveState: true,
                preserveScroll: true,
                replace: true
            }
        )
    }
);

const handleFileChange = (event: any) => {
    form.logo = event.target.files[0]
}

const openModal = () => {
    modalTitle.value = 'Add Company'
    buttonText.value = 'Save'
    open.value = true
    resetForm()
}

const onSubmit = () => {
    const formData = new FormData();
    formData.append('name', form.name ?? '');
    formData.append('email', form.email ?? '');
    formData.append('website', form.website ?? '');
    
    if(editId.value){
        formData.append('_method', 'PUT');
    }

    if (form.logo instanceof File) {
        formData.append('logo', form.logo);
    } else {
        formData.append('logo', '');
    }

    if (editId.value) {
        router.post(
            route('company.update', editId.value),
            formData,
            {
                preserveScroll: true,
                onSuccess: () => {
                    message.success('Company has been successfully updated')
                    open.value = false
                    resetForm()
                },
                onError: (errors) => {
                    message.error(Object.values(errors).flat()[0])
                },
                forceFormData: true
            }
        );
    } else {
        router.post(
            route('company.store'),
            formData,
            {
                preserveScroll: true,
                onSuccess: () => {
                    message.success('New company added successfully')
                    open.value = false
                    resetForm()
                },
                onError: (errors) => {
                    message.error(Object.values(errors).flat()[0])
                },
                forceFormData: true
            }
        );
    }
}

const onEdit = (record: any) => {
    modalTitle.value = 'Edit Company'
    buttonText.value = 'Update'
    open.value = true

    editId.value = record.id
    form.id = record.id;
    form.name = record.name;
    form.email = record.email;
    form.website = record.website;
    form.logo = null;
}

const onDelete = (id: number) => {
    Modal.confirm({
        title: 'Delete Company!',
        content: 'Are you sure you want to permanently delete this company record?',
        okText: 'Yes, Delete',
        okType: 'danger',
        cancelText: 'No, Cancel',
        onOk() {
            router.delete(route('company.destroy', id), {
                preserveState: true,
                preserveScroll: true,
                onSuccess: (page) => {
                    message.success('Company has been successfully deleted')
                },
                onError: (errors) => {
                    message.error('Server internal error')
                }
            })
        }
    })
}
</script>

<template>

    <Head title="Company" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="flex h-full flex-1 flex-col gap-4 overflow-x-auto rounded-xl p-4">
            <div class="flex w-full flex-row justify-between">
                <button
                    type="button"
                    @click="openModal"
                    class="flex w-24 items-center justify-center rounded-md bg-teal-400 text-sm font-semibold text-white transition-colors hover:bg-teal-600"
                >
                    <PlusCircleOutlined /> <span class="mx-2">Add</span>
                </button>
                <div class="flex items-center justify-center">
                    <a-input
                        v-model:value="search"
                        :class="['rounded-md']"
                        placeholder="Search"
                        style="width: 250px"
                        size="medium"
                        :row-key="(record: any) => record?.id"
                        @search="handleTableChange"
                    />
                </div>
            </div>

            <a-table :columns="columns" :data-source="data?.companies?.data">
                <!-- <template #headerCell="{ column }">
                    <template v-if="column.key === 'name'">
                        <span>
                            Name
                        </span>
                    </template>
</template> -->

                <template #bodyCell="{ column, record }">
                    <template v-if="column.key === 'website'">
                        <a target="_blank" v-bind:href="record.website">
                            {{ record.website }}
                        </a>
                    </template>
                    <template v-else-if="column.key === 'logo'">
                        <img v-if="record.logo !== null" :src="`storage/${record.logo}`" :alt="record.logo" width="100" height="100">
                    </template>
                    <template v-else-if="column.key === 'action'">
                        <div class="flex justify-center items-center">
                            <a-tooltip placement="left" :title="`Edit ${record.name}`">
                                <button type="button" @click="onEdit(record)"
                                    class="flex justify-center items-center rounded-md bg-orange-500 hover:bg-orange-600 text-white w-8 py-2">
                                    <EditOutlined />
                                </button>
                            </a-tooltip>
                            <a-tooltip placement="bottomRight" :title="`Delete ${record.name}`">
                                <button type="button" @click="onDelete(record.id)"
                                    class="flex justify-center items-center rounded-md bg-red-500 hover:bg-red-600 text-white w-8 py-2">
                                    <DeleteOutlined />
                                </button>
                            </a-tooltip>
                        </div>
                    </template>
                </template>
            </a-table>

            <div>
                <a-modal
                    v-model:open="open"
                    :title="modalTitle"
                    :ok-text="buttonText"
                    style="top: 20px"
                    @ok="onSubmit"
                    @cancel="resetForm"
                    :confirm-loading="form.processing"
                >
                    <a-form
                        :model="form"
                        layout="vertical"
                        @submit.prevent="onSubmit"
                    >
                        <a-form-item
                            label="Name"
                        >
                            <a-input
                                v-model:value="form.name"
                                size="large"
                                placeholder="Name"
                            />
                        </a-form-item>

                        <a-form-item
                            label="Email"
                        >
                            <a-input
                                v-model:value="form.email"
                                size="large"
                                placeholder="Email"
                            />
                        </a-form-item>

                        <a-form-item
                            label="Logo"
                        >
                            <!-- Note: Use plain input here for file. -->
                            <input
                                type="file"
                                accept="image/*"
                                @change="handleFileChange"
                                class="ant-input ant-input-lg"
                            />
                        </a-form-item>

                        <a-form-item
                            label="Website"
                        >
                            <a-input
                                v-model:value="form.website"
                                size="large"
                                placeholder="Website"
                            />
                        </a-form-item>
                    </a-form>
                </a-modal>
            </div>
        </div>
    </AppLayout>
</template>