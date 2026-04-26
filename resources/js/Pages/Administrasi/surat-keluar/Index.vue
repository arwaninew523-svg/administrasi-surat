<script setup>
import { ref, computed } from 'vue';
import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout.vue";
import { Head, Link, useForm } from "@inertiajs/vue3";
import Dropdown from '@/Components/Dropdown.vue';
import DropdownLink from '@/Components/DropdownLink.vue';

const props = defineProps({
    surats: Array,
});

const form = useForm({});

// --- FITUR FILTER ---
const searchQuery = ref('');
const filterCategory = ref('all');
const filterStatus = ref('all');

const filteredSurats = computed(() => {
    return props.surats.filter(item => {
        const title = (item.judul || item.namasurat || '').toLowerCase();
        const matchesSearch = title.includes(searchQuery.value.toLowerCase());
        const matchesCategory = filterCategory.value === 'all' || item.kategori === filterCategory.value;
        const status = (item.status || item.verifikasi || 'pending').toLowerCase();
        const matchesStatus = filterStatus.value === 'all' || status === filterStatus.value.toLowerCase();
        
        return matchesSearch && matchesCategory && matchesStatus;
    });
});

// --- LOGIKA DATA ---
const getNomorSurat = (item) => {
    const bulanRomawi = ['I','II','III','IV','V','VI','VII','VIII','IX','X','XI','XII'];
    const date = new Date(item.created_at);
    const bulan = bulanRomawi[date.getMonth()];
    const tahun = date.getFullYear();
    const idPad = String(item.id).padStart(2, '0');
    const kategori = item.kategori ? item.kategori.split('-')[0] : 'SURAT';
    return `0828/${idPad}/${kategori}/18.05.97/071.095/${bulan}/${tahun}`;
};

const formatDate = (dateString) => {
    return new Date(dateString).toLocaleDateString('id-ID', {
        day: 'numeric', month: 'long', year: 'numeric'
    });
};

// --- ACTIONS ---
const deleteSurat = (id) => {
    if (confirm("Hapus surat ini?")) form.delete(`/administrasi/surat-keluar/${id}`);
};
const approveSurat = (id) => {
    if (confirm("Verifikasi surat ini?")) form.patch(`/administrasi/surat-keluar/${id}/approve`);
};
const kirimEmail = (id) => {
    if (confirm("Kirim verifikasi ke Email?")) {
        form.post(`/administrasi/surat-keluar/${id}/kirim-email`, {}, {
            preserveScroll: true, onSuccess: () => alert('Email Terkirim!')
        });
    }
};

const statusClass = (status) => {
    const s = status?.toLowerCase();
    if (s === 'approved' || s === 'terverifikasi') 
        return "bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 border-emerald-500/20";
    if (s === 'pending') 
        return "bg-amber-500/10 text-amber-600 dark:text-amber-400 border-amber-500/20";
    return "bg-gray-500/10 text-gray-600 dark:text-gray-400 border-gray-500/20";
};
</script>

<template>
    <Head title="Administrasi Surat" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center gap-3">
                <div class="p-2 bg-indigo-600 rounded-lg text-white shadow-lg shadow-indigo-200 dark:shadow-none">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                    </svg>
                </div>
                <div>
                    <h2 class="font-black text-xl text-gray-800 dark:text-white leading-tight">Administrasi Surat</h2>
                    <p class="text-xs text-gray-500 dark:text-gray-400 font-medium">Pengelolaan arsip & verifikasi dokumen keluar.</p>
                </div>
            </div>
        </template>

        <div class="py-6 px-4 sm:px-6 bg-gray-50 dark:bg-gray-900 min-h-screen transition-colors duration-300">
            <div class="max-w-7xl mx-auto">

                <div class="mb-6 flex flex-col lg:flex-row gap-4 items-center justify-between bg-white dark:bg-gray-800 p-4 rounded-2xl border border-gray-100 dark:border-gray-700 shadow-sm">
                    
                    <div class="flex flex-wrap items-center gap-3 w-full lg:w-auto">
                        <div class="relative w-full md:w-64">
                            <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-400">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
                            </span>
                            <input v-model="searchQuery" type="text" placeholder="Cari judul surat..." 
                                class="w-full pl-10 pr-4 py-2 bg-gray-50 dark:bg-gray-900 border-none rounded-xl text-sm focus:ring-2 focus:ring-indigo-500 dark:text-white dark:placeholder-gray-500" />
                        </div>

                        <select v-model="filterStatus" class="py-2 bg-gray-50 dark:bg-gray-900 border-none rounded-xl text-sm focus:ring-2 focus:ring-indigo-500 dark:text-white">
                            <option value="all">Semua Status</option>
                            <option value="approved">Approved</option>
                            <option value="pending">Pending</option>
                        </select>
                    </div>

                    <Link href="/administrasi/surat-keluar/create" 
                        class="w-full lg:w-auto px-5 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl font-bold text-sm flex items-center justify-center gap-2 transition-all active:scale-95 shadow-md shadow-indigo-200 dark:shadow-none">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="3" d="M12 4v16m8-8H4" /></svg>
                        Buat Surat
                    </Link>
                </div>

                <div class="hidden md:flex items-center px-8 py-3 bg-white dark:bg-gray-800 rounded-t-2xl border-b dark:border-gray-700 text-[10px] font-black uppercase tracking-widest text-gray-400 dark:text-gray-500">
                    <div class="w-[20%]">Detail Dokumen</div>
                    <div class="w-[40%] text-center">Nomor Surat</div>
                    <div class="w-[15%] text-center">Tanggal</div>
                    <div class="w-[15%] text-center">Status</div>
                    <div class="w-[10%] text-right">Opsi</div>
                </div>

                <div class="flex flex-col">
                    <div v-for="(item, index) in filteredSurats" :key="item.id" 
                        :class="[
                            'flex flex-col md:flex-row md:items-center px-8 py-5 transition-all bg-white dark:bg-gray-800 border-x border-b border-gray-100 dark:border-gray-700 group',
                            index === filteredSurats.length - 1 ? 'rounded-b-2xl shadow-sm' : ''
                        ]">

                        <div class="md:w-[20%] flex items-center gap-4 mb-3 md:mb-0">
                            <div class="w-10 h-10 rounded-xl bg-indigo-50 dark:bg-indigo-900/30 flex items-center justify-center text-indigo-600 dark:text-indigo-400">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z" /></svg>
                            </div>
                            <div class="min-w-0">
                                <h4 class="font-extrabold text-sm text-gray-900 dark:text-gray-100 truncate group-hover:text-indigo-600 dark:group-hover:text-indigo-400 transition-colors">
                                    {{ item.judul || item.namasurat }}
                                </h4>
                                <p class="text-[10px] text-gray-400 dark:text-gray-500 font-bold uppercase tracking-tighter">Tujuan: {{ item.tujuan || '-' }}</p>
                            </div>
                        </div>

                        <div class="md:w-[40%] text-center mb-3 md:mb-0">
                            <span class="px-2.5 py-1 bg-gray-50 dark:bg-gray-900 rounded-lg text-[10px] font-mono font-bold text-gray-500 dark:text-gray-400 border dark:border-gray-700">
                                {{ getNomorSurat(item) }}
                            </span>
                        </div>

                        <div class="md:w-[15%] text-center mb-3 md:mb-0 text-xs font-bold text-gray-500 dark:text-gray-400">
                            {{ formatDate(item.created_at) }}
                        </div>

                        <div class="md:w-[15%] text-center mb-4 md:mb-0">
                            <span :class="[statusClass(item.status || item.verifikasi), 'px-3 py-1 rounded-full text-[9px] font-black uppercase tracking-widest border']">
                                {{ item.status || item.verifikasi || 'Draft' }}
                            </span>
                        </div>

                        <div class="md:w-[10%] flex justify-end">
                            <Dropdown align="right" width="48">
                                <template #trigger>
                                    <button class="p-2 rounded-lg bg-gray-50 dark:bg-gray-900 border dark:border-gray-700 text-gray-400 hover:text-indigo-600 transition-colors">
                                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path d="M10 6a2 2 0 110-4 2 2 0 010 4zM10 12a2 2 0 110-4 2 2 0 010 4zM10 18a2 2 0 110-4 2 2 0 010 4z" /></svg>
                                    </button>
                                </template>
                                <template #content>
                                    <div class="p-1 dark:bg-gray-800">
                                        <DropdownLink :href="`/administrasi/surat-keluar/${item.id}`" class="dark:text-gray-300 dark:hover:bg-gray-700">👀 Detail</DropdownLink>
                                        <button v-if="item.status !== 'approved'" @click="approveSurat(item.id)" class="w-full text-left px-4 py-2 text-sm font-bold text-emerald-600 hover:bg-emerald-50 dark:hover:bg-emerald-900/20 rounded-lg">✅ Verifikasi</button>
                                        <button @click="kirimEmail(item.id)" class="w-full text-left px-4 py-2 text-sm font-bold text-indigo-600 hover:bg-indigo-50 dark:hover:bg-indigo-900/20 rounded-lg">📧 Kirim Email</button>
                                        <DropdownLink :href="`/administrasi/surat-keluar/${item.id}/edit`" class="dark:text-gray-300 dark:hover:bg-gray-700">✏️ Edit</DropdownLink>
                                        <a :href="`/pdf/${item.id}/print`" target="_blank" class="block px-4 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 rounded-lg">🖨️ Cetak PDF</a>
                                        <div class="border-t my-1 dark:border-gray-700"></div>
                                        <button @click="deleteSurat(item.id)" class="w-full text-left px-4 py-2 text-sm font-bold text-red-600 hover:bg-red-50 dark:hover:bg-red-900/20 rounded-lg">🗑️ Hapus</button>
                                    </div>
                                </template>
                            </Dropdown>
                        </div>
                    </div>
                </div>

                <div v-if="filteredSurats.length === 0" class="mt-4 bg-white dark:bg-gray-800 rounded-2xl p-20 text-center border-2 border-dashed border-gray-100 dark:border-gray-700">
                    <div class="flex justify-center mb-3">
                        <svg class="w-12 h-12 text-gray-200 dark:text-gray-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0a2 2 0 01-2 2H6a2 2 0 01-2-2m16 0l-8 8-8-8" /></svg>
                    </div>
                    <p class="text-gray-400 dark:text-gray-500 font-bold">Arsip tidak ditemukan.</p>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>