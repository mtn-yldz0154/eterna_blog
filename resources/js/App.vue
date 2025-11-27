<template>
    <router-view />
</template>

<script setup>
import { onMounted, onUnmounted } from 'vue';
import { authService } from './services/authService';
import alertify from 'alertifyjs';

let commentCreatedListener = null;
let commentApprovedListener = null;

onMounted(() => {
    // Kullanıcı giriş yapmışsa broadcasting dinle
    if (authService.isAuthenticated()) {
        const user = authService.getUser();
        if (user && user.userToken) {
            console.log('🔔 Broadcasting dinlemeye başlanıyor...', user.userToken);
            
            // Echo bağlantısını kontrol et
            if (!window.Echo) {
                console.error('❌ Echo bulunamadı! Pusher bağlantısı kurulamamış olabilir.');
                return;
            }

            const channelName = `user.${user.userToken}`;
            console.log('📡 Kanal adı:', channelName);

            // Yorum oluşturulduğunda yazara bildirim
            try {
                const privateChannel = window.Echo.private(channelName);
                
                privateChannel.subscribed(() => {
                    console.log('✅ Kanal aboneliği başarılı:', channelName);
                });

                privateChannel.error((error) => {
                    console.error('❌ Kanal abonelik hatası:', error);
                });

                commentCreatedListener = privateChannel
                    .listen('.comment.created', (data) => {
                        console.log('📨 Yorum oluşturuldu bildirimi geldi:', data);
                        alertify.notify(data.message, 'success', 5, () => {
                            window.location.href = data.url;
                        });
                    });

                // Yorum onaylandığında yorum yapan kişiye bildirim
                commentApprovedListener = privateChannel
                    .listen('.comment.approved', (data) => {
                        console.log('✅ Yorum onaylandı bildirimi geldi:', data);
                        alertify.notify(data.message, 'success', 5, () => {
                            window.location.href = data.url;
                        });
                    });
            } catch (error) {
                console.error('❌ Broadcasting kurulum hatası:', error);
            }
        } else {
            console.warn('⚠️ Kullanıcı token bulunamadı');
        }
    } else {
        console.log('ℹ️ Kullanıcı giriş yapmamış, broadcasting dinlenmiyor');
    }
});

onUnmounted(() => {
    // Listener'ları temizle
    if (commentCreatedListener) {
        window.Echo.leave(`user.${authService.getUser()?.userToken}`);
    }
    if (commentApprovedListener) {
        window.Echo.leave(`user.${authService.getUser()?.userToken}`);
    }
});
</script>



