<template>
    <div class="min-h-screen bg-gray-50">
        <Header />
        
        <main class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <!-- Page Title -->
            <div class="mb-8">
                <h1 class="text-3xl font-bold text-gray-900 mb-2">Bildirimlerim</h1>
                <p class="text-gray-600">Tüm bildirimlerinizi buradan görüntüleyebilirsiniz</p>
            </div>
            
            <!-- Loading State -->
            <div v-if="loading" class="text-center py-12">
                <div class="inline-block animate-spin rounded-full h-8 w-8 border-b-2 border-indigo-600"></div>
                <p class="mt-2 text-gray-600">Yükleniyor...</p>
            </div>

            <!-- Notifications List -->
            <div v-else-if="notifications.length > 0" class="space-y-4">
                <div
                    v-for="notification in notifications"
                    :key="notification.notificationToken"
                    :class="[
                        'bg-white rounded-lg shadow-sm border p-4 transition',
                        notification.status === 0 ? 'border-indigo-300 bg-indigo-50' : 'border-gray-200'
                    ]"
                >
                    <div class="flex items-start justify-between">
                        <div class="flex-1">
                            <div class="flex items-center space-x-2 mb-2">
                                <h3 class="text-lg font-semibold text-gray-900">
                                    {{ notification.title }}
                                </h3>
                                <span
                                    v-if="notification.status === 0"
                                    class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-indigo-100 text-indigo-800"
                                >
                                    Yeni
                                </span>
                            </div>
                            <p class="text-gray-700 mb-2">{{ notification.content }}</p>
                            <p class="text-sm text-gray-500">
                                {{ formatDate(notification.createdAt) }}
                            </p>
                        </div>
                        <div class="flex items-center space-x-2 ml-4">
                            <button
                                v-if="notification.status === 0"
                                @click="markAsRead(notification.notificationToken)"
                                class="p-2 text-gray-400 hover:text-indigo-600 transition"
                                title="Okundu olarak işaretle"
                            >
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                            </button>
                            <button
                                @click="deleteNotification(notification.notificationToken)"
                                class="p-2 text-gray-400 hover:text-red-600 transition"
                                title="Sil"
                            >
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Empty State -->
            <div v-else class="text-center py-12">
                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                </svg>
                <p class="mt-4 text-gray-500 text-lg">Henüz bildiriminiz bulunmamaktadır.</p>
            </div>
        </main>
    </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import { useRouter } from 'vue-router';
import Header from './layout/Header.vue';
import { notificationService } from '../services/notificationService';
import alertify from 'alertifyjs';

const router = useRouter();

const notifications = ref([]);
const loading = ref(false);

const loadNotifications = async () => {
    loading.value = true;
    try {
        const response = await notificationService.getNotifications();
        if (response.success) {
            notifications.value = response.data;
        } else {
            alertify.error(response.message || 'Bildirimler yüklenemedi');
        }
    } catch (error) {
        console.error('Bildirimler yüklenemedi:', error);
        alertify.error('Bildirimler yüklenirken bir hata oluştu');
    } finally {
        loading.value = false;
    }
};

const markAsRead = async (notificationToken) => {
    try {
        const response = await notificationService.markAsRead(notificationToken);
        if (response.success) {
            // Bildirimi listede güncelle
            const notification = notifications.value.find(n => n.notificationToken === notificationToken);
            if (notification) {
                notification.status = 1;
            }
            alertify.success('Bildirim okundu olarak işaretlendi');
            // Header'daki sayıyı güncellemek için sayfayı yeniden yükle
            window.dispatchEvent(new Event('notification-updated'));
        } else {
            alertify.error(response.message || 'Bildirim güncellenemedi');
        }
    } catch (error) {
        console.error('Bildirim güncellenemedi:', error);
        alertify.error('Bildirim güncellenirken bir hata oluştu');
    }
};

const deleteNotification = async (notificationToken) => {
    if (!confirm('Bu bildirimi silmek istediğinize emin misiniz?')) {
        return;
    }

    try {
        const response = await notificationService.deleteNotification(notificationToken);
        if (response.success) {
            // Bildirimi listeden kaldır
            notifications.value = notifications.value.filter(
                n => n.notificationToken !== notificationToken
            );
            alertify.success('Bildirim silindi');
            // Header'daki sayıyı güncellemek için sayfayı yeniden yükle
            window.dispatchEvent(new Event('notification-updated'));
        } else {
            alertify.error(response.message || 'Bildirim silinemedi');
        }
    } catch (error) {
        console.error('Bildirim silinemedi:', error);
        alertify.error('Bildirim silinirken bir hata oluştu');
    }
};

const formatDate = (dateString) => {
    const date = new Date(dateString);
    const now = new Date();
    const diff = now - date;
    const seconds = Math.floor(diff / 1000);
    const minutes = Math.floor(seconds / 60);
    const hours = Math.floor(minutes / 60);
    const days = Math.floor(hours / 24);

    if (seconds < 60) {
        return 'Az önce';
    } else if (minutes < 60) {
        return `${minutes} dakika önce`;
    } else if (hours < 24) {
        return `${hours} saat önce`;
    } else if (days < 7) {
        return `${days} gün önce`;
    } else {
        return date.toLocaleDateString('tr-TR', {
            year: 'numeric',
            month: 'long',
            day: 'numeric',
        });
    }
};

onMounted(() => {
    loadNotifications();
    
    // Bildirim güncelleme event'ini dinle
    window.addEventListener('notification-updated', loadNotifications);
});
</script>


