<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItem } from '@/types';
import { Head, router, useForm } from '@inertiajs/vue3';
import { computed, ref, watch } from 'vue'
import { PlusCircleOutlined, EditOutlined, DeleteOutlined } from '@ant-design/icons-vue'
import { Modal, message, SelectProps } from 'ant-design-vue'

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Employee',
        href: '/employee',
    },
];

const data = defineProps({
    employees: Object,
    filters: Object,
    companies: Array
})

const options = computed(() => {
    if (Array.isArray(data.companies) && data.companies.length > 0) {
        return data.companies.map((company: any) => ({
            value: company.id,
            label: company.name
        }))
    }
    return []
})

const filterOption = (input: string, option: any) => {
    return option.value.toLowerCase().indexOf(input.toLowerCase()) >= 0;
};

const handleSelectChange = (value: any) => {
    form.company_id = value
}

const search = ref(data.employees?.search || '')

const editId = ref(null)
const modalTitle = ref('')
const buttonText = ref('')
const open = ref(false)
const openDetail = ref(false)

const companyname = ref('')
const companyemail = ref('')
const companywebsite = ref('')

const form = useForm({
    id: '',
    first_name: '',
    last_name: '',
    email: '',
    phone: '',
    company_id: null
})

const resetForm = () => {
    editId.value = null
    form.reset()
    form.clearErrors()
}

const pagination = ref({
    current: data.employees?.current_page || 1,
    pageSize: data.employees?.per_page || 1,
    total: data.employees?.total || 0
})

/* refresh pagination table with after action */
watch(
    () => data.employees,
    (newEmployees) => {
        if (newEmployees) {
            pagination.value = {
                current: data.employees?.current_page || 1,
                pageSize: data.employees?.per_page || 10,
                total: data.employees?.total || 0,
            }
        }
    },
    { deep: true }
)

/* Search for tables */
watch(search, (value) => {
    pagination.value.current = 1;

    router.get(
        route('employee.index'),
        {
            search: value,
            page: 1
        },
        {
            preserveState: true,
            replace: true,
            preserveScroll: true,
        },
    );
});

const columns = [
    {
        title: 'Full Name',
        dataIndex: 'fullname',
        key: 'fullname',
    },
    {
        title: 'Company',
        dataIndex: 'company',
        key: 'company',
    },
    {
        title: 'Email',
        dataIndex: 'email',
        key: 'email',
    },
    {
        title: 'Phone',
        key: 'phone',
        dataIndex: 'phone',
    },
    {
        title: 'Date Entry',
        dataIndex: 'created_at',
        key: 'created_at',
    },
    {
        title: 'Action',
        key: 'action',
    },
];

const handleTableChange = (page: any, filters: string) => {
    pagination.value.current = page.current;

    router.get(
        route('employee.index'),
        {
            search: search.value,
            page: page.current
        },
        {
            preserveState: true,
            preserveScroll: true,
        },
    );
};

const openModal = () => {
    resetForm()
    modalTitle.value = 'Add Employee'
    buttonText.value = 'Save'
    open.value = true
}

const onSubmit = () => {
    const formData = new FormData();
    formData.append('first_name', form.first_name ?? '');
    formData.append('last_name', form.last_name ?? '');
    formData.append('email', form.email ?? '');
    formData.append('phone', form.phone ?? '');
    formData.append('company_id', form.company_id ?? '');

    if (editId.value) {
        formData.append('_method', 'PUT');
    }

    if (editId.value) {
        router.post(
            route('employee.update', editId.value),
            formData,
            {
                preserveScroll: true,
                onSuccess: () => {
                    message.success('Employee has been successfully updated')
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
            route('employee.store'),
            formData,
            {
                preserveScroll: true,
                onSuccess: () => {
                    message.success('New employee added successfully')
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
    modalTitle.value = 'Edit Employee'
    buttonText.value = 'Update'
    open.value = true

    editId.value = record.id
    form.id = record.id;
    form.first_name = record.first_name;
    form.last_name = record.last_name;
    form.email = record.email;
    form.phone = record.phone;
    form.company_id = record.company_id;
}

const onDelete = (id: number) => {
    Modal.confirm({
        title: 'Delete Employee!',
        content: 'Are you sure you want to permanently delete this employee record?',
        okText: 'Yes, Delete',
        okType: 'danger',
        cancelText: 'No, Cancel',
        onOk() {
            router.delete(route('employee.destroy', id), {
                preserveState: true,
                preserveScroll: true,
                onSuccess: (page) => {
                    message.success('Employee has been successfully deleted')
                },
                onError: (errors) => {
                    message.error('Server internal error')
                }
            })
        }
    })
}

const onDetail = (record: any) => {
    openDetail.value = true
    companyname.value = record.company?.name
    companyemail.value = record.company?.email
    companywebsite.value = record.company?.website
}

const formatDate = (dateString: string): string => {
    if (!dateString) return '';
    const date = new Date(dateString);

    const day = String(date.getDate()).padStart(2, '0');
    const month = String(date.getMonth() + 1).padStart(2, '0'); // Bulan dimulai dari 0
    const year = date.getFullYear();

    return `${day}-${month}-${year}`;
};

const filter = ref({
    first_name: '',
    last_name: '',
    email: '',
    company_id: null,
    start_date: '',
    end_date: ''
});

const applyFilters = () => {
    router.get(
        route('employee.index'),
        {
            ...filter.value,
            search: search.value,
            page: 1
        },
        {
            preserveState: true,
            replace: true,
            preserveScroll: true,
        }
    );
};

const resetFilters = () => {
    filter.value = {
        first_name: '',
        last_name: '',
        email: '',
        company_id: null,
        start_date: '',
        end_date: ''
    };
    search.value = '';
    
    router.get(route('employee.index'), {}, {
        replace: true,
        preserveState: false
    });
};
</script>

<template>

    <Head title="Employee" />


    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="flex flex-col rounded-xl p-4">
            <a-row :gutter="[16, 16]">
                <a-col :xs="24" :md="12" :lg="8">
                    <label class="block mb-1 text-sm font-medium text-gray-700">First Name</label>
                    <a-input v-model:value="filter.first_name" placeholder="First Name" allow-clear
                        @keyup="applyFilters" />
                </a-col>

                <a-col :xs="24" :md="12" :lg="8">
                    <label class="block mb-1 text-sm font-medium text-gray-700">Last Name</label>
                    <a-input v-model:value="filter.last_name" placeholder="Last Name" allow-clear
                        @keyup="applyFilters" />
                </a-col>

                <a-col :xs="24" :md="12" :lg="8">
                    <label class="block mb-1 text-sm font-medium text-gray-700">Email</label>
                    <a-input v-model:value="filter.email" placeholder="Email Address" allow-clear
                        @keyup="applyFilters" />
                </a-col>

                <a-col :xs="24" :md="12" :lg="8">
                    <label class="block mb-1 text-sm font-medium text-gray-700">Company</label>
                    <a-select v-model:value="filter.company_id" show-search placeholder="Filter by company"
                        class="w-full" :options="options" :filter-option="filterOption" allow-clear
                        @change="applyFilters" />
                </a-col>

                <a-col :xs="24" :md="12" :lg="8">
                    <label class="block mb-1 text-sm font-medium text-gray-700">Start Date</label>
                    <a-date-picker v-model:value="filter.start_date" value-format="YYYY-MM-DD" class="w-full"
                        @change="applyFilters" />
                </a-col>

                <a-col :xs="24" :md="12" :lg="8">
                    <label class="block mb-1 text-sm font-medium text-gray-700">End Date</label>
                    <a-date-picker v-model:value="filter.end_date" value-format="YYYY-MM-DD" class="w-full"
                        @change="applyFilters" />
                </a-col>
            </a-row>

            <div class="mt-4 flex justify-end">
                <a-button @click="resetFilters">
                    Reset Filter
                </a-button>
            </div>
        </div>
        <div class="flex h-full flex-1 flex-col gap-4 overflow-x-auto rounded-xl p-4">

            <div class="flex w-full flex-row justify-between">
                <button type="button" @click="openModal"
                    class="flex w-24 items-center justify-center rounded-md bg-teal-400 text-sm font-semibold text-white transition-colors hover:bg-teal-600">
                    <PlusCircleOutlined /> <span class="mx-2">Add</span>
                </button>
                <div class="flex items-center justify-center">
                    <a-input v-model:value="search" :class="['rounded-md']" placeholder="Search" style="width: 250px"
                        size="medium" :row-key="(record: any) => record?.id" @search="handleTableChange" />
                </div>
            </div>

            <a-table :columns="columns" :data-source="data?.employees?.data">
                <!-- <template #headerCell="{ column }">
                    <template v-if="column.key === 'name'">
                        <span>
                            Name
                        </span>
                    </template>
</template> -->

                <template #bodyCell="{ column, record }">
                    <template v-if="column.key === 'company'">
                        <a @click="onDetail(record)">
                            {{ record.company?.name }}
                        </a>
                    </template>
                    <template v-else-if="column.key === 'fullname'">
                        {{ record.first_name }} {{ record.last_name }}
                    </template>
                    <template v-else-if="column.key === 'created_at'">
                        {{ formatDate(record.created_at) }}
                    </template>
                    <template v-else-if="column.key === 'action'">
                        <div class="flex justify-center items-center">
                            <a-tooltip placement="left" :title="`Edit ${record.first_name} ${record.last_name}`">
                                <button type="button" @click="onEdit(record)"
                                    class="flex justify-center items-center rounded-md bg-orange-500 hover:bg-orange-600 text-white w-8 py-2">
                                    <EditOutlined />
                                </button>
                            </a-tooltip>
                            <a-tooltip placement="bottomRight"
                                :title="`Delete ${record.first_name} ${record.last_name}`">
                                <button type="button" @click="onDelete(record.id)"
                                    class="flex justify-center items-center rounded-md bg-red-500 hover:bg-red-600 text-white w-8 py-2">
                                    <DeleteOutlined />
                                </button>
                            </a-tooltip>
                        </div>
                    </template>
                </template>
            </a-table>

            <!-- Add Or Edit -->
            <div>
                <a-modal v-model:open="open" :title="modalTitle" :ok-text="buttonText" style="top: 20px" @ok="onSubmit"
                    @cancel="resetForm" :confirm-loading="form.processing">
                    <a-form :model="form" layout="vertical" @submit.prevent="onSubmit">
                        <a-form-item label="Company">
                            <a-select v-model:value="form.company_id" show-search placeholder="Select a company"
                                size="large" :options="options" :filter-option="filterOption"
                                @change="handleSelectChange"></a-select>
                        </a-form-item>

                        <a-form-item label="First Name">
                            <a-input v-model:value="form.first_name" size="large" placeholder="First Name" />
                        </a-form-item>

                        <a-form-item label="Last Name">
                            <a-input v-model:value="form.last_name" size="large" placeholder="Last Name" />
                        </a-form-item>

                        <a-form-item label="Email">
                            <a-input v-model:value="form.email" size="large" placeholder="Email" />
                        </a-form-item>

                        <a-form-item label="Phone">
                            <a-input v-model:value="form.phone" size="large" placeholder="Phone" />
                        </a-form-item>
                    </a-form>
                </a-modal>
            </div>

            <!-- Detail -->
            <div>
                <a-modal v-model:open="openDetail" title="Company Detail" style="top: 20px" :footer="null">
                    <a-form layout="vertical">
                        <a-form-item label="Company Name">
                            <a-input v-model:value="companyname" size="large" placeholder="Company Name" readonly />
                        </a-form-item>

                        <a-form-item label="Company Email">
                            <a-input v-model:value="companyemail" size="large" placeholder="Company Email" readonly />
                        </a-form-item>

                        <a-form-item label="Company Website">
                            <a-input v-model:value="companywebsite" size="large" placeholder="Company Website"
                                readonly />
                        </a-form-item>
                    </a-form>
                </a-modal>
            </div>
        </div>
    </AppLayout>
</template>