<script setup>
import { Head } from '@inertiajs/vue3';

const props = defineProps({
    surat: Object,
    pdfUrl: String,
    qrCodeUrl: String
});

const formatDate = (date) => {
    return new Date(date).toLocaleDateString('id-ID', {
        day: 'numeric',
        month: 'long',
        year: 'numeric'
    });
};
</script>

<template>
    <Head :title="'Dokumen Digital - ' + surat.namasurat" />

    <div class="min-h-screen bg-slate-50 font-sans antialiased pb-12">
        <nav class="bg-white border-b border-slate-200 px-6 py-4 mb-8">
            <div class="max-w-7xl mx-auto flex justify-between items-center">
                <div class="flex items-center gap-3">
                    <img src="/admin/assets/media/logos/logo perpus icon.png" class="h-10" alt="Logo">
                    <div>
                        <h1 class="font-black text-slate-800 leading-none">E-Verification</h1>
                        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mt-1">Perpustakaan Ibrahimy</p>
                    </div>
                </div>
                <div class="hidden md:block">
                    <span class="px-4 py-2 bg-emerald-50 text-emerald-600 rounded-full text-xs font-black uppercase tracking-tighter border border-emerald-100">
                        ✓ Dokumen Terverifikasi Digital
                    </span>
                </div>
            </div>
        </nav>

        <div class="max-w-7xl mx-auto px-4 md:px-6">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
                
                <div class="lg:col-span-8 bg-white rounded-[2.5rem] shadow-xl shadow-slate-200/50 border border-slate-100 overflow-hidden h-[600px] md:h-[800px]">
                    <div class="bg-slate-800 p-4 flex items-center justify-between text-white">
                        <span class="text-xs font-bold truncate pr-4">{{ surat.namasurat }}.pdf</span>
                        <a :href="pdfUrl" download class="text-[10px] bg-slate-700 hover:bg-slate-600 px-3 py-1 rounded-lg transition-colors font-bold uppercase">Unduh PDF</a>
                    </div>
                    <iframe :src="pdfUrl" class="w-full h-full border-none" frameborder="0"></iframe>
                </div>

                <div class="lg:col-span-4 space-y-6">
                    <div class="bg-white rounded-[2rem] p-8 shadow-xl shadow-slate-200/50 border border-slate-100">
                        <h3 class="text-slate-400 text-[10px] font-black uppercase tracking-[0.2em] mb-6">Informasi Dokumen</h3>
                        
                        <div class="space-y-6">
                            <div>
                                <label class="block text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-1">Nama Surat</label>
                                <p class="font-extrabold text-slate-800 text-lg leading-tight">{{ surat.namasurat }}</p>
                            </div>
                            
                            <div>
                                <label class="block text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-1">Nomor Surat</label>
                                <p class="font-mono text-sm bg-slate-50 p-3 rounded-xl border border-slate-100 text-slate-600 font-bold tracking-tighter">
                                    {{ surat.nomor_surat }}
                                </p>
                            </div>

                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-1">Tanggal Keluar</label>
                                    <p class="font-bold text-slate-700 text-sm">{{ formatDate(surat.created_at) }}</p>
                                </div>
                                <div>
                                    <label class="block text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-1">Kategori</label>
                                    <p class="font-bold text-slate-700 text-sm">{{ surat.kategori.split('-')[0] }}</p>
                                </div>
                            </div>
                        </div>

                        <div class="mt-10 pt-8 border-t border-dashed border-slate-100 text-center">
                            <img :src="qrCodeUrl" class="w-32 h-32 mx-auto mb-4 bg-slate-50 p-2 rounded-2xl border border-slate-100" alt="QR Code">
                            <p class="text-[10px] font-bold text-slate-400 leading-relaxed px-4">
                                Scan QR ini untuk memverifikasi keaslian dokumen langsung dari server pusat.
                            </p>
                        </div>
                    </div>

                    <div class="bg-gradient-to-br from-indigo-600 to-violet-700 rounded-[2rem] p-8 text-white shadow-xl shadow-indigo-200">
                        <div class="flex items-center gap-3 mb-4">
                            <div class="bg-white/20 p-2 rounded-lg">
                                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" /></svg>
                            </div>
                            <span class="font-black text-xs uppercase tracking-widest">Keamanan Digital</span>
                        </div>
                        <p class="text-xs font-medium text-indigo-100 leading-relaxed">
                            Dokumen ini telah ditandatangani secara elektronik oleh pejabat Perpustakaan Ibrahimy dan dienkripsi secara digital untuk mencegah pemalsuan.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>