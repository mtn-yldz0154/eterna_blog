import axios from 'axios';
import Echo from 'laravel-echo';
import Pusher from 'pusher-js';

window.axios = axios;
window.axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';

// Laravel Echo yapılandırması
window.Pusher = Pusher;

// Echo bağlantısını kur
try {
    // Pusher bilgileri
    const pusherKey = import.meta.env.VITE_PUSHER_APP_KEY || '9398275d3d0628ecde71';
    const pusherCluster = import.meta.env.VITE_PUSHER_APP_CLUSTER || 'eu';

    if (!pusherKey || pusherKey === 'your-pusher-key') {
        console.warn('⚠️ Pusher key bulunamadı! .env dosyasında VITE_PUSHER_APP_KEY kontrol edin.');
    }

    // Token'ı dinamik olarak almak için function kullan
    const getAuthToken = () => {
        return localStorage.getItem('auth_token') || '';
    };

    window.Echo = new Echo({
        broadcaster: 'pusher',
        key: pusherKey || 'your-pusher-key',
        cluster: pusherCluster || 'mt1',
        forceTLS: true,
        encrypted: true,
        authEndpoint: '/api/broadcasting/auth',
        auth: {
            headers: {
                Authorization: `Bearer ${getAuthToken()}`,
                Accept: 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
            },
        },
        enabledTransports: ['ws', 'wss'],
    });
    
    // Token'ı console'da göster (debug için)
    console.log('🔑 Auth Token:', getAuthToken() ? 'Token var (' + getAuthToken().substring(0, 20) + '...)' : 'Token yok!');

    // Bağlantı durumunu logla
    window.Echo.connector.pusher.connection.bind('connected', () => {
        console.log('✅ Pusher bağlantısı başarılı!');
    });

    window.Echo.connector.pusher.connection.bind('disconnected', () => {
        console.warn('⚠️ Pusher bağlantısı kesildi!');
    });

    window.Echo.connector.pusher.connection.bind('error', (error) => {
        console.error('❌ Pusher bağlantı hatası:', error);
    });

    console.log('🔌 Echo yapılandırıldı:', {
        key: pusherKey ? '✅ Var' : '❌ Yok',
        cluster: pusherCluster || 'mt1',
    });
} catch (error) {
    console.error('❌ Echo kurulum hatası:', error);
}
