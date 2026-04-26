<script setup>
import { ref, computed, onMounted, onUnmounted } from 'vue';
import ApplicationLogo from '@/Components/ApplicationLogo.vue';
import { Link, router } from '@inertiajs/vue3';

// State untuk buka-tutup sidebar
const isSidebarOpen = ref(true);

const toggleSidebar = () => {
    isSidebarOpen.value = !isSidebarOpen.value;
};

const logout = () => {
    router.post('/logout');
};
const isDark = ref(localStorage.theme === 'dark');

const toggleDarkMode = () => {
    isDark.value = !isDark.value;
    if (isDark.value) {
        document.documentElement.classList.add('dark');
        localStorage.theme = 'dark';
    } else {
        document.documentElement.classList.remove('dark');
        localStorage.theme = 'light';
    }
};

onMounted(() => {
    // Cek apakah ada preferensi di storage, jika tidak cek sistem
    if (localStorage.theme === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
        isDark.value = true;
        document.documentElement.classList.add('dark');
    } else {
        isDark.value = false;
        document.documentElement.classList.remove('dark');
    }
});


// uji coba fitur jam real time
// --- Logic Jam Real-time ---
const currentTime = ref(new Date());
let timer = null;

onMounted(() => {
    timer = setInterval(() => {
        currentTime.value = new Date();
    }, 1000);
});

onUnmounted(() => {
    clearInterval(timer);
});

// Formatter untuk jam dan tanggal
const formattedTime = computed(() => {
    return currentTime.value.toLocaleTimeString('id-ID', {
        hour: '2-digit',
        minute: '2-digit',
        second: '2-digit'
    });
});

const formattedDate = computed(() => {
    return currentTime.value.toLocaleDateString('id-ID', {
        weekday: 'long',
        year: 'numeric',
        month: 'long',
        day: 'numeric'
    });
});

</script>

<template>
    <div class="flex min-h-screen bg-gray-50 dark:bg-gray-900 transition-colors duration-300">
        
        <!-- sidebar start:: -->
        <aside 
            :class="[
                'fixed inset-y-0 left-0 z-50 text-white transition-all duration-300 ease-in-out shadow-xl flex flex-col',
                'bg-indigo-950 dark:bg-black', 
                isSidebarOpen ? 'w-64' : 'w-20',
            ]"
        >
            <div class="flex h-20 items-center gap-5 justify-between border-b border-indigo-800/50 px-4">
                <div v-if="isSidebarOpen" class="flex items-center gap-3 overflow-hidden">
                     <img src="Galery/Logo/logo perpus.png" alt="Logo" width="40">
                    <span class="text-sm font-bold tracking-wider whitespace-nowrap uppercase">E-Arsip Pusib</span>
                </div>
                <div v-else class="mx-auto">
                    <img src="Galery/Logo/logo perpus.png" alt="Logo" width="32">
                </div>
            </div>

            <nav class="flex-1 space-y-2 px-3 py-6 overflow-y-auto font-sans">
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
                'flex-1 transition-all duration-300 flex flex-col',
                isSidebarOpen ? 'ml-64' : 'ml-20'
            ]"
        >
            <header :class="[
                    'h-16 border-b flex items-center justify-between px-6 sticky top-0 z-40 transition-colors duration-300',
                    'bg-white border-gray-200 text-gray-800 dark:bg-gray-800 dark:border-gray-700 dark:text-white'
            ]">
                <div class="flex items-center gap-4">
                    <button @click="toggleSidebar" jclass="p-2 rounded-md hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-gray-600 dark:text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>
                    <h2 class="text-xl font-semibold leading-tight">
                        <slot name="header" />
                    </h2>
                </div>

                <div class="flex items-center gap-5">
                    <!-- text menampilkan jam dan hari  -->
                     <div class="mt-2 inline-flex items-center gap-2 px-3 py-1.5 bg-white/50 dark:bg-indigo-500/10 backdrop-blur-md rounded-full border border-indigo-100 dark:border-indigo-500/20 shadow-sm transition-all duration-500 hover:shadow-indigo-200/50 dark:hover:shadow-indigo-500/20">
                        <svg class="w-3.5 h-3.5 text-indigo-500 dark:text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                        
                        <span class="text-[10px] font-bold text-gray-600 dark:text-indigo-200 uppercase tracking-wider">
                            {{ formattedDate }}
                        </span>

                        <span class="w-[1px] h-3 bg-indigo-200 dark:bg-indigo-500/40"></span>

                        <div class="flex items-center gap-1.5">
                            <span class="relative flex h-2 w-2">
                                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-indigo-400 opacity-75"></span>
                                <span class="relative inline-flex rounded-full h-2 w-2 bg-indigo-500"></span>
                            </span>
                            <span class="text-[11px] font-black font-mono text-indigo-700 dark:text-indigo-300 dark:drop-shadow-[0_0_8px_rgba(129,140,248,0.6)] tracking-widest">
                                {{ formattedTime }}
                            </span>
                        </div>
                    </div>
                    <button @click="toggleDarkMode" class="p-2 rounded-full bg-gray-100 dark:bg-gray-700 hover:ring-2 ring-indigo-500 transition-all duration-200">
                        <span v-if="isDark" title="Ganti ke Light Mode">🌞</span>
                        <span v-else title="Ganti ke Dark Mode">🌙</span>
                    </button>

                    <div class="flex items-center gap-3 border-l pl-5 border-gray-200 dark:border-gray-600">
                        <div class="flex flex-col text-right">
                            <span class="text-xs font-bold text-gray-900 dark:text-white mb-1">{{ $page.props.auth.user.name }}</span>
                            <span class="text-[10px] text-gray-500 dark:text-gray-400 uppercase tracking-tighter">
                                {{ $page.props.auth.user.jabatan || 'User' }}
                            </span>
                        </div>

                        <div class="w-9 h-9 rounded-full bg-blue-100 dark:bg-gray-600 border-2 border-white dark:border-gray-500 shadow-sm flex items-center justify-center overflow-hidden">
                            <img v-if="$page.props.auth.user.foto && $page.props.auth.user.foto !== 'default.png'" 
                                :src="'/storage/' + $page.props.auth.user.foto" 
                                class="w-full h-full object-cover" />
                            <span v-else class="text-blue-600 dark:text-blue-300 font-bold text-sm uppercase">
                                {{ $page.props.auth.user.name.charAt(0) }}
                            </span>
                        </div>
                    </div>
                </div>
            </header>

            <main class="p-6">
                <div class="text-gray-800 dark:text-gray-200">
                    <slot />
                </div>
            </main>
        </div>
    </div>
</template>