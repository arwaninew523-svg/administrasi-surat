<script setup>
import { Head, useForm } from '@inertiajs/vue3';
import { computed } from 'vue';

const props = defineProps({
    surat: Object
});

const form = useForm({
    verifikasi: 'Terverifikasi'
});

// Logika Nomor Surat Romawi
const nomorSurat = computed(() => {
    const bulanRomawi = ['I', 'II', 'III', 'IV', 'V', 'VI', 'VII', 'VIII', 'IX', 'X', 'XI', 'XII'];
    const date = new Date(props.surat.created_at);
    const bulan = bulanRomawi[date.getMonth()];
    const tahun = date.getFullYear();
    const idPad = String(props.surat.id).padStart(2, '0');
    const kategori = props.surat.kategori ? props.surat.kategori.split('-')[0] : 'SURAT';
    
    return `0828/${idPad}/${kategori}/18.05.97/071.095/${bulan}/${tahun}`;
});

const submitVerifikasi = () => {
    form.post(`/verifikasisurat/${props.surat.id}`, {
        preserveScroll: true,
    });
};
</script>

<template>
    <Head title="Verifikasi Surat - Perpustakaan Ibrahimy" />
    
    <div class="min-h-screen flex flex-col items-center justify-center bg-cover bg-center px-4" 
         style="background-image: url('/galery/background/bg8.jpg')">
        
        <div class="w-full max-w-[650px] bg-white rounded-[2rem] shadow-2xl overflow-hidden p-8 md:p-16 text-center">
            
            <div class="mb-10">
                <img src="/galery/logo/logo perpus.png" alt="Logo" class="h-20 mx-auto" />
            </div>

            <div v-if="surat.status === 'approved'" class="animate-fade-in">
                <div class="mb-8 inline-block p-4 bg-gray-50 rounded-3xl border-2 border-dashed border-gray-200">
                    <img :src="`https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=https://lib.ibrahimy.ac.id/verifikasi/${surat.id}`" 
                         alt="QR Verification" class="w-32 h-32" />
                </div>
                
                <h1 class="text-3xl font-black text-gray-900 mb-4 tracking-tight">Terverifikasi ✅</h1>
                <p class="text-gray-500 font-medium leading-relaxed">
                    Anda telah memverifikasi Surat <span class="text-indigo-600 font-bold">{{ surat.namasurat }}</span> 
                    Perpustakaan Ibrahimy dengan nomor resmi:
                    <br />
                    <span class="mt-4 inline-block px-4 py-2 bg-indigo-50 text-indigo-700 rounded-xl font-mono text-sm border border-indigo-100 uppercase">
                        {{ nomorSurat }}
                    </span>
                </p>
                
                <div class="mt-10 border-t border-gray-100 pt-8 text-[11px] text-gray-400 font-bold uppercase tracking-widest">
                    Dokumen ini sah secara elektronik
                </div>
            </div>

            <div v-else>
                <h1 class="text-2xl font-black text-gray-900 mb-6 tracking-tight">Verifikasi Tanda Tangan Elektronik</h1>
                
                <div class="bg-slate-50 border border-slate-100 rounded-3xl p-6 mb-8 text-left">
                    <p class="text-gray-600 text-sm leading-relaxed mb-4">
                        Surat <span class="font-bold text-gray-800">{{ surat.namasurat }}</span> dengan nomor 
                        <span class="font-mono text-indigo-600 font-bold">{{ nomorSurat }}</span> 
                        sedang menunggu verifikasi Anda.
                    </p>
                    <div class="flex items-center gap-3 text-xs font-bold text-gray-400 uppercase">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                        Dibuat pada: {{ new Date(surat.created_at).toLocaleDateString('id-ID', { day: 'numeric', month: 'long', year: 'numeric' }) }}
                    </div>
                </div>

                <div class="flex flex-col gap-3">
                    <button @click="submitVerifikasi" 
                            :disabled="form.processing"
                            class="w-full py-4 bg-indigo-600 text-white rounded-2xl font-black text-lg shadow-xl shadow-indigo-100 hover:bg-indigo-700 transition-all active:scale-95 disabled:opacity-50">
                        {{ form.processing ? 'Memproses...' : 'Tandatangani Sekarang' }}
                    </button>
                    <p class="text-[10px] text-gray-400 font-bold uppercase mt-4 tracking-tighter">
                        Dengan menekan tombol, Anda menyetujui validitas dokumen ini.
                    </p>
                </div>
            </div>

        </div>
    </div>
</template>

<style scoped>
.animate-fade-in {
    animation: fadeIn 0.5s ease-out;
}
@keyframes fadeIn {
    from { opacity: 0; transform: translateY(10px); }
    to { opacity: 1; transform: translateY(0); }
}
</style>