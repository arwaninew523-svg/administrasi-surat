<script setup>
import { ref, computed } from 'vue';
import { useForm, router } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';

const props = defineProps({
    users: Array,
    roles: Array
});

const isModalOpen = ref(false);
const isEditMode = ref(false);
const selectedUserId = ref(null);

// State untuk Filter & Pencarian
const searchQuery = ref('');
const selectedRoleFilter = ref('');

const form = useForm({
    name: '',
    idstaf: '',
    username: '',
    email: '',
    jabatan: '',
    password: '',
    role: '',
    foto: null,
});

// Logic Filtering
const filteredUsers = computed(() => {
    return props.users.filter(user => {
        const searchTerm = searchQuery.value.toLowerCase();
        const matchesSearch = 
            user.name.toLowerCase().includes(searchTerm) || 
            user.username.toLowerCase().includes(searchTerm) ||
            (user.idstaf && user.idstaf.toLowerCase().includes(searchTerm));
        
        const matchesRole = selectedRoleFilter.value === '' || 
                           user.roles[0]?.name === selectedRoleFilter.value;

        return matchesSearch && matchesRole;
    });
});

const openModal = () => {
    isEditMode.value = false;
    form.reset();
    isModalOpen.value = true;
};

const closeModal = () => {
    isModalOpen.value = false;
    form.reset();
};

const submit = () => {
    if (isEditMode.value) {
        form.transform((data) => ({
            ...data,
            _method: 'put',
        })).post(route('administrasi.users.update', selectedUserId.value), {
            forceFormData: true,
            onSuccess: () => closeModal(),
        });
    } else {
        form.post(route('administrasi.users.store'), {
            onSuccess: () => closeModal(),
        });
    }
};

const editUser = (user) => {
    isEditMode.value = true;
    selectedUserId.value = user.id;
    
    form.name = user.name;
    form.idstaf = user.idstaf;
    form.username = user.username;
    form.email = user.email;
    form.jabatan = user.jabatan;
    form.role = user.roles[0]?.name || '';
    form.foto = null;
    form.password = ''; 
    
    isModalOpen.value = true;
};

const deleteUser = (id) => {
    if (confirm('Yakin ingin menghapus user ini?')) {
        router.delete(route('administrasi.users.destroy', id));
    }
};
</script>

<template>
    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center gap-3">
                <div class="p-2 bg-indigo-600 rounded-lg text-white shadow-lg shadow-indigo-200 dark:shadow-none">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                    </svg>
                </div>
                <div>
                    <h1 class="font-black text-xl text-gray-800 dark:text-white leading-tight">Manajemen Pengguna</h1>
                    <p class="text-xs text-gray-500 dark:text-gray-400 font-medium">Kelola staf dan hak akses perpustakaan.</p>
                </div>
            </div>
        </template>
        
        <div class="py-12 px-4 bg-gray-50 dark:bg-gray-950 min-h-screen transition-colors duration-300">
            <div class="max-w-7xl mx-auto">
                
                <div class="mb-6 flex flex-col lg:flex-row gap-4 items-center justify-between bg-white dark:bg-gray-800 p-4 rounded-2xl border border-gray-100 dark:border-gray-700 shadow-sm">
                    <div class="flex flex-col md:flex-row gap-3 flex-1">
                        <div class="relative flex-1 group">
                            <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <svg class="h-4 w-4 text-gray-400 group-focus-within:text-blue-500 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                </svg>
                            </span>
                            <input v-model="searchQuery" type="text" placeholder="Cari nama, username, atau ID..." 
                                class="block w-full pl-10 pr-3 py-2.5 border-none bg-white dark:bg-gray-900 text-gray-900 dark:text-white rounded-xl shadow-sm focus:ring-2 focus:ring-blue-500 text-sm transition-all">
                        </div>

                        <div class="relative min-w-[180px]">
                            <select v-model="selectedRoleFilter" 
                                class="block w-full text-center cursor-pointer py-2.5 border-none bg-white dark:bg-gray-900 text-gray-900 dark:text-white rounded-xl shadow-sm focus:ring-2 focus:ring-blue-500 text-sm transition-all appearance-none">
                                <option value="">Semua Role</option>
                                <option v-for="role in roles" :key="role.id" :value="role.name" class="cursor-pointer">
                                    {{ role.name.toUpperCase() }}
                                </option>
                            </select>
                        </div>
                    </div>

                    <button @click="openModal" class="px-6 py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-xl shadow-lg shadow-blue-200 dark:shadow-none transition-all active:scale-95 whitespace-nowrap">
                        Tambah User
                    </button>
                </div>

                <div v-if="filteredUsers.length > 0" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    <div v-for="user in filteredUsers" :key="user.id" class="bg-white dark:bg-gray-900 rounded-3xl p-6 shadow-sm border border-gray-100 dark:border-gray-800 hover:shadow-md transition-all relative overflow-hidden group">
                        <div :class="{'bg-purple-500': user.roles[0]?.name === 'pimpinan', 'bg-blue-500': user.roles[0]?.name === 'admin', 'bg-gray-400': user.roles[0]?.name === 'petugas'}" 
                             class="absolute top-0 right-0 w-24 h-24 -mr-12 -mt-12 rounded-full opacity-10 group-hover:scale-150 transition-transform duration-500"></div>

                        <div class="relative z-10">
                            <div class="flex justify-between items-start mb-4">
                                <div class="w-16 h-16 rounded-2xl bg-gray-100 dark:bg-gray-800 flex items-center justify-center overflow-hidden border-2 border-white dark:border-gray-700 shadow-sm">
                                    <img v-if="user.foto && user.foto !== 'default.png'" :src="'/storage/' + user.foto" class="w-full h-full object-cover" />
                                    <span v-else class="text-gray-400 dark:text-gray-500 font-bold text-2xl uppercase">{{ user.name.charAt(0) }}</span>
                                </div>
                                <span :class="{'bg-purple-100 text-purple-700 dark:bg-purple-900/30 dark:text-purple-400': user.roles[0]?.name === 'pimpinan', 'bg-blue-100 text-blue-700 dark:bg-blue-900/30 dark:text-blue-400': user.roles[0]?.name === 'admin', 'bg-gray-100 text-gray-600 dark:bg-gray-800 dark:text-gray-400': user.roles[0]?.name === 'petugas'}" 
                                      class="px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-widest">
                                    {{ user.roles[0]?.name || 'No Role' }}
                                </span>
                            </div>

                            <div class="mb-6">
                                <h3 class="font-black text-gray-800 dark:text-gray-100 text-lg leading-tight">{{ user.name }}</h3>
                                <p class="text-xs font-bold text-blue-600 dark:text-blue-400 uppercase">{{ user.jabatan || 'Staf' }}</p>
                                <p class="text-sm text-gray-500 dark:text-gray-400 mt-2">ID: {{ user.idstaf || '-' }} | @{{ user.username }}</p>
                            </div>

                            <div class="flex gap-2 pt-4 border-t border-gray-50 dark:border-gray-800">
                                <button @click="editUser(user)" class="flex-1 py-2 rounded-xl bg-gray-50 dark:bg-gray-800 text-gray-600 dark:text-gray-300 font-bold text-xs hover:bg-blue-50 dark:hover:bg-blue-900/30 hover:text-blue-600 dark:hover:text-blue-400 transition-colors">EDIT</button>
                                <button @click="deleteUser(user.id)" class="flex-1 py-2 rounded-xl bg-gray-50 dark:bg-gray-800 text-gray-400 dark:text-gray-500 font-bold text-xs hover:bg-red-50 dark:hover:bg-red-900/30 hover:text-red-500 dark:hover:text-red-400 transition-colors">HAPUS</button>
                            </div>
                        </div>
                    </div>
                </div>

                <div v-else class="flex flex-col items-center justify-center py-20 bg-white dark:bg-gray-900 rounded-3xl border-2 border-dashed border-gray-100 dark:border-gray-800">
                    <div class="p-4 bg-gray-50 dark:bg-gray-800 rounded-full mb-4">
                        <svg class="w-8 h-8 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>
                    <p class="text-gray-500 dark:text-gray-400 font-bold">User tidak ditemukan</p>
                    <p class="text-xs text-gray-400">Coba gunakan kata kunci atau filter lain.</p>
                </div>
            </div>

            <div v-if="isModalOpen" class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 backdrop-blur-sm p-4 overflow-y-auto">
                <div class="bg-white dark:bg-gray-900 rounded-3xl w-full max-w-lg p-8 shadow-2xl my-auto border border-transparent dark:border-gray-800">
                    <h2 class="text-2xl font-black text-gray-800 dark:text-white mb-6">{{ isEditMode ? 'Edit User' : 'User Baru' }}</h2>
                    <form @submit.prevent="submit" class="grid grid-cols-2 gap-4">
                        
                        <div class="col-span-2">
                            <label class="block text-xs font-bold text-gray-900 dark:text-gray-300 uppercase mb-1">Nama Lengkap</label>
                            <input v-model="form.name" type="text" class="w-full rounded-xl text-gray-900 dark:text-white border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-800 focus:ring-blue-500" required>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-900 dark:text-gray-300 uppercase mb-1">ID Staf</label>
                            <input v-model="form.idstaf" type="text" class="w-full text-gray-900 dark:text-white rounded-xl border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-800 focus:ring-blue-500">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-900 dark:text-gray-300 uppercase mb-1">Username</label>
                            <input v-model="form.username" type="text" class="w-full text-gray-900 dark:text-white rounded-xl border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-800 focus:ring-blue-500" required>
                        </div>
                        <div class="col-span-2">
                            <label class="block text-xs font-bold text-gray-900 dark:text-gray-300 uppercase mb-1">Email</label>
                            <input v-model="form.email" type="email" class="w-full text-gray-900 dark:text-white rounded-xl border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-800 focus:ring-blue-500" required>
                        </div>
                        <div class="col-span-2">
                            <label class="block text-xs font-bold text-gray-900 dark:text-gray-300 uppercase mb-1">Jabatan</label>
                            <input v-model="form.jabatan" type="text" class="w-full text-gray-900 dark:text-white rounded-xl border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-800 focus:ring-blue-500" required>
                        </div>
                        
                        <div class="col-span-2">
                            <label class="block text-xs font-bold text-gray-900 dark:text-gray-300 uppercase mb-1">Foto Profil</label>
                            <input type="file" @input="form.foto = $event.target.files[0]" class="w-full text-sm text-gray-500 dark:text-gray-400 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:bg-blue-50 dark:file:bg-blue-900/50 file:text-blue-700 dark:file:text-blue-300 hover:file:bg-blue-100" />
                        </div>

                        <div class="col-span-1">
                            <label class="block text-xs font-bold text-gray-900 dark:text-gray-300 uppercase mb-1">Password</label>
                            <input v-model="form.password" type="password" class="w-full text-gray-900 dark:text-white rounded-xl border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-800 focus:ring-blue-500" :required="!isEditMode">
                        </div>
                        <div class="col-span-1">
                            <label class="block text-xs font-bold text-gray-900 dark:text-gray-300 uppercase mb-1">Role</label>
                            <select v-model="form.role" class="w-full text-gray-900 dark:text-white rounded-xl border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-800 focus:ring-blue-500" required>
                                <option value="" disabled>Pilih Role</option>
                                <option v-for="role in roles" :key="role.id" :value="role.name">{{ role.name.toUpperCase() }}</option>
                            </select>
                        </div>
                        
                        <div class="flex gap-3 mt-6 col-span-2">
                            <button type="button" @click="closeModal" class="flex-1 py-3 font-bold text-gray-500 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-800 rounded-xl transition-colors">Batal</button>
                            <button type="submit" :disabled="form.processing" class="flex-1 py-3 font-bold bg-blue-600 text-white rounded-xl shadow-lg hover:bg-blue-700 disabled:opacity-50 transition-all">
                                {{ isEditMode ? 'Update' : 'Simpan' }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>