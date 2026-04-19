<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, useForm, Link } from '@inertiajs/vue3';

const form = useForm({
    kategori: '',
    namasurat: '',
    tujuan_nama: '',
    tujuan_jabatan: '',
    tempat: '',
    lampiran: '',
    isi_paragraf: [{ teks: '' }] 
});

const addParagraf = () => {
    form.isi_paragraf.push({ teks: '' });
};

const removeParagraf = (index) => {
    form.isi_paragraf.splice(index, 1);
};

const submit = () => {
    form.post('/administrasi/surat-keluar');
};
</script>

<template>
    <Head title="Tambah Surat Keluar" />

    <AuthenticatedLayout>
        <div class="min-h-screen bg-gray-50 dark:bg-gray-900 py-8 px-4 sm:px-6 lg:px-8 transition-colors">
            
            <!-- HEADER -->
            <div class="max-w-5xl mx-auto mb-8">
                <h1 class="text-2xl font-bold text-gray-900 dark:text-gray-100">Tambah Surat Keluar</h1>
                <nav class="flex mt-2 text-sm text-gray-500 dark:text-gray-400">
                    <Link href="/dashboard" class="hover:text-blue-600">Beranda</Link>
                    <span class="mx-2">/</span>
                    <Link href="/administrasi/surat-keluar" class="hover:text-blue-600">Surat Keluar</Link>
                    <span class="mx-2">/</span>
                    <span class="text-gray-400 dark:text-gray-500">Tambah</span>
                </nav>
            </div>

            <div class="max-w-5xl mx-auto">
                
                <!-- HEADER CARD -->
                <div class="relative bg-white dark:bg-gray-800 rounded-xl shadow-sm overflow-hidden mb-6 border border-gray-100 dark:border-gray-700">
                    
                    <div class="absolute inset-0 opacity-10 pointer-events-none" 
                        :style="{ backgroundImage: `url('/admin/assets/media/santri/gerbang.png')`, backgroundSize: '200px', backgroundPosition: 'right center', backgroundRepeat: 'no-repeat' }">
                    </div>
                    
                    <div class="relative p-8 flex items-center gap-5">
                        <div class="w-14 h-14 bg-blue-50 dark:bg-blue-900/30 rounded-full flex items-center justify-center border border-blue-100 dark:border-blue-800 text-blue-600 dark:text-blue-400">
                            📄
                        </div>
                        <div>
                            <h2 class="text-xl font-bold text-gray-800 dark:text-gray-100">Surat Keluar</h2>
                            <p class="text-gray-500 dark:text-gray-400 font-medium">
                                Perpustakaan Ibrahimy 
                                <span class="mx-2 text-gray-300 dark:text-gray-600">|</span> 
                                Input Dokumen Baru
                            </p>
                        </div>
                    </div>

                    <div class="px-8 border-t border-gray-100 dark:border-gray-700 flex gap-6">
                        <Link href="/administrasi/surat-keluar" class="py-4 text-sm font-semibold text-gray-500 dark:text-gray-400 border-b-2 border-transparent hover:text-blue-600">
                            Surat
                        </Link>
                        <span class="py-4 text-sm font-semibold text-blue-600 border-b-2 border-blue-600">
                            Tambah
                        </span>
                    </div>
                </div>

                <!-- FORM -->
                <form @submit.prevent="submit" class="space-y-6">
                    
                    <!-- IDENTITAS -->
                    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden">
                        <div class="p-6 border-b border-gray-50 dark:border-gray-700">
                            <h3 class="text-lg font-bold text-gray-800 dark:text-gray-100">Identitas Surat</h3>
                        </div>
                        
                        <div class="p-8 space-y-6">
                            
                            <!-- KATEGORI -->
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-center">
                                <label class="text-sm font-semibold text-gray-700 dark:text-gray-300">Kategori Surat</label>
                                <div class="md:col-span-2">
                                    <select v-model="form.kategori"
                                        class="w-full rounded-lg p-2 border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100">
                                        <option value="">Pilih Kategori</option>
                                        <option value="A.1-Keputusan Kepala Perpustakaan">A.1-Keputusan Kepala Perpustakaan</option>
                                        <option value="A.2-Internal Perpustakaan">A.2-Internal Perpustakaan</option>
                                        <option value="A.3-Universitas">A.3-Universitas</option>
                                        <option value="A.4-Ma'had">A.4-Ma'had</option>
                                    </select>
                                </div>
                            </div>

                            <!-- NAMA -->
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-center">
                                <label class="text-sm font-semibold text-gray-700 dark:text-gray-300">Nama Surat</label>
                                <div class="md:col-span-2">
                                    <input v-model="form.namasurat"
                                        class="w-full p-2 rounded-lg border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100" />
                                </div>
                            </div>

                            <!-- TUJUAN -->
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                <label class="text-sm font-semibold text-gray-700 dark:text-gray-300">Tujuan</label>
                                <div class="md:col-span-2 grid grid-cols-1 sm:grid-cols-2 gap-3">
                                    <input v-model="form.tujuan_nama"
                                        class="p-2 rounded-lg border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-100" />
                                    <input v-model="form.tujuan_jabatan"
                                        class="p-2 rounded-lg border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-100" />
                                </div>
                            </div>

                            <!-- TEMPAT -->
                            <input v-model="form.tempat"
                                class="w-full p-2 rounded-lg border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-100" />

                        </div>
                    </div>

                    <!-- ISI -->
                    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700">
                        <div class="p-6 border-b border-gray-50 dark:border-gray-700">
                            <h3 class="text-lg font-bold text-gray-800 dark:text-gray-100">Isi Surat</h3>
                        </div>

                        <div class="p-8 space-y-4">
                            <div v-for="(item, index) in form.isi_paragraf" :key="index">
                                <textarea v-model="item.teks"
                                    class="w-full rounded-lg border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-100"></textarea>
                            </div>
                        </div>

                        <div class="bg-gray-50 dark:bg-gray-800 px-8 py-6 flex justify-end gap-3">
                            <Link href="/administrasi/surat-keluar"
                                class="px-4 py-2 bg-white dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded">
                                Cancel
                            </Link>

                            <button type="submit"
                                class="px-4 py-2 bg-blue-600 text-white rounded">
                                Simpan
                            </button>
                        </div>
                    </div>

                </form>
            </div>
        </div>
    </AuthenticatedLayout>
</template>