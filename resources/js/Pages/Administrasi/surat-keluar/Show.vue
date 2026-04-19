<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';
import { computed } from 'vue';

const props = defineProps({
    surat: Object
});

const isiSuratComputed = computed(() => {
    // Kita cek semua kemungkinan: properti asli, atau dari attributes mentah
    const data = props.surat.isi_paragraf;
    
    if (data === undefined || data === null) {
        console.error("Data isi_paragraf benar-benar tidak ditemukan di objek props.surat");
        return [];
    }

    // Jika Laravel sudah berhasil nge-cast (seharusnya ini yang jalan)
    if (Array.isArray(data)) return data;

    // Jika ternyata masih string (karena cache atau hal lain)
    if (typeof data === 'string') {
        try {
            return JSON.parse(data);
        } catch (e) {
            return [{ teks: data }];
        }
    }

    return [];
});

const formatDate = (dateString) => {
    if (!dateString) return '-';
    return new Date(dateString).toLocaleDateString('id-ID', {
        day: '2-digit', month: 'long', year: 'numeric',
        hour: '2-digit', minute: '2-digit'
    });
};
</script>

<template>
    <Head :title="'Detail Surat - ' + surat.namasurat" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex justify-between items-center">
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">Detail Surat Keluar</h2>
                <Link href="/administrasi/surat-keluar" class="text-sm font-medium text-blue-600 hover:text-blue-800">
                    &larr; Kembali
                </Link>
            </div>
        </template>

        <div class="py-12 bg-gray-50/50 min-h-screen">
            <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
                
                <!-- <div class="mb-6 p-4 bg-black rounded-lg shadow-lg">
                    <h4 class="text-green-400 text-xs font-mono mb-2 uppercase tracking-widest">// Debug Data isi_paragraf</h4>
                    <pre class="text-white text-[10px] font-mono overflow-auto max-h-40">{{ JSON.stringify(surat.isi_paragraf, null, 2) }}</pre>
                    <p class="text-blue-400 text-[10px] mt-2 font-mono">Type: {{ typeof surat.isi_paragraf }}</p>
                </div> -->
                <div class="bg-white overflow-hidden shadow-sm rounded-2xl border border-gray-200">
                    <div class="p-8 border-b border-gray-100 bg-white">
                        <div class="flex flex-col md:flex-row justify-between items-start gap-4">
                            <div class="space-y-1">
                                <div class="flex items-center gap-2">
                                    <span class="px-2 py-0.5 bg-blue-50 text-blue-600 text-[10px] font-bold uppercase rounded border border-blue-100 italic">
                                        {{ surat.kategori }}
                                    </span>
                                    <span class="text-gray-400 text-xs font-medium">No: {{ surat.nomor_surat }}</span>
                                </div>
                                <h3 class="text-2xl font-extrabold text-gray-900 mt-2 leading-tight uppercase font-serif">
                                    {{ surat.namasurat }}
                                </h3>
                            </div>
                            <div class="flex flex-col items-end gap-2">
                                <span :class="[
                                    'px-4 py-1.5 rounded-full text-xs font-bold uppercase tracking-wider shadow-sm',
                                    surat.status === 'approved' ? 'bg-green-50 text-green-700 border border-green-200' : 'bg-amber-50 text-amber-700 border border-amber-200'
                                ]">
                                    {{ surat.status === 'approved' ? 'Terverifikasi' : 'Draft / Pending' }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 border-b border-gray-100 bg-gray-50/30">
                        <div class="p-6 border-b md:border-b-0 md:border-r border-gray-100">
                            <h4 class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1">Kepada Yth.</h4>
                            <p class="text-gray-900 font-bold uppercase">{{ surat.tujuan_nama || '-' }}</p>
                        </div>
                        <div class="p-6 border-b md:border-b-0 md:border-r border-gray-100">
                            <h4 class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1">Jabatan</h4>
                            <p class="text-gray-800 font-medium">{{ surat.tujuan_jabatan || '-' }}</p>
                        </div>
                        <div class="p-6">
                            <h4 class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1">Tempat</h4>
                            <p class="text-gray-800 font-medium">{{ surat.tempat }}</p>
                        </div>
                    </div>

                    <div class="p-8">
                        <h4 class="text-xs font-bold text-gray-400 uppercase mb-4 flex items-center gap-2 italic">
                            Isi Surat:
                        </h4>
                        
                       <div class="space-y-6">
                            <div v-for="(p, index) in isiSuratComputed" :key="index" 
                            class="text-gray-700 leading-relaxed font-serif text-md text-justify indent-8">
                            {{ p.teks }}
                        </div>
                        
                        <div v-if="isiSuratComputed.length === 0" class="p-4 bg-red-50 text-red-600 rounded-lg border border-red-100 text-sm">
                            ⚠️ Data paragraf tidak terbaca. Periksa apakah kolom 'isi_paragraf' sudah ada di database.
                        </div>
                    </div>
                    </div>

                    <div class="px-8 py-6 bg-gray-50 border-t border-gray-100">
                        <div class="flex flex-wrap gap-12">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-full bg-blue-600 flex items-center justify-center text-white font-bold text-[10px]">
                                    {{ surat.creator?.name?.substring(0, 1) }}
                                </div>
                                <div>
                                    <span class="block text-[10px] font-bold text-gray-400 uppercase">Input By</span>
                                    <span class="text-xs font-bold text-gray-800">{{ surat.creator?.name }}</span>
                                </div>
                            </div>
                            <div v-if="surat.approved_by" class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-full bg-green-500 flex items-center justify-center text-white">
                                    ✓
                                </div>
                                <div>
                                    <span class="block text-[10px] font-bold text-gray-400 uppercase">Approved By</span>
                                    <span class="text-xs font-bold text-gray-800">{{ surat.approver?.name }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mt-6 flex justify-end gap-3">
                    <Link :href="'/administrasi/surat-keluar/' + surat.id + '/edit'" 
                          class="px-5 py-2 bg-white border border-gray-300 text-gray-700 rounded-xl text-sm font-bold hover:bg-gray-50 transition">
                        Edit
                    </Link>
                    <a :href="'/pdf/' + surat.id + '/print'" target="_blank"
                       class="px-5 py-2 bg-blue-600 text-white rounded-xl text-sm font-bold hover:bg-blue-700 transition shadow-md">
                        Cetak PDF
                    </a>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>