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
        <div class="min-h-screen bg-gray-50 dark:bg-gray-950 py-8 px-4 sm:px-6 lg:px-8 transition-colors duration-300">
            
            <div class="max-w-5xl mx-auto mb-8">
                <h1 class="text-2xl font-extrabold text-gray-900 dark:text-white">Tambah Surat Keluar</h1>
                <nav class="flex mt-2 text-sm font-medium text-gray-500 dark:text-gray-400">
                    <Link href="/dashboard" class="hover:text-blue-600 dark:hover:text-blue-400 transition-colors">Beranda</Link>
                    <span class="mx-2">/</span>
                    <Link href="/administrasi/surat-keluar" class="hover:text-blue-600 dark:hover:text-blue-400 transition-colors">Surat Keluar</Link>
                    <span class="mx-2">/</span>
                    <span class="text-gray-400 dark:text-gray-600">Tambah</span>
                </nav>
            </div>

            <div class="max-w-5xl mx-auto">
                
                <div class="relative bg-white dark:bg-gray-800 rounded-xl shadow-sm overflow-hidden mb-6 border border-gray-200 dark:border-gray-700">
                    
                    <div class="absolute inset-0 opacity-5 dark:opacity-10 pointer-events-none" 
                        :style="{ backgroundImage: `url('/admin/assets/media/santri/gerbang.png')`, backgroundSize: '200px', backgroundPosition: 'right center', backgroundRepeat: 'no-repeat' }">
                    </div>
                    
                    <div class="relative p-8 flex items-center gap-5">
                        <div class="w-14 h-14 bg-blue-50 dark:bg-blue-900/30 rounded-2xl flex items-center justify-center border border-blue-100 dark:border-blue-800 text-blue-600 dark:text-blue-400 text-2xl">
                            📄
                        </div>
                        <div>
                            <h2 class="text-xl font-bold text-gray-800 dark:text-white">Formulir Surat Keluar</h2>
                            <p class="text-gray-500 dark:text-gray-400 font-medium text-sm">
                                Perpustakaan Ibrahimy 
                                <span class="mx-2 text-gray-300 dark:text-gray-600">|</span> 
                                Silakan lengkapi data dokumen di bawah ini
                            </p>
                        </div>
                    </div>

                    <div class="px-8 border-t border-gray-100 dark:border-gray-700 flex gap-6">
                        <Link href="/administrasi/surat-keluar" class="py-4 text-sm font-bold text-gray-400 dark:text-gray-500 border-b-2 border-transparent hover:text-blue-600 dark:hover:text-gray-300 transition-all">
                            Daftar Surat
                        </Link>
                        <span class="py-4 text-sm font-bold text-blue-600 dark:text-blue-400 border-b-2 border-blue-600 dark:border-blue-400">
                            Tambah Baru
                        </span>
                    </div>
                </div>

                <form @submit.prevent="submit" class="space-y-6">
                    
                    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 overflow-hidden">
                        <div class="p-6 border-b border-gray-100 dark:border-gray-700 bg-gray-50/50 dark:bg-gray-800/50">
                            <h3 class="text-lg font-bold text-gray-800 dark:text-white flex items-center gap-2">
                                <span class="w-2 h-6 bg-blue-600 rounded-full"></span>
                                Identitas Surat
                            </h3>
                        </div>
                        
                        <div class="p-8 space-y-6">
                            
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-center">
                                <label class="text-sm font-bold text-gray-700 dark:text-gray-300">Kategori Surat</label>
                                <div class="md:col-span-2">
                                    <select v-model="form.kategori"
                                        class="w-full p-2 rounded-lg border-gray-500 border-2 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 focus:ring-blue-500 focus:border-blue-500">
                                        <option value="" disabled>Pilih Kategori Surat...</option>
                                        <option value="A.1-Keputusan Kepala Perpustakaan">A.1-Keputusan Kepala Perpustakaan</option>
                                        <option value="A.2-Internal Perpustakaan">A.2-Internal Perpustakaan</option>
                                        <option value="A.3-Universitas">A.3-Universitas</option>
                                        <option value="A.4-Ma'had">A.4-Ma'had</option>
                                        <option value="A.5-External Ma'had">A.5-External Ma'had</option>
                                        <option value="A.6-Anggaran Rutin">A.6-Anggaran Rutin</option>
                                        <option value="A.7-Anggaran Non Rutin">A.7-Anggaran Non Rutin</option>
                                        <option value="A.8-Non Anggaran (Fotocopy)">A.8-Non Anggaran (Fotocopy)</option>
                                        <option value="A.9-Non Anggaran (Rental)">A.9-Non Anggaran (Rental)</option>
                                        <option value="A.10-Rekom Khusus">A.10-Rekom Khusus</option>
                                        <option value="A.11-Laporan Kegiatan">A.11-Laporan Kegiatan</option>
                                    </select>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-center">
                                <label class="text-sm font-bold text-gray-700 dark:text-gray-300">Nama Surat / Hal</label>
                                <div class="md:col-span-2">
                                    <input v-model="form.namasurat" placeholder="Masukkan perihal surat..."
                                        class="w-full p-2.5 rounded-lg border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 border-gray-500 border-2 dark:border-none focus:ring-blue-500 focus:border-blue-500 placeholder:text-gray-400 dark:placeholder:text-gray-500" />
                                </div>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 flex">
                                <label class="text-sm font-bold text-gray-700 dark:text-gray-300 pt-2">Tujuan Surat</label>
                                <div class="md:col-span-2 grid grid-cols-1 sm:grid-cols-2 gap-3">
                                    <div class="space-y-1">
                                        <span class="text-[10px] uppercase font-bold text-gray-400">Nama Penerima</span>
                                        <input v-model="form.tujuan_nama" placeholder="Masukan Nama Tujuan"
                                            class="w-full p-2.5 rounded-lg border-gray-500  bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 focus:ring-blue-500 focus:border-blue-500 border-2 dark:border-none" />
                                    </div>
                                    <div class="space-y-1">
                                        <span class="text-[10px] uppercase font-bold text-gray-400">Jabatan</span>
                                        <input v-model="form.tujuan_jabatan" placeholder="Masukan Jabatan"
                                            class="w-full p-2.5 rounded-lg border-gray-500 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 focus:ring-blue-500 focus:border-blue-500 border-2 dark:border-none" />
                                    </div>

                                </div>

                            </div>
                                                                <div class="w-full text-right text-[12px] italic"><p>Contoh : Nama: KHR. Ahmad Azaim Ibrahimy - Jabatan: Pengasuh Pondok Pesantren Salafiyah Syafi'iyah Sukorejo</p></div>


                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-center">
                                <label class="text-sm font-bold text-gray-700 dark:text-gray-300">Tempat</label>
                                <div class="md:col-span-2">
                                    <input v-model="form.tempat" placeholder="Contoh: Di - Tempat atau Sukorejo"
                                        class="w-full p-2.5 rounded-lg border-gray-500 border-2 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 focus:ring-blue-500 focus:border-blue-500" />
                                </div>
                            </div>

                        </div>
                    </div>

                    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 overflow-hidden">
                        <div class="p-6 border-b border-gray-100 dark:border-gray-700 bg-gray-50/50 dark:bg-gray-800/50 flex justify-between items-center">
                            <h3 class="text-lg font-bold text-gray-800 dark:text-white flex items-center gap-2">
                                <span class="w-2 h-6 bg-blue-600 rounded-full"></span>
                                Isi Konten Surat
                            </h3>
                            <button type="button" @click="addParagraf" class="text-xs font-bold bg-blue-50 dark:bg-blue-900/40 text-blue-600 dark:text-blue-400 px-3 py-1.5 rounded-lg hover:bg-blue-100 transition-colors">
                                + Tambah Paragraf
                            </button>
                        </div>

                        <div class="p-8 space-y-6">
                            <div v-for="(item, index) in form.isi_paragraf" :key="index" class="relative group">
                                <div class="flex justify-between items-center mb-2">
                                    <span class="text-xs font-bold text-gray-400 uppercase tracking-widest">Paragraf {{ index + 1 }}</span>
                                    <button v-if="form.isi_paragraf.length > 1" @click="removeParagraf(index)" type="button" class="text-red-500 hover:text-red-700 text-xs font-bold">Hapus</button>
                                </div>
                                <textarea v-model="item.teks" rows="4" placeholder="Tuliskan isi paragraf di sini..."
                                    class="w-full rounded-lg border-gray-500 border-2 p-2 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 focus:ring-blue-500 focus:border-blue-500 transition-all"></textarea>
                            </div>
                        </div>

                        <div class="bg-gray-50 dark:bg-gray-900/50 px-8 py-6 flex justify-end gap-3 border-t border-gray-100 dark:border-gray-700">
                            <Link href="/administrasi/surat-keluar"
                                class="px-6 py-2.5 bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 rounded-xl font-bold text-sm hover:bg-gray-100 dark:hover:bg-gray-700 transition-all">
                                Batal
                            </Link>

                            <button type="submit" :disabled="form.processing"
                                class="px-8 py-2.5 bg-blue-600 hover:bg-blue-700 text-white rounded-xl font-bold text-sm shadow-lg shadow-blue-200 dark:shadow-none transition-all active:scale-95 disabled:opacity-50">
                                {{ form.processing ? 'Menyimpan...' : 'Simpan Surat' }}
                            </button>
                        </div>
                    </div>

                </form>
            </div>
        </div>
    </AuthenticatedLayout>
</template>

<!-- <style scoped>
/* Menghilangkan ring biru default pada input yang tidak diinginkan */
input:focus, select:focus, textarea:focus {
    outline: none;
}
</style> -->