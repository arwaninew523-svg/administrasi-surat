<script setup>
import { ref } from 'vue';
import { useForm, router } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';

const props = defineProps({
    users: Array,
    roles: Array
});

const isModalOpen = ref(false);
const isEditMode = ref(false);
const selectedUserId = ref(null);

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
        // Spoofing PUT method untuk upload file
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
    form.foto = null; // Reset input file saat edit modal dibuka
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
    <div class="py-12 px-4 bg-gray-50 min-h-screen">
        <div class="max-w-7xl mx-auto">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
                <div>
                    <h1 class="text-3xl font-extrabold text-gray-900">Manajemen Pengguna</h1>
                    <p class="text-gray-500 mt-1">Kelola staf dan hak akses perpustakaan.</p>
                </div>
                <button @click="openModal" class="px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-xl shadow-lg transition-all active:scale-95">
                    Tambah User
                </button>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <div v-for="user in users" :key="user.id" class="bg-white rounded-3xl p-6 shadow-sm border border-gray-100 hover:shadow-md transition-all relative overflow-hidden group">
                    <div :class="{'bg-purple-500': user.roles[0]?.name === 'pimpinan', 'bg-blue-500': user.roles[0]?.name === 'admin', 'bg-gray-400': user.roles[0]?.name === 'petugas'}" 
                         class="absolute top-0 right-0 w-24 h-24 -mr-12 -mt-12 rounded-full opacity-10 group-hover:scale-150 transition-transform duration-500"></div>

                    <div class="relative z-10">
                        <div class="flex justify-between items-start mb-4">
                            <div class="w-16 h-16 rounded-2xl bg-gray-100 flex items-center justify-center overflow-hidden border-2 border-white shadow-sm">
                                <img v-if="user.foto && user.foto !== 'default.png'" :src="'/storage/' + user.foto" class="w-full h-full object-cover" />
                                <span v-else class="text-gray-400 font-bold text-2xl uppercase">{{ user.name.charAt(0) }}</span>
                            </div>
                            <span :class="{'bg-purple-100 text-purple-700': user.roles[0]?.name === 'pimpinan', 'bg-blue-100 text-blue-700': user.roles[0]?.name === 'admin', 'bg-gray-100 text-gray-600': user.roles[0]?.name === 'petugas'}" 
                                  class="px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-widest">
                                {{ user.roles[0]?.name || 'No Role' }}
                            </span>
                        </div>

                        <div class="mb-6">
                            <h3 class="font-black text-gray-800 text-lg leading-tight">{{ user.name }}</h3>
                            <p class="text-xs font-bold text-blue-600 uppercase">{{ user.jabatan || 'Staf' }}</p>
                            <p class="text-sm text-gray-500 mt-2">ID: {{ user.idstaf || '-' }} | @{{ user.username }}</p>
                        </div>

                        <div class="flex gap-2 pt-4 border-t border-gray-50">
                            <button @click="editUser(user)" class="flex-1 py-2 rounded-xl bg-gray-50 text-gray-600 font-bold text-xs hover:bg-blue-50 hover:text-blue-600 transition-colors">EDIT</button>
                            <button @click="deleteUser(user.id)" class="flex-1 py-2 rounded-xl bg-gray-50 text-gray-400 font-bold text-xs hover:bg-red-50 hover:text-red-500 transition-colors">HAPUS</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div v-if="isModalOpen" class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-sm p-4 overflow-y-auto">
            <div class="bg-white rounded-3xl w-full max-w-lg p-8 shadow-2xl my-auto">
                <h2 class="text-2xl font-black text-gray-800 mb-6">{{ isEditMode ? 'Edit User' : 'User Baru' }}</h2>
                <form @submit.prevent="submit" class="grid grid-cols-2 gap-4">
                    <div class="col-span-2">
                        <label class="block text-xs font-bold text-gray-900 uppercase mb-1">Nama Lengkap</label>
                        <input v-model="form.name" type="text" class="w-full rounded-xl text-gray-900 border-gray-200 bg-gray-50" required>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-900 uppercase mb-1">ID Staf</label>
                        <input v-model="form.idstaf" type="text" class="w-full text-gray-900 rounded-xl border-gray-200 bg-gray-50">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-900 uppercase mb-1">Username</label>
                        <input v-model="form.username" type="text" class="w-full text-gray-900 rounded-xl border-gray-200 bg-gray-50" required>
                    </div>
                    <div class="col-span-2">
                        <label class="block text-xs font-bold text-gray-900 uppercase mb-1">Email</label>
                        <input v-model="form.email" type="email" class="w-full text-gray-900 rounded-xl border-gray-200 bg-gray-50" required>
                    </div>
                    <div class="col-span-2">
                        <label class="block text-xs font-bold text-gray-900 uppercase mb-1">Jabatan</label>
                        <input v-model="form.jabatan" type="text" class="w-full text-gray-900 rounded-xl border-gray-200 bg-gray-50" required>
                    </div>
                    
                    <div class="col-span-2">
                        <label class="block text-xs font-bold text-gray-900 uppercase mb-1">Foto Profil</label>
                        <input type="file" @input="form.foto = $event.target.files[0]" class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100" />
                    </div>

                    <div class="col-span-1">
                        <label class="block text-xs font-bold text-gray-900 uppercase mb-1">Password</label>
                        <input v-model="form.password" type="password" class="w-full text-gray-900 rounded-xl border-gray-200 bg-gray-50" :required="!isEditMode">
                    </div>
                    <div class="col-span-1">
                        <label class="block text-xs font-bold text-gray-900 uppercase mb-1">Role</label>
                        <select v-model="form.role" class="w-full text-gray-900 rounded-xl border-gray-200 bg-gray-50" required>
                            <option value="" disabled>Pilih Role</option>
                            <option v-for="role in roles" :key="role.id" :value="role.name">{{ role.name.toUpperCase() }}</option>
                        </select>
                    </div>
                    <div class="flex gap-3 mt-6 col-span-2">
                        <button type="button" @click="closeModal" class="flex-1 py-3 font-bold text-gray-500 hover:bg-gray-100 rounded-xl">Batal</button>
                        <button type="submit" :disabled="form.processing" class="flex-1 py-3 font-bold bg-blue-600 text-white rounded-xl shadow-lg hover:bg-blue-700">
                            {{ isEditMode ? 'Update' : 'Simpan' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    </AuthenticatedLayout>
</template>