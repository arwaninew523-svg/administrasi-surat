<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, router } from '@inertiajs/vue3';

// PROPS
const props = defineProps({
    stats: Object
});

// DATA
const categories = [
    { name: 'Total Arsip', key: 'total_arsip', color: 'bg-slate-800', icon: 'M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4' },
    { name: 'A.1-Keputusan Kepala Perpustakaan', key: 'keputusan', color: 'bg-blue-600', icon: 'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z' },
    { name: 'A.2-Internal Perpustakaan', key: 'internal', color: 'bg-purple-600', icon: 'M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z' },
    { name: 'A.3-Universitas', key: 'universitas', color: 'bg-emerald-600', icon: '' },
    { name: "A.4-Ma'had", key: 'mahad', color: 'bg-orange-600', icon: '' },
    { name: "A.5-External Ma'had", key: 'ext_mahad', color: 'bg-red-600', icon: '' },
    { name: "A.6-Anggaran Rutin", key: 'rutin', color: 'bg-cyan-600', icon: '' },
    { name: "A.7-Anggaran Non Rutin", key: 'non_rutin', color: 'bg-pink-600', icon: '' },
    { name: "A.8-Non Anggaran (Fotocopy)", key: 'fotocopy', color: 'bg-teal-600', icon: '' },
    { name: "A.9-Non Anggaran (Rental)", key: 'rental', color: 'bg-indigo-600', icon: '' },
    { name: "A.10-Rekom Khusus", key: 'khusus', color: 'bg-yellow-600', icon: '' },
    { name: "A.11-Laporan Kegiatan", key: 'laporan', color: 'bg-gray-600', icon: '' },
];

// ROUTE
const goToArchive = (categoryName) => {
    const params = categoryName === 'Total Arsip' ? {} : { search: categoryName };
    router.get('/administrasi/surat-keluar', params);
};

</script>

<template>
    <Head title="Dashboard" />

    <AuthenticatedLayout>
        <!-- HEADER -->
        <template #header>
            <div class="flex items-center justify-between w-full">
                <h2 class="text-xl font-bold text-gray-800 dark:text-gray-200">
                    Dashboard Administrasi
                </h2>
            </div>
        </template>


        <!-- CONTENT -->
        <div class="py-12 bg-gray-100 dark:bg-gray-900 min-h-screen transition">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">

                <!-- WELCOME -->
                <div class="mb-8 rounded-2xl border
                            border-gray-100 dark:border-indigo-900
                            bg-indigo-900 dark:bg-indigo-700
                            shadow-sm">
                    <div class="p-8 flex justify-between text-white">
                        <div>
                            <h3 class="text-2xl font-bold">
                                Selamat Datang, {{ $page.props.auth.user.name }}! 👋
                            </h3>
                            <p class="mt-1 text-indigo-100 opacity-90">
                                Ringkasan arsip surat yang telah disetujui.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- GRID -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                    <div 
                        v-for="cat in categories" 
                        :key="cat.key"
                        @click="goToArchive(cat.name)"
                        class="group relative p-6 rounded-2xl cursor-pointer overflow-hidden
                               transition-all duration-300
                               bg-white dark:bg-gray-800
                               border border-gray-100 dark:border-gray-700
                               hover:shadow-xl hover:-translate-y-1"
                    >
                        <!-- ICON BG -->
                        <div class="absolute -right-2 -bottom-2 opacity-5
                                    text-gray-900 dark:text-white
                                    transition-transform duration-500
                                    group-hover:scale-150 group-hover:rotate-12">
                            <svg class="w-24 h-24" fill="currentColor" viewBox="0 0 24 24">
                                <path :d="cat.icon" />
                            </svg>
                        </div>

                        <!-- CONTENT -->
                        <div class="relative z-10">
                            <div :class="`w-12 h-12 rounded-xl ${cat.color} flex items-center justify-center text-white mb-4 shadow-lg`">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" :d="cat.icon" />
                                </svg>
                            </div>

                            <p class="text-sm font-semibold uppercase tracking-wider
                                      text-gray-400 dark:text-gray-500">
                                {{ cat.name }}
                            </p>

                            <div class="flex items-baseline gap-2">
                                <h4 class="text-4xl font-black mt-1
                                           text-gray-800 dark:text-white">
                                    {{ stats ? stats[cat.key] : 0 }}
                                </h4>
                                <span class="text-sm font-medium
                                             text-gray-400 dark:text-gray-500">
                                    Surat
                                </span>
                            </div>

                            <div class="mt-4 flex items-center text-xs font-bold
                                        text-gray-400 dark:text-gray-500
                                        group-hover:text-blue-600 dark:group-hover:text-blue-400 transition">
                                LIHAT DETAIL 
                                <svg class="w-4 h-4 ml-1 transform group-hover:translate-x-1 transition-transform"
                                     fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path d="M13 7l5 5m0 0l-5 5m5-5H6"
                                          stroke-width="2"
                                          stroke-linecap="round"
                                          stroke-linejoin="round"/>
                                </svg>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </AuthenticatedLayout>
</template>