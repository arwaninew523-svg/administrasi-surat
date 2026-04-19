<script setup>
import { ref } from 'vue';
import { useForm } from '@inertiajs/vue3';

const props = defineProps({
    item: Object, // Data surat yang dikirim dari list
});

// State untuk buka/tutup modal
const showModal = ref(false);

const form = useForm({
    dokumen: null,
});

const submit = () => {
    form.post("/surat/upload", props.item.id), {
        forceFormData: true, // Wajib true untuk upload file
        onSuccess: () => {
            showModal.value = false;
            form.reset();
        },
    }
};
</script>

<template>
    <button @click="showModal = true" class="px-3 py-1 bg-blue-100 text-blue-600 rounded-md hover:bg-blue-200 transition">
        Upload
    </button>

    <div v-if="showModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50 px-4">
        
        <div class="bg-white rounded-xl shadow-xl w-full max-w-lg overflow-hidden transform transition-all">
            
            <div class="flex justify-end p-4">
                <button @click="showModal = false" class="text-gray-400 hover:text-gray-600">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <div class="px-8 pb-10">
                <div class="text-center mb-8">
                    <h1 class="text-2xl font-bold text-gray-900 mb-2">Upload Dokumen</h1>
                    <div class="text-sm text-gray-500 font-medium">{{ item.namasurat }}</div>
                </div>

                <form @submit.prevent="submit" class="space-y-6">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Dokumen <span class="text-red-500">*</span>
                        </label>
                        
                        <input 
                            type="file" 
                            @input="form.dokumen = $event.target.files[0]"
                            class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 border border-gray-300 rounded-lg"
                            accept=".pdf"
                        />
                        
                        <p class="mt-2 text-xs text-gray-400 italic">File memiliki format: pdf.</p>
                        
                        <progress v-if="form.progress" :value="form.progress.percentage" max="100" class="w-full h-2 mt-2">
                            {{ form.progress.percentage }}%
                        </progress>
                    </div>

                    <div class="flex justify-center gap-3 pt-4">
                        <button 
                            type="button" 
                            @click="showModal = false" 
                            class="px-6 py-2 text-sm font-medium text-gray-600 bg-gray-100 rounded-lg hover:bg-gray-200"
                        >
                            Cancel
                        </button>
                        
                        <button 
                            type="submit" 
                            :disabled="form.processing"
                            class="px-6 py-2 text-sm font-medium text-white bg-blue-600 rounded-lg hover:bg-blue-700 disabled:opacity-50 flex items-center"
                        >
                            <span v-if="form.processing" class="mr-2">
                                <svg class="animate-spin h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                </svg>
                            </span>
                            {{ form.processing ? 'Please wait...' : 'Simpan' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</template>