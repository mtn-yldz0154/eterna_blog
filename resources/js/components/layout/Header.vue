<template>
    <header class="bg-white shadow-sm border-b border-gray-200 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <div class="flex items-center">
                    <router-link to="/" class="text-2xl font-bold text-indigo-600 hover:text-indigo-700">
                        EternaBlogs
                    </router-link>
                </div>
                
                <div class="flex items-center space-x-4">
                    <template v-if="isAuthenticated">
                        <!-- Bildirim İkonu -->
                        <div class="relative">
                            <router-link
                                to="/notifications"
                                class="relative p-2 text-gray-600 hover:text-indigo-600 transition inline-block"
                            >
                                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                                </svg>
                                <span
                                    v-if="unreadCount > 0"
                                    class="absolute top-1 right-1 block h-4 w-4 rounded-full bg-red-500 text-white text-[10px] font-bold flex items-center justify-center border border-white z-10"
                                >
                                    {{ unreadCount > 99 ? '99+' : unreadCount }}
                                </span>
                            </router-link>
                        </div>
                        
                        <div class="relative">
                            <button
                                @click="showProfileMenu = !showProfileMenu"
                                class="flex items-center space-x-2 focus:outline-none"
                            >
                                <img
                                    :src="profileImageUrl"
                                    alt="Profil"
                                    class="w-10 h-10 rounded-full object-cover border-2 border-indigo-200 hover:border-indigo-400 transition"
                                />
                                <span class="text-gray-700 font-medium">{{ user?.name }}</span>
                                <svg class="w-4 h-4 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                </svg>
                            </button>

                            <!-- Dropdown Menu -->
                            <div
                                v-if="showProfileMenu"
                                @click.stop
                                class="absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg py-1 z-50 border border-gray-200"
                            >
                                <router-link
                                    to="/profile"
                                    @click="showProfileMenu = false"
                                    class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 flex items-center space-x-2"
                                >
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                    </svg>
                                    <span>Hesabım</span>
                                </router-link>
                                <router-link
                                    v-if="isWriter"
                                    to="/my-blogs"
                                    @click="showProfileMenu = false"
                                    class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 flex items-center space-x-2"
                                >
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                    </svg>
                                    <span>Bloglarım</span>
                                </router-link>
                                <router-link
                                    v-if="isAdmin"
                                    to="/panel"
                                    @click="showProfileMenu = false"
                                    class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 flex items-center space-x-2"
                                >
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                                    </svg>
                                    <span>Yönetim Paneli</span>
                                </router-link>
                                <button
                                    @click="handleLogout"
                                    class="w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 flex items-center space-x-2"
                                >
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                                    </svg>
                                    <span>Çıkış Yap</span>
                                </button>
                            </div>
                        </div>
                    </template>
                    <template v-else>
                        <router-link
                            to="/login"
                            class="px-4 py-2 text-sm font-medium text-gray-700 hover:text-gray-900 border border-gray-300 rounded-lg hover:bg-gray-50 transition"
                        >
                            Giriş Yap
                        </router-link>
                        <router-link
                            to="/register"
                            class="px-4 py-2 text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 rounded-lg transition"
                        >
                            Kayıt Ol
                        </router-link>
                    </template>
                </div>
            </div>
        </div>
    </header>
</template>

<script setup>
import { computed, ref, onMounted, onUnmounted } from 'vue';
import { useRouter } from 'vue-router';
import { authService } from '../../services/authService';
import { notificationService } from '../../services/notificationService';

const router = useRouter();

const isAuthenticated = computed(() => authService.isAuthenticated());
const user = computed(() => authService.getUser());
const isAdmin = computed(() => authService.isAdmin());
const isWriter = computed(() => authService.isWriter());
const showProfileMenu = ref(false);
const unreadCount = ref(0);

const profileImageUrl = computed(() => {
    if (user.value?.pp) {
        return `/storage/${user.value.pp}`;
    }
    return '/storage/default.png';
});

const handleLogout = async () => {
    await authService.logout();
    router.push('/');
};

// Click outside handler
const handleClickOutside = (event) => {
    if (showProfileMenu.value && !event.target.closest('.relative')) {
        showProfileMenu.value = false;
    }
};

// Okunmamış bildirim sayısını yükle
const loadUnreadCount = async () => {
    if (isAuthenticated.value) {
        try {
            const response = await notificationService.getUnreadCount();
            if (response.success) {
                unreadCount.value = response.data.unreadCount;
            }
        } catch (error) {
            console.error('Bildirim sayısı yüklenemedi:', error);
        }
    }
};

// Add click listener when component mounts
onMounted(() => {
    document.addEventListener('click', handleClickOutside);
    loadUnreadCount();
    
    // Her 30 saniyede bir güncelle
    const interval = setInterval(loadUnreadCount, 30000);
    
    // Bildirim güncelleme event'ini dinle
    window.addEventListener('notification-updated', loadUnreadCount);
    
    onUnmounted(() => {
        clearInterval(interval);
        window.removeEventListener('notification-updated', loadUnreadCount);
    });
});

onUnmounted(() => {
    document.removeEventListener('click', handleClickOutside);
});
</script>

