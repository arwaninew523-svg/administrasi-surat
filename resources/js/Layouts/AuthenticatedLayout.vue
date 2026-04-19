<script setup>
import { ref } from 'vue';
import ApplicationLogo from '@/Components/ApplicationLogo.vue';
import { Link, router } from '@inertiajs/vue3';
import { onMounted } from 'vue'

// State untuk buka-tutup sidebar
const isSidebarOpen = ref(true);

const toggleSidebar = () => {
    isSidebarOpen.value = !isSidebarOpen.value;
};

const logout = () => {
    router.post('/logout');
};



// untuk dark mode begin
// const isDark = ref(false);

const isDark = ref(localStorage.theme === 'dark');

const toggleDarkMode = () => {
    isDark.value = !isDark.value;

    if (isDark.value) {
        localStorage.theme = 'dark';
        document.documentElement.classList.add('dark');
    } else {
        localStorage.theme = 'light';
        document.documentElement.classList.remove('dark');
    }
};

//     isDark.value = !isDark.value;
//     console.log("Status Dark:", isDark.value); // Cek di tab Console

//     if (isDark.value) {
//         document.documentElement.classList.add('dark');
//         localStorage.setItem('theme', 'dark');
//     } else {
//         document.documentElement.classList.remove('dark');
//         localStorage.setItem('theme', 'light');
//     }
// };

// onMounted(() => {
//     const savedTheme = localStorage.getItem('theme');
//     if (savedTheme === 'dark' || (!savedTheme && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
//         isDark.value = true;
//         document.documentElement.classList.add('dark'); // WAJIB ADA
//     } else {
//         isDark.value = false;
//         document.documentElement.classList.remove('dark'); // WAJIB ADA
//     }
// });
</script>

<template>
    <div class="flex min-h-screen bg-gray-900 dark:bg-white ">
        <aside 
            :class="[
                'fixed inset-y-0 left-0 z-50 text-white transition-all duration-300 ease-in-out shadow-xl flex flex-col bg-indigo-900 dark:bg-black',
                isSidebarOpen ? 'w-64' : 'w-20',
                
                
            ]"
        >
            <div class="flex h-20 items-center gap-5 justify-between border-b border-indigo-800 px-4">
                <div v-if="isSidebarOpen" class="flex items-center gap-3 overflow-hidden">
                    <!-- <ApplicationLogo class="h-9 w-9 fill-current text-white" /> -->
                     <img src="galery/logo/logo perpus.png" alt="" width="40">
                    <span class="text-sm font-bold tracking-wider whitespace-nowrap uppercase">E-Arsip Pusib</span>
                </div>
                <div v-else class="mx-auto">
                    <ApplicationLogo class="h-9 w-9 fill-current text-white" />
                </div>
            </div>

            <nav class="flex-1 space-y-2 px-3 py-6 overflow-y-auto">
                <Link href="/dashboard" 
                    :class="['flex items-center p-3 rounded-lg transition-all duration-200 group hover:bg-indigo-800', 
                    $page.url === '/dashboard' ? 'bg-indigo-700 shadow-lg' : '']">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                    </svg>
                    <span v-if="isSidebarOpen" class="ms-4 font-medium">Beranda Dashboard</span>
                </Link>

                <Link href="/administrasi/surat-keluar" 
                    :class="['flex items-center p-3 rounded-lg transition-all duration-200 group hover:bg-indigo-800', 
                    $page.url.startsWith('/administrasi/surat-keluar') ? 'bg-indigo-700 shadow-lg' : '']">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                    </svg>
                    <span v-if="isSidebarOpen" class="ms-4 font-medium">Surat Keluar</span>
                </Link>

                <Link href="/administrasi/users" 
                    :class="['flex items-center p-3 rounded-lg transition-all duration-200 group hover:bg-indigo-800', 
                    $page.url.startsWith('/administrasi/users') ? 'bg-indigo-700 shadow-lg' : '']">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                    </svg>
                    <span v-if="isSidebarOpen" class="ms-4 font-medium">Kelola User</span>
                </Link>

                <Link href="/profile" 
                    :class="['flex items-center p-3 rounded-lg transition-all duration-200 group hover:bg-indigo-800', 
                    $page.url === '/profile' ? 'bg-indigo-700 shadow-lg' : '']">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                    </svg>
                    <span v-if="isSidebarOpen" class="ms-4 font-medium">Profile</span>
                </Link>
            </nav>

            <div class="border-t border-indigo-800 p-4">
                <button @click="logout" class="flex w-full items-center p-3 rounded-lg transition-all duration-200 hover:bg-red-600 group text-indigo-300 hover:text-white">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                    </svg>
                    <span v-if="isSidebarOpen" class="ms-4 font-medium">Logout</span>
                </button>
            </div>
        </aside>

        <div 
            :class="[
                'flex-1 transition-all duration-300',
                isSidebarOpen ? 'ml-64' : 'ml-20'
            ]"
        >
            <header :class="['h-16 border-b  flex items-center justify-between px-6 sticky top-0 z-40',
                    isDark ? 'bg-gray-800 border-gray-700 text-gray-900' : 'bg-white border-gray-200 text-white'
            ]">
                <div class="flex items-center gap-4">
                    <button @click="toggleSidebar" class="p-2 rounded-md hover:bg-gray-100 text-gray-600 focus:outline-none">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>
                    <h2 class="text-xl font-semibold leading-tight">
                        <slot name="header" />
                         <!-- Dashboard Pengguna -->
                    </h2>
                    
                   
                </div>
                


                <div class="text-sm flex items-center gap-5 font-medium text-gray-600">
                    <div class="flex items-center gap-4">
                        <button @click="toggleDarkMode" class="p-2 rounded-full hover:bg-gray-100 dark:hover:bg-gray-700 transition">
                            <span v-if="isDark">🌞</span>
                            <span v-else>🌙</span>
                        </button>
                    </div>
                    <div class="flex items-center gap-3 border-l pl-5 border-gray-200">
                        <div class="flex flex-col text-right">
                            <span class="text-xs font-bold text-gray-900 leading-none mb-1">{{ $page.props.auth.user.name }}</span>
                            <span class="text-[10px] text-gray-400 uppercase tracking-tighter">{{ $page.props.auth.user.jabatan || 'User' }}</span>
                        </div>

                        <div class="w-9 h-9 rounded-full bg-blue-100 border-2 border-white shadow-sm flex items-center justify-center overflow-hidden">
                            <img v-if="$page.props.auth.user.foto && $page.props.auth.user.foto !== 'default.png'" 
                                :src="'/storage/' + $page.props.auth.user.foto" 
                                class="w-full h-full object-cover" />
                            <span v-else class="text-blue-600 font-bold text-sm uppercase">
                                {{ $page.props.auth.user.name.charAt(0) }}
                            </span>
                        </div>
                    </div>
                </div>
            </header>

            <main class="p-6">
                <slot />
            </main>
        </div>
    </div>
</template>