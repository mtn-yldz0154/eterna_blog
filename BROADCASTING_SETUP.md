# Laravel Broadcasting Kurulumu

## Real-time Bildirimler

Bu sistem, yorum oluşturulduğunda ve yorum onaylandığında real-time bildirimler gönderir.

## Kurulum Adımları

### 1. NPM Paketlerini Yükleyin

```bash
yarn install
```

veya

```bash
npm install
```

Bu komut şu paketleri yükleyecek:
- `laravel-echo`
- `pusher-js`

### 2. Pusher Hesabı Oluşturun

1. [Pusher](https://pusher.com/) sitesine gidin ve ücretsiz hesap oluşturun
2. Yeni bir app oluşturun
3. App bilgilerini alın:
   - App ID
   - Key
   - Secret
   - Cluster

### 3. .env Dosyasını Güncelleyin

`.env` dosyanıza şu satırları ekleyin:

```env
BROADCAST_CONNECTION=pusher

PUSHER_APP_ID=your-app-id
PUSHER_APP_KEY=your-app-key
PUSHER_APP_SECRET=your-app-secret
PUSHER_APP_CLUSTER=mt1

VITE_PUSHER_APP_KEY="${PUSHER_APP_KEY}"
VITE_PUSHER_APP_CLUSTER="${PUSHER_APP_CLUSTER}"
```

### 4. Queue Worker'ı Çalıştırın

Broadcasting event'leri queue üzerinden çalışır, bu yüzden queue worker'ı çalıştırmanız gerekir:

```bash
php artisan queue:work
```

veya development için:

```bash
php artisan queue:listen
```

### 5. Frontend Build

Frontend'i yeniden build edin:

```bash
yarn build
```

veya development için:

```bash
yarn dev
```

## Nasıl Çalışır?

### Event'ler

1. **CommentCreated**: Yorum oluşturulduğunda yazara bildirim gönderir
   - Channel: `private-user.{writerToken}`
   - Event: `comment.created`

2. **CommentApproved**: Yorum onaylandığında yorum yapan kişiye bildirim gönderir
   - Channel: `private-user.{commenterToken}`
   - Event: `comment.approved`

### Frontend Dinleme

`App.vue` dosyasında event'ler dinlenir:
- Kullanıcı giriş yaptığında kendi kanalına abone olur
- Event geldiğinde alertify ile bildirim gösterilir
- Bildirime tıklanınca ilgili blog sayfasına yönlendirilir

### Channel Authorization

`routes/channels.php` dosyasında channel authorization tanımlıdır:
- Kullanıcı sadece kendi kanalına erişebilir
- `auth:sanctum` middleware ile korunur

## Test Etme

1. İki farklı kullanıcı ile giriş yapın (biri yazar, biri normal kullanıcı)
2. Normal kullanıcı ile bir bloga yorum yapın
3. Yazar kullanıcıda real-time bildirim görünmeli
4. Admin panelden yorumu onaylayın
5. Yorum yapan kullanıcıda real-time bildirim görünmeli

## Alternatif: Laravel Reverb

Pusher yerine Laravel Reverb kullanmak isterseniz:

1. Reverb'i kurun: `composer require laravel/reverb`
2. `.env` dosyasında `BROADCAST_CONNECTION=reverb` yapın
3. Reverb server'ı çalıştırın: `php artisan reverb:start`

## Sorun Giderme

- **Event'ler gelmiyor**: Queue worker'ın çalıştığından emin olun
- **Channel authorization hatası**: `routes/channels.php` dosyasını kontrol edin
- **Pusher bağlantı hatası**: `.env` dosyasındaki Pusher bilgilerini kontrol edin
- **Frontend'de Echo çalışmıyor**: Browser console'da hataları kontrol edin

