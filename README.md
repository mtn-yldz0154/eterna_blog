# Eterna Laravel Blog Platform

Modern bir blog platformu projesi. Laravel 12, Vue.js 3, Tailwind CSS ve Pusher kullanılarak geliştirilmiştir.

## 📋 İçindekiler

- [Gereksinimler](#gereksinimler)
- [Kurulum](#kurulum)
- [Yapılandırma](#yapılandırma)
- [Database Kurulumu](#database-kurulumu)
- [Gmail Yapılandırması](#gmail-yapılandırması)
- [Pusher Yapılandırması](#pusher-yapılandırması)
- [Postman Collection](#postman-collection)
- [Git Versiyon Kontrolü](#git-versiyon-kontrolü)
- [Task Scheduling (Cron Job)](#task-scheduling-cron-job)
- [Proje Yapısı](#proje-yapısı)
- [API Dokümantasyonu](#api-dokümantasyonu)

## 🔧 Gereksinimler

Projeyi çalıştırmak için aşağıdaki yazılımların yüklü olması gerekmektedir:

- **PHP**: >= 8.2
- **Composer**: >= 2.0
- **Node.js**: >= 18.0
- **Yarn**: >= 1.22 (npm yerine yarn kullanılması önerilir)
- **MySQL**: >= 8.0 veya **PostgreSQL**: >= 13
- **Git**: Versiyon kontrolü için

## 🚀 Kurulum

### 1. Projeyi İndirin

```bash
git clone <repository-url>
cd project
```

### 2. Composer Bağımlılıklarını Yükleyin

```bash
composer install
```

veya production için:

```bash
composer install --optimize-autoloader --no-dev
```

### 3. Frontend Bağımlılıklarını Yükleyin

**ÖNEMLİ**: Bu proje **Yarn** kullanmaktadır. npm yerine yarn kullanılması önerilir.

```bash
yarn install
```

Eğer yarn yüklü değilse, önce yarn'ı yükleyin:

```bash
npm install -g yarn
```

### 4. Environment Dosyasını Oluşturun

```bash
cp .env.example .env
```

### 5. Application Key Oluşturun

```bash
php artisan key:generate
```

### 6. Storage Link Oluşturun

```bash
php artisan storage:link
```

### 7. Frontend Build

Development için:

```bash
yarn dev
```

Production için:

```bash
yarn build
```

## ⚙️ Yapılandırma

### .env Dosyası Ayarları

`.env` dosyanızı aşağıdaki ayarlarla yapılandırın:

#### Temel Ayarlar

```env
APP_NAME="Eterna Blog"
APP_ENV=local
APP_KEY=base64:... (php artisan key:generate ile oluşturulur)
APP_DEBUG=true
APP_TIMEZONE=Europe/Istanbul
APP_URL=http://localhost:8000
```

#### Database Ayarları

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=eterna_blog
DB_USERNAME=root
DB_PASSWORD=
```

#### Mail Ayarları (Gmail için)

```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your-email@gmail.com
MAIL_PASSWORD=your-app-password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=your-email@gmail.com
MAIL_FROM_NAME="${APP_NAME}"
```

**Not**: Gmail için uygulama şifresi kullanmanız gerekmektedir. Detaylar için [Gmail Yapılandırması](#gmail-yapılandırması) bölümüne bakın.

#### Pusher Ayarları

```env
BROADCAST_CONNECTION=pusher

PUSHER_APP_ID=your-pusher-app-id
PUSHER_APP_KEY=your-pusher-app-key
PUSHER_APP_SECRET=your-pusher-app-secret
PUSHER_APP_CLUSTER=eu

VITE_PUSHER_APP_KEY="${PUSHER_APP_KEY}"
VITE_PUSHER_APP_CLUSTER="${PUSHER_APP_CLUSTER}"
```

**Not**: Pusher bilgilerini almak için [Pusher Yapılandırması](#pusher-yapılandırması) bölümüne bakın.

## 🗄️ Database Kurulumu

### 1. Database Oluşturun

MySQL'de yeni bir database oluşturun:

```sql
CREATE DATABASE eterna_blog CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### 2. Migration'ları Çalıştırın

```bash
php artisan migrate
```

### 3. Database Seed (İlk Verileri Ekleyin)

```bash
php artisan db:seed
```

Bu komut şunları yapacak:
- **User Roles** oluşturur (Admin, Writer, User)
- **Admin kullanıcısı** oluşturur

#### Admin Kullanıcı Bilgileri

Seed işlemi sonrası oluşturulan admin kullanıcı bilgileri:

- **Email**: `admin@eterna.com`
- **Şifre**: `123Asd**`
- **Rol**: Admin



### 4. Migration ve Seed Birlikte

Hem migration hem de seed işlemlerini birlikte çalıştırmak için:

```bash
php artisan migrate --seed
```

## 📧 Gmail Yapılandırması

Proje, email doğrulama ve bildirim göndermek için Gmail SMTP kullanmaktadır. Gmail ile email göndermek için **Uygulama Şifresi** oluşturmanız gerekmektedir.

### Gmail Uygulama Şifresi Alma Adımları

1. **Google Hesabınıza giriş yapın**
   - https://myaccount.google.com/ adresine gidin

2. **Güvenlik ayarlarına gidin**
   - Sol menüden "Güvenlik" sekmesine tıklayın

3. **2 Adımlı Doğrulamayı Etkinleştirin**
   - Eğer etkin değilse, "2 Adımlı Doğrulama"yı açın
   - Telefon numaranızı doğrulayın

4. **Uygulama Şifresi Oluşturun**
   - "Uygulama şifreleri" bölümüne gidin
   - "Uygulama seçin" dropdown'ından "Posta" seçin
   - "Cihaz seçin" dropdown'ından "Diğer (Özel ad)" seçin
   - "Eterna Blog" gibi bir isim girin
   - "Oluştur" butonuna tıklayın

5. **16 Haneli Şifreyi Kopyalayın**
   - Google size 16 haneli bir şifre verecek (örnek: `abcd efgh ijkl mnop`)
   - Bu şifreyi `.env` dosyasındaki `MAIL_PASSWORD` değişkenine ekleyin
   - **Boşlukları kaldırmayın veya kaldırın** (her ikisi de çalışır)

### .env Dosyasına Ekleme

```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your-email@gmail.com
MAIL_PASSWORD=abcd efgh ijkl mnop
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=your-email@gmail.com
MAIL_FROM_NAME="Eterna Blog"
```

**Not**: Normal Gmail şifrenizi kullanmayın, mutlaka uygulama şifresi oluşturun!

## 📡 Pusher Yapılandırması

Proje, real-time bildirimler için Pusher kullanmaktadır.

### Pusher Hesabı Oluşturma

1. **Pusher'a Kaydolun**
   - https://pusher.com/ adresine gidin
   - Ücretsiz hesap oluşturun

2. **Yeni App Oluşturun**
   - Dashboard'a giriş yaptıktan sonra "Create app" butonuna tıklayın
   - App adı girin (örnek: "Eterna Blog")
   - Cluster seçin (örnek: "eu" - Avrupa)
   - "Create app" butonuna tıklayın

3. **App Bilgilerini Alın**
   - App oluşturulduktan sonra "App Keys" sekmesine gidin
   - Şu bilgileri kopyalayın:
     - **App ID**
     - **Key**
     - **Secret**
     - **Cluster**

### .env Dosyasına Ekleme

```env
BROADCAST_CONNECTION=pusher

PUSHER_APP_ID=your-app-id
PUSHER_APP_KEY=your-app-key
PUSHER_APP_SECRET=your-app-secret
PUSHER_APP_CLUSTER=eu

VITE_PUSHER_APP_KEY="${PUSHER_APP_KEY}"
VITE_PUSHER_APP_CLUSTER="${PUSHER_APP_CLUSTER}"
```

**Not**: `VITE_PUSHER_APP_KEY` ve `VITE_PUSHER_APP_CLUSTER` değişkenleri frontend build için gereklidir. Bu değişkenleri ekledikten sonra `yarn build` komutunu tekrar çalıştırın.

## 📬 Postman Collection

Proje, tüm API endpoint'lerini içeren bir Postman Collection içermektedir.

### Collection Dosyası

- **Konum**: `postman/Eterna_Laravel_API.postman_collection.json`
- **Format**: Postman Collection v2.1

### Postman'de Kullanım

1. Postman uygulamasını açın
2. **Import** butonuna tıklayın
3. `postman/Eterna_Laravel_API.postman_collection.json` dosyasını seçin
4. Collection'ı import edin

### Environment Variables

Collection'da kullanılan değişkenler:

- `{{base_url}}`: API base URL (varsayılan: `http://127.0.0.1:8000`)
- `{{auth_token}}`: Authentication token (Login sonrası alınan token)

### Collection İçeriği

Collection şu kategorilere ayrılmıştır:

1. **Auth**: Kullanıcı kayıt, giriş, doğrulama ve profil yönetimi (8 endpoint)
2. **Blogs**: Blog oluşturma, güncelleme, silme ve listeleme (10 endpoint)
3. **Blog Comments**: Yorum oluşturma, listeleme ve silme (3 endpoint)
4. **Notifications**: Bildirim yönetimi (4 endpoint)
5. **Admin**: Admin panel endpoint'leri (18 endpoint)
6. **Broadcasting**: Real-time broadcasting authentication (1 endpoint)

### API Endpoint'leri

Tüm endpoint'ler `/api/v1/` prefix'i ile başlar (Broadcasting auth hariç: `/api/broadcasting/auth`).

**Not**: Çoğu endpoint authentication gerektirir. Önce Login endpoint'ini kullanarak token alın ve `{{auth_token}}` değişkenine atayın.

## 🔀 Git Versiyon Kontrolü

Bu proje Git versiyon kontrol sistemi kullanmaktadır.

### Git Kurulumu

1. Git'in yüklü olduğundan emin olun:
```bash
git --version
```

2. Git repository'sini başlatın (eğer henüz başlatılmadıysa):
```bash
git init
```

3. İlk commit'i yapın:
```bash
git add .
git commit -m "Initial commit"
```

4. Remote repository ekleyin (GitHub, GitLab, vb.):
```bash
git remote add origin <repository-url>
git branch -M main
git push -u origin main
```

### .gitignore

Proje, Laravel için standart `.gitignore` dosyasını içermektedir. Bu dosya şunları hariç tutar:
- `.env` dosyaları
- `vendor/` klasörü
- `node_modules/` klasörü
- `storage/` ve `bootstrap/cache/` içindeki log ve cache dosyaları
- IDE ayar dosyaları
- `public/build/` klasörü

## ⏰ Task Scheduling (Cron Job)

Bu proje, Laravel'in Task Scheduling özelliğini kullanarak otomatik görevler çalıştırmaktadır.

### Cron Job Kurulumu

Sunucunuzda aşağıdaki cron job'u ayarlaması gerekmektedir:

```bash
* * * * * cd /path-to-your-project && php artisan schedule:run >> /dev/null 2>&1
```

**Not:** `/path-to-your-project` kısmını projenizin gerçek yoluna göre değiştirin.

Örnek:
```bash
* * * * * cd /var/www/eterna-blog && php artisan schedule:run >> /dev/null 2>&1
```

### Otomatik Görevler

- **Aktif Olmayan Blog Silme**: Her gün saat 02:00'de (Europe/Istanbul saat dilimi) çalışır. 1 hafta boyunca hiç yorum almamış blogları otomatik olarak siler.

Komut: `php artisan blogs:delete-inactive`

Manuel olarak test etmek için:
```bash
php artisan blogs:delete-inactive
```

## 📁 Proje Yapısı

```
project/
├── app/
│   ├── Console/Commands/          # Artisan komutları
│   ├── DDD/                       # Domain Driven Design yapısı
│   │   ├── Application/           # Application Services
│   │   ├── Domain/                 # Domain Models
│   │   └── Insfrastructure/       # Repository Implementations
│   ├── Helpers/                    # Helper sınıfları
│   ├── Http/Controllers/           # Controller'lar
│   ├── Mail/                       # Mail sınıfları
│   └── Models/                     # Eloquent Models
├── config/                         # Yapılandırma dosyaları
├── database/
│   ├── migrations/                 # Database migration'ları
│   └── seeders/                    # Database seeder'ları
├── postman/                        # Postman Collection
├── public/                         # Public dosyalar
├── resources/
│   └── js/                         # Vue.js frontend
│       ├── components/             # Vue component'leri
│       ├── router/                 # Vue Router
│       ├── services/               # API servisleri
│       └── App.vue                 # Ana Vue component
├── routes/
│   ├── api.php                     # API route'ları
│   ├── web.php                     # Web route'ları
│   ├── console.php                 # Scheduled task'lar
│   └── channels.php                # Broadcasting channel'ları
├── storage/                         # Storage dosyaları
└── .env                            # Environment değişkenleri
```

## 📚 API Dokümantasyonu

### Authentication

Tüm authenticated endpoint'ler için `Authorization: Bearer {token}` header'ı gereklidir.

### Temel Endpoint'ler

#### Public Endpoints

- `GET /api/v1/blogs` - Yayınlanmış blogları listele
- `GET /api/v1/blog/slug/{slug}` - Slug'a göre blog getir

#### Auth Endpoints

- `POST /api/v1/auth/register` - Kullanıcı kaydı
- `POST /api/v1/auth/login` - Kullanıcı girişi
- `POST /api/v1/auth/send-verification-code` - Doğrulama kodu gönder
- `POST /api/v1/auth/verify-email` - Email doğrula
- `POST /api/v1/auth/logout` - Çıkış yap (Auth gerekli)
- `GET /api/v1/auth/me` - Mevcut kullanıcı bilgileri (Auth gerekli)
- `PUT /api/v1/auth/profile` - Profil güncelle (Auth gerekli)
- `POST /api/v1/auth/profile/picture` - Profil resmi güncelle (Auth gerekli)

#### Blog Endpoints (Auth gerekli)

- `POST /api/v1/blog/create` - Blog oluştur
- `GET /api/v1/blog/my-blogs` - Kullanıcının bloglarını listele
- `GET /api/v1/blog/categories` - Kategorileri listele
- `GET /api/v1/blog/{blogToken}` - Blog detayı
- `PUT /api/v1/blog/{blogToken}` - Blog güncelle
- `DELETE /api/v1/blog/{blogToken}` - Blog sil
- `POST /api/v1/blog/{blogToken}/publish` - Blog yayınla
- `POST /api/v1/blog/{blogToken}/unpublish` - Blog taslağa al

#### Comment Endpoints (Auth gerekli)

- `POST /api/v1/blog-comments/{blogToken}` - Yorum oluştur
- `GET /api/v1/blog-comments/{blogToken}` - Blog yorumlarını listele
- `DELETE /api/v1/blog-comments/{commentToken}` - Yorum sil

#### Notification Endpoints (Auth gerekli)

- `GET /api/v1/notifications` - Bildirimleri listele
- `GET /api/v1/notifications/unread-count` - Okunmamış bildirim sayısı
- `PUT /api/v1/notifications/{notificationToken}/read` - Bildirimi okundu işaretle
- `DELETE /api/v1/notifications/{notificationToken}` - Bildirim sil

#### Admin Endpoints (Admin rolü gerekli)

- `GET /api/v1/admin/dashboard/stats` - Dashboard istatistikleri
- `GET /api/v1/admin/users` - Kullanıcıları listele
- `DELETE /api/v1/admin/users/{userToken}` - Kullanıcı sil
- `GET /api/v1/admin/writers` - Yazarları listele
- `POST /api/v1/admin/writers/{userToken}/approve` - Yazar onayla
- `POST /api/v1/admin/writers/{userToken}/deactivate` - Yazarı deaktif et
- `DELETE /api/v1/admin/writers/{userToken}` - Yazar sil
- `POST /api/v1/admin/writers/{userToken}/reject` - Yazar başvurusunu reddet
- `GET /api/v1/admin/blogs` - Tüm blogları listele
- `GET /api/v1/admin/blogs/{blogToken}` - Blog detayı
- `PUT /api/v1/admin/blogs/{blogToken}` - Blog güncelle
- `DELETE /api/v1/admin/blogs/{blogToken}` - Blog sil
- `PUT /api/v1/admin/comments/{commentToken}/status` - Yorum durumu güncelle
- `DELETE /api/v1/admin/comments/{commentToken}` - Yorum sil
- `GET /api/v1/admin/categories` - Kategorileri listele
- `POST /api/v1/admin/categories` - Kategori oluştur
- `PUT /api/v1/admin/categories/{categoryToken}` - Kategori güncelle
- `DELETE /api/v1/admin/categories/{categoryToken}` - Kategori sil
- `POST /api/v1/admin/categories/{categoryToken}/deactivate` - Kategoriyi deaktif et
- `POST /api/v1/admin/categories/{categoryToken}/activate` - Kategoriyi aktif et

Detaylı API dokümantasyonu için Postman Collection'ı kullanabilirsiniz.

## 🛠️ Geliştirme

### Development Server

Backend:
```bash
php artisan serve
```

Frontend (ayrı terminal):
```bash
yarn dev
```

### Queue Worker

Real-time bildirimler için queue worker çalıştırın:

```bash
php artisan queue:work
```

### Cache Temizleme

```bash
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear
```

## 📝 Notlar

- Proje **Yarn** kullanmaktadır, npm yerine yarn kullanılması önerilir
- Gmail için mutlaka **Uygulama Şifresi** kullanın, normal şifre çalışmaz
- Pusher bilgilerini `.env` dosyasına ekledikten sonra `yarn build` komutunu tekrar çalıştırın
- Production ortamında `APP_DEBUG=false` olarak ayarlayın
- Database seed işleminden sonra admin şifresini değiştirmeyi unutmayın


