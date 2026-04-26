<script setup>
import ApplicationLogo from '@/Components/ApplicationLogo.vue';
import { Link } from '@inertiajs/vue3';
</script>

<template>
    <div
        class="flex min-h-screen flex-col items-center bg-gray-100 pt-6 sm:justify-center sm:pt-0"
    >
        <div>
            <!-- <Link href="/"> -->
                <!-- <ApplicationLogo class="h-20 w-20 fill-current text-gray-500" /> -->
            <img src="Galery/Logo/logo perpus.png" alt="Logo" width="80" >
/home/it/administrasi-surat/public/Galery/Logo/logo perpus.png
                 
            <!-- </Link> -->
        </div>

        <div class="mt-6 w-full overflow-hidden bg-white px-6 py-4 shadow-md sm:max-w-md sm:rounded-lg"
        >
            <slot />
        </div>
    </div>
</template>
