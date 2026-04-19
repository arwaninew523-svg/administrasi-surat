<script setup>
import MainLayouts from '@/Layouts/MainLayouts.vue'; // Pastikan path ini benar!
import { Head, Link } from '@inertiajs/vue3';

// Asumsikan data ini dikirim dari Controller, jika belum, kita buat dummy dulu
const props = defineProps({
    stats: Object,
    recentSurat: Array, // Data surat terbaru
});

// Dummy Data jika Controller belum siap
const dummyRecentSurat = [
    { id: 1, no_surat: '001/UN/.../2023', perihal: 'Permohonan Buku Baru', tanggal: '20 Okt 2023', status: 'approved' },
    { id: 2, no_surat: '002/UN/.../2023', perihal: 'Undangan Rapat Internal', tanggal: '19 Okt 2023', status: 'pending' },
    { id: 3, no_surat: '003/UN/.../2023', perihal: 'Pemberitahuan Denda', tanggal: '18 Okt 2023', status: 'rejected' },
];

const getStatusBadge = (status) => {
    switch (status) {
        case 'approved': return 'bg-emerald-100 text-emerald-800 dark:bg-emerald-900 dark:text-emerald-200';
        case 'pending': return 'bg-amber-100 text-amber-800 dark:bg-amber-900 dark:text-amber-200';
        case 'rejected': return 'bg-rose-100 text-rose-800 dark:bg-rose-900 dark:text-rose-200';
        default: return 'bg-gray-100 text-gray-800';
    }
};
</script>

<template>
    <Head title="Pusat Administrasi Surat" />

    <MainLayouts>
        <template #header>
            <h2 class="text-2xl font-black text-gray-900 dark:text-white leading-tight">
                Pusat Administrasi Surat Perpustakaan
            </h2>
        </template>

        <div class="py-8">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">
                
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="md:col-span-2 p-8 bg-white dark:bg-gray-800 rounded-3xl shadow-sm border border-gray-100 dark:border-gray-700 flex items-center justify-between overflow-hidden relative group">
                        <div class="absolute -right-10 -bottom-10 w-40 h-40 bg-blue-50 dark:bg-gray-700 rounded-full opacity-50 group-hover:scale-110 transition-transform duration-500"></div>
                        
                        <div class="relative z-10">
                            <h1 class="text-3xl font-extrabold text-gray-900 dark:text-white">
                                Selamat Datang, {{ $page.props.auth.user.name }}! 👋
                            </h1>
                            <p class="text-gray-600 dark:text-gray-400 mt-2 max-w-lg">
                                Siap untuk mengelola surat perpustakaan hari ini? Gunakan panel ini untuk membuat, mengarsipkan, atau meninjau persetujuan surat dengan cepat.
                            </p>
                        </div>
                        <img src="/galery/logo/logo perpus.png" alt="Library Logo" class="w-24 h-24 opacity-20 dark:opacity-10 relative z-10">
                    </div>

                    <div class="p-8 bg-blue-600 dark:bg-indigo-700 rounded-3xl shadow-xl text-white flex flex-col justify-between">
                        <div class="flex justify-between items-start mb-4">
                            <span class="text-xs font-black uppercase tracking-widest opacity-80">Total Surat Keluar</span>
                            <svg class="w-8 h-8 opacity-60" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        </div>
                        <div class="flex items-baseline gap-2">
                            <h4 class="text-6xl font-black">{{ props.stats?.total_arsip || 0 }}</h4>
                            <span class="text-sm font-medium opacity-80">Arsip Surat</span>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                    <h3 class="col-span-1 md:col-span-2 lg:col-span-4 text-xl font-bold text-gray-800 dark:text-gray-200">Aksi Cepat Administrasi</h3>
                    
                    <Link href="/administrasi/surat-keluar/create" class="group p-6 bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 hover:border-blue-100 dark:hover:border-indigo-900 hover:shadow-lg transition-all">
                        <div class="w-14 h-14 rounded-2xl bg-blue-50 dark:bg-gray-700 flex items-center justify-center text-blue-600 dark:text-indigo-400 mb-5 group-hover:scale-110 transition-transform">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        </div>
                        <h4 class="font-bold text-gray-900 dark:text-white">Buat Surat Baru</h4>
                        <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Formulir pembuatan surat keluar perpustakaan.</p>
                    </Link>

                    <Link href="/administrasi/surat-keluar" class="group p-6 bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 hover:border-emerald-100 dark:hover:border-emerald-900 hover:shadow-lg transition-all">
                        <div class="w-14 h-14 rounded-2xl bg-emerald-50 dark:bg-gray-700 flex items-center justify-center text-emerald-600 dark:text-emerald-400 mb-5 group-hover:scale-110 transition-transform">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        </div>
                        <h4 class="font-bold text-gray-900 dark:text-white">Lihat Arsip Surat</h4>
                        <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Daftar semua surat keluar yang telah diarsipkan.</p>
                    </Link>

                    <Link v-if="$page.props.auth.user.roles[0] === 'admin'" href="/administrasi/users" class="group p-6 bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 hover:border-purple-100 dark:hover:border-purple-900 hover:shadow-lg transition-all">
                        <div class="w-14 h-14 rounded-2xl bg-purple-50 dark:bg-gray-700 flex items-center justify-center text-purple-600 dark:text-purple-400 mb-5 group-hover:scale-110 transition-transform">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        </div>
                        <h4 class="font-bold text-gray-900 dark:text-white">Kelola Staf</h4>
                        <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Manajemen hak akses petugas perpustakaan.</p>
                    </Link>

                    <Link href="/profile" class="group p-6 bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 hover:border-amber-100 dark:hover:border-amber-900 hover:shadow-lg transition-all">
                        <div class="w-14 h-14 rounded-2xl bg-amber-50 dark:bg-gray-700 flex items-center justify-center text-amber-600 dark:text-amber-400 mb-5 group-hover:scale-110 transition-transform">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        </div>
                        <h4 class="font-bold text-gray-900 dark:text-white">Profil Saya</h4>
                        <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Ubah kata sandi atau perbarui foto profil.</p>
                    </Link>
                </div>

                <div class="p-8 bg-white dark:bg-gray-800 rounded-3xl shadow-sm border border-gray-100 dark:border-gray-700">
                    <div class="flex items-center justify-between mb-6">
                        <h3 class="text-xl font-bold text-gray-800 dark:text-gray-200">Arsip Surat Terbaru</h3>
                        <Link href="/administrasi/surat-keluar" class="text-sm font-bold text-blue-600 dark:text-indigo-400 hover:underline">Lihat Semua</Link>
                    </div>

                    <div class="space-y-3">
                        <div v-for="surat in props.recentSurat || dummyRecentSurat" :key="surat.id" class="p-5 rounded-2xl bg-gray-50 dark:bg-gray-900 flex items-center gap-5 hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors">
                            <div class="w-12 h-12 flex-shrink-0 rounded-full bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-600 flex items-center justify-center text-gray-400">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-black text-gray-900 dark:text-white truncate">{{ surat.perihal }}</p>
                                <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5 truncate">{{ surat.no_surat }} | {{ surat.tanggal }}</p>
                            </div>
                            <div :class="`px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-widest ${getStatusBadge(surat.status)}` ">
                                {{ surat.status }}
                            </div>
                            <Link :href="`/administrasi/surat-keluar/${surat.id}`" class="text-gray-400 hover:text-blue-600 p-2">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M9 5l7 7-7 7" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            </Link>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </MainLayouts>
</template>