<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, useForm, Link } from '@inertiajs/vue3';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import TextInput from '@/Components/TextInput.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';

const props = defineProps({
    surat: Object
});

const form = useForm({
    kategori: props.surat.kategori || '',
    namasurat: props.surat.namasurat || '',
    tujuan_nama: props.surat.tujuan_nama || '',
    tujuan_jabatan: props.surat.tujuan_jabatan || '',
    tempat: props.surat.tempat || '',
    lampiran: props.surat.lampiran || '',
    // Handle isi_paragraf dari DB
    isi_paragraf: props.surat.isi_paragraf ? props.surat.isi_paragraf : [{ teks: '' }]
});

const addParagraf = () => {
    form.isi_paragraf.push({ teks: '' });
};

const removeParagraf = (index) => {
    form.isi_paragraf.splice(index, 1);
};

const submit = () => {
    // Karena tidak pakai Ziggy, gunakan URL manual
    form.put('/administrasi/surat-keluar/' + props.surat.id);
};
</script>

<template>
    <Head title="Edit Surat Keluar" />

    <AuthenticatedLayout>
        <div class="min-h-screen bg-gray-50 py-8 px-4 sm:px-6 lg:px-8">
            
            <div class="max-w-5xl mx-auto mb-8">
                <h1 class="text-2xl font-bold text-gray-900">Edit Surat Keluar</h1>
                <nav class="flex mt-2 text-sm text-gray-500">
                    <Link href="/dashboard" class="hover:text-blue-600">Beranda</Link>
                    <span class="mx-2">/</span>
                    <Link href="/administrasi/surat-keluar" class="hover:text-blue-600">Surat Keluar</Link>
                    <span class="mx-2">/</span>
                    <span class="text-gray-400">Edit</span>
                </nav>
            </div>

            <div class="max-w-5xl mx-auto">
                <form @submit.prevent="submit" class="space-y-6">
                    
                    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                        <div class="p-6 border-b border-gray-50">
                            <h3 class="text-lg font-bold text-gray-800">Identitas Surat</h3>
                        </div>
                        
                        <div class="p-8 space-y-6">
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-center">
                                <InputLabel value="Kategori Surat" />
                                <div class="md:col-span-2">
                                    <select v-model="form.kategori" class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm p-2">
                                        <option value="">Pilih Kategori</option>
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
                                        <option value="A.11-Laporan Kegiatan/Triwulan">A.11-Laporan Kegiatan/Triwulan</option>
                                    </select>
                                    <InputError :message="form.errors.kategori" class="mt-1" />
                                </div>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-center">
                                <InputLabel value="Nama Surat (Hal)" />
                                <div class="md:col-span-2">
                                    <TextInput type="text" v-model="form.namasurat" class="w-full p-2" required />
                                    <InputError :message="form.errors.namasurat" class="mt-1 p-2" />
                                </div>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                <InputLabel value="Tujuan" class="mt-2" />
                                <div class="md:col-span-2 space-y-3">
                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                        <TextInput type="text" class="p-2" v-model="form.tujuan_nama" placeholder="Nama Penerima" />
                                        <TextInput type="text" class="p-2" v-model="form.tujuan_jabatan" placeholder="Jabatan Penerima" />
                                    </div>
                                    <p class="text-xs text-gray-400 italic text-right"> Contoh :KHR. Ahmad Azaim Ibrahimy - Pengasuh Pondok Pesantren</p>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-center">
                                <InputLabel value="Tempat & Lampiran" />
                                <div class="md:col-span-2 space-y-3">
                                <div class="md:col-span-2 flex gap-3">
                                    <TextInput type="text" v-model="form.tempat" class="flex-1 p-2" placeholder="tempat" required />
                                    <TextInput type="text" v-model="form.lampiran"  class="w-1/3 p-2" placeholder="lampiran" />
                                </div>
                                    <p class="text-xs text-gray-400 italic text-right"> Contoh: 1 Halaman/1 Berkas | Kosongi jika tidak ada</p>
                                
                                </div>
                                
                            </div>
                        </div>
                    </div>

                    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                        <div class="p-6 border-b border-gray-50">
                            <h3 class="text-lg font-bold text-gray-800">Isi Surat / Paragraf</h3>
                        </div>
                        
                        <div class="p-8 space-y-6">
                            <div v-for="(item, index) in form.isi_paragraf" :key="index" class="flex gap-3 items-start">
                                <div class="flex-1">
                                    <textarea 
                                        v-model="item.teks" 
                                        rows="3" 
                                        class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm"
                                    ></textarea>
                                </div>
                                <div class="flex gap-2">
                                    <button type="button" @click="addParagraf" class="p-2 bg-blue-50 text-blue-600 rounded-lg hover:bg-blue-100 transition">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" /></svg>
                                    </button>
                                    <button v-if="form.isi_paragraf.length > 1" type="button" @click="removeParagraf(index)" class="p-2 bg-red-50 text-red-600 rounded-lg hover:bg-red-100 transition">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div class="bg-gray-50 px-8 py-6 flex justify-end gap-3 items-center">
                            <Link href="/administrasi/surat-keluar" class="text-sm font-semibold text-gray-500 hover:text-gray-700 mr-4">
                                Batal
                            </Link>
                            <PrimaryButton :class="{ 'opacity-25': form.processing }" :disabled="form.processing">
                                <span v-if="form.processing" class="w-4 h-4 border-2 border-white border-t-transparent rounded-full animate-spin mr-2"></span>
                                Simpan Perubahan
                            </PrimaryButton>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </AuthenticatedLayout>
</template>