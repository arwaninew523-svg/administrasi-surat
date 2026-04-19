<template>
  <div class="p-6">
    <h1 class="text-2xl font-bold mb-6">Arsip Surat Terverifikasi</h1>
    
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
      
      <div v-for="(count, category) in stats" :key="category" 
           @click="filterByKategori(category)"
           class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 hover:shadow-md hover:border-blue-500 cursor-pointer transition-all group">
        <div class="flex items-center justify-between">
          <div>
            <p class="text-sm font-medium text-gray-500 uppercase tracking-wider">{{ category }}</p>
            <h3 class="text-3xl font-bold text-gray-800 mt-1">{{ count }}</h3>
          </div>
          <div class="p-3 bg-blue-50 rounded-lg group-hover:bg-blue-500 transition-colors">
            <svg class="w-6 h-6 text-blue-500 group-hover:text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z" />
            </svg>
          </div>
        </div>
        <div class="mt-4 flex items-center text-sm text-blue-600 font-medium">
          Lihat Dokumen
          <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M9 5l7 7-7 7" /></svg>
        </div>
      </div>

    </div>
  </div>
</template>

<script setup>
import { router } from '@inertiajs/vue3';

const props = defineProps({ stats: Object });

const filterByKategori = (kategori) => {
  // Arahkan ke halaman index dengan query filter
  router.get(route('administrasi.surat-keluar.index'), { kategori: kategori });
};
</script>