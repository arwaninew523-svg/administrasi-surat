<script setup>
import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout.vue";
import { Head, Link, useForm } from "@inertiajs/vue3";
import Dropdown from '@/Components/Dropdown.vue';
import DropdownLink from '@/Components/DropdownLink.vue';

const props = defineProps({
    surats: Array,
});

const form = useForm({});

// Nomor Surat
const getNomorSurat = (item) => {
    const bulanRomawi = ['I','II','III','IV','V','VI','VII','VIII','IX','X','XI','XII'];
    const date = new Date(item.created_at);
    const bulan = bulanRomawi[date.getMonth()];
    const tahun = date.getFullYear();
    const idPad = String(item.id).padStart(2, '0');
    const kategori = item.kategori ? item.kategori.split('-')[0] : 'SURAT';

    return `0828/${idPad}/${kategori}/18.05.97/071.095/${bulan}/${tahun}`;
};

// Format Tanggal
const formatDate = (dateString) => {
    return new Date(dateString).toLocaleDateString('id-ID', {
        day: 'numeric',
        month: 'long',
        year: 'numeric'
    });
};

// Actions
const deleteSurat = (id) => {
    if (confirm("Apakah Anda yakin ingin menghapus surat ini?")) {
        form.delete(`/administrasi/surat-keluar/${id}`);
    }
};

const approveSurat = (id) => {
    if (confirm("Setujui dan verifikasi surat ini?")) {
        form.patch(`/administrasi/surat-keluar/${id}/approve`);
    }
};

const kirimEmail = (id) => {
    if (confirm("Kirim permintaan verifikasi ke Email Pak Ali?")) {
        form.post(`/administrasi/surat-keluar/${id}/kirim-email`, {}, {
            preserveScroll: true,
            onSuccess: () => alert('Berhasil! Cek Mailtrap.')
        });
    }
};

// Status Color
const statusClass = (status) => {
    switch (status) {
        case "approved":
        case "Terverifikasi":
            return "bg-emerald-50 text-emerald-700 border-emerald-200 dark:bg-emerald-900/30 dark:text-emerald-400 dark:border-emerald-700";
        case "pending":
            return "bg-amber-50 text-amber-700 border-amber-200 dark:bg-amber-900/30 dark:text-amber-400 dark:border-amber-700";
        default:
            return "bg-slate-50 text-slate-600 border-slate-200 dark:bg-slate-800 dark:text-slate-300 dark:border-slate-700";
    }
};
</script>

<template>
    <Head title="Administrasi Surat Keluar" />

    <AuthenticatedLayout>
        <!-- HEADER -->
        <template #header>
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
                <div>
                    <h2 class="font-black text-2xl text-gray-800 dark:text-gray-200 tracking-tight">
                        Administrasi Surat
                    </h2>
                    <p class="text-sm text-gray-500 dark:text-gray-400 font-medium">
                        Manajemen dokumen dan verifikasi surat keluar.
                    </p>
                </div>

                <Link href="/administrasi/surat-keluar/create" 
                    class="w-full md:w-auto px-6 py-3 rounded-2xl font-bold text-sm text-center transition-all active:scale-95
                           bg-indigo-600 text-white hover:bg-indigo-700
                           shadow-lg shadow-indigo-100 dark:shadow-none">
                    + Buat Surat Baru
                </Link>
            </div>
        </template>

        <!-- CONTENT -->
        <div class="py-12 px-4 sm:px-6 bg-gray-100 dark:bg-gray-900 min-h-screen">
            <div class="max-w-7xl mx-auto">
                
                <!-- HEADER TABLE -->
                <div :class="['hidden md:flex items-center px-8 py-4 rounded-t-3xl mb-1 text-[10px] font-black uppercase tracking-[0.2em]',
                    isDark ? 'bg-gray-900' : 'bg-white'
                ]">
                    <div class="w-[35%]">Detail Dokumen</div>
                    <div class="w-[25%] text-center">Nomor Surat</div>
                    <div class="w-[15%] text-center">Tanggal</div>
                    <div class="w-[15%] text-center">Status</div>
                    <div class="w-[10%] text-right">Opsi</div>
                </div>

                <!-- LIST -->
                <div class="flex flex-col gap-2">
                    <div v-for="item in surats" :key="item.id" 
                        class="flex flex-col md:flex-row md:items-center px-8 py-6 rounded-xl
                               transition-all duration-300 group relative z-0 hover:z-50
                               bg-white border border-gray-100 shadow-sm hover:border-indigo-300
                               dark:bg-gray-800 dark:border-gray-700 dark:hover:border-indigo-500">

                        <div class="absolute inset-y-0 left-0 w-1.5 bg-indigo-500 opacity-0 group-hover:opacity-100 transition-opacity"></div>

                        <!-- DETAIL -->
                        <div class="md:w-[35%] flex items-center gap-4 mb-4 md:mb-0">
                            <div class="w-12 h-12 rounded-2xl bg-indigo-50 dark:bg-indigo-900/40 flex items-center justify-center text-indigo-600 dark:text-indigo-400">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor">
                                    <path stroke-width="2" d="M9 12h6m-6 4h6m2 5H7..." />
                                </svg>
                            </div>

                            <div class="min-w-0">
                                <div class="font-extrabold truncate text-lg tracking-tight
                                            text-gray-900 dark:text-white group-hover:text-indigo-600">
                                    {{ item.judul || item.namasurat }}
                                </div>
                                <div class="text-[11px] uppercase mt-0.5 tracking-wider
                                            text-gray-400 dark:text-gray-500">
                                    Tujuan: {{ item.tujuan || '-' }}
                                </div>
                            </div>
                        </div>

                        <!-- NOMOR -->
                        <div class="md:w-[25%] text-center mb-4 md:mb-0">
                            <span class="inline-block px-3 py-1 rounded-lg text-[11px] font-mono font-bold shadow-sm
                                         bg-gray-50 border border-gray-100 text-gray-600
                                         dark:bg-gray-700 dark:border-gray-600 dark:text-gray-300">
                                {{ getNomorSurat(item) }}
                            </span>
                        </div>

                        <!-- TANGGAL -->
                        <div class="md:w-[15%] text-center mb-4 md:mb-0">
                            <div class="text-sm font-semibold text-gray-500 dark:text-gray-400">
                                {{ formatDate(item.created_at) }}
                            </div>
                        </div>

                        <!-- STATUS -->
                        <div class="md:w-[15%] text-center mb-5 md:mb-0">
                            <span 
                                :class="[statusClass(item.status || item.verifikasi), 'px-4 py-1.5 rounded-full text-[10px] font-black uppercase tracking-widest border shadow-sm']">
                                {{ item.status || item.verifikasi || 'Draft' }}
                            </span>
                        </div>

                        <!-- DROPDOWN -->
                        <div class="md:w-[10%] flex justify-end">
                            <Dropdown align="right" width="48">
                                <template #trigger>
                                    <button class="p-2.5 rounded-xl border transition-all shadow-sm
                                                   bg-slate-50 border-slate-100
                                                   hover:bg-white hover:border-indigo-200
                                                   dark:bg-gray-700 dark:border-gray-600 dark:hover:bg-gray-600">
                                        ⋮
                                    </button>
                                </template>

                                <template #content>
                                    <div class="p-1 dark:bg-gray-800">

                                        <DropdownLink :href="`/administrasi/surat-keluar/${item.id}`">
                                            👀 Detail Surat
                                        </DropdownLink>

                                        <button v-if="item.status !== 'approved'"
                                            @click="approveSurat(item.id)"
                                            class="w-full px-4 py-2 text-sm font-bold text-emerald-600 hover:bg-emerald-50 dark:hover:bg-emerald-900/30 rounded-lg">
                                            ✅ Verifikasi
                                        </button>

                                        <button @click="kirimEmail(item.id)"
                                            class="w-full px-4 py-2 text-sm font-bold text-indigo-600 hover:bg-indigo-50 dark:hover:bg-indigo-900/30 rounded-lg">
                                            📧 Kirim Email
                                        </button>

                                        <DropdownLink :href="`/administrasi/surat-keluar/${item.id}/edit`">
                                            ✏️ Edit
                                        </DropdownLink>

                                        <a :href="`/pdf/${item.id}/print`" target="_blank"
                                           class="block px-4 py-2 text-sm hover:bg-gray-100 dark:hover:bg-gray-700 rounded-lg">
                                            🖨️ Cetak PDF
                                        </a>

                                        <div class="border-t my-1 dark:border-gray-700"></div>

                                        <button @click="deleteSurat(item.id)"
                                            class="w-full px-4 py-2 text-sm font-bold text-red-600 hover:bg-red-50 dark:hover:bg-red-900/30 rounded-lg">
                                            🗑️ Hapus
                                        </button>
                                    </div>
                                </template>
                            </Dropdown>
                        </div>
                    </div>
                </div>

                <!-- EMPTY -->
                <div v-if="surats.length === 0"
                    class="mt-4 rounded-3xl p-24 text-center border-2 border-dashed
                           bg-white border-gray-100
                           dark:bg-gray-800 dark:border-gray-700">

                    <h3 :class="['font-bold',
                        isDark ? 'text-white' : 'text-gray-900'
                    ]">
                        Arsip Masih Kosong
                    </h3>

                    <p class="text-sm text-gray-400 dark:text-gray-500 mt-1">
                        Surat akan muncul di sini.
                    </p>
                </div>

            </div>
        </div>
    </AuthenticatedLayout>
</template>