# RunFlow Project Specification and Docker Deployment Plan

## 1. Ringkasan Proyek

RunFlow adalah aplikasi web berbasis Laravel untuk mengelola event lari. Aplikasi ini mempertemukan dua peran utama:

- **Client**: pihak instansi/perusahaan yang mengajukan event, memantau status event, melihat data peserta, mengirim pesan ke EO, dan menggunakan fitur AI analytics.
- **EO**: event organizer yang mengelola event masuk, memperbarui status event, mengelola progress operasional, mengimpor data peserta dari CSV, membalas pesan client, dan mengelola status akun user client.

Target deployment yang diminta:

- Database: **MariaDB**
- Web server: **Apache**
- Container: **Docker Compose minimal**
- Service yang diperlukan saja:
  - `app`: Laravel + PHP + Apache
  - `mariadb`: database MariaDB
- Service yang tidak diperlukan untuk versi sekarang tidak dimasukkan:
  - Redis
  - Mailhog
  - Queue worker terpisah
  - Node/Vite dev server
  - phpMyAdmin

## 2. Stack Teknologi

### Backend

- PHP `^8.3`
- Laravel Framework `^13.8`
- Laravel Tinker `^3.0`
- Blade templates
- Laravel session, cache, migration, model, policy, middleware

### Frontend

- Blade view
- Tailwind CSS CDN pada layout utama aplikasi
- Vite dan Tailwind 4 tersedia di `package.json`, tetapi tidak wajib untuk menjalankan fitur utama aplikasi karena sebagian besar UI memakai Blade + CDN

### Database

- Target deployment: MariaDB
- Development saat ini memakai SQLite, tetapi konfigurasi Laravel sudah mendukung `mariadb`
- Tabel domain utama:
  - `users`
  - `client_profiles`
  - `eo_profiles`
  - `events`
  - `event_progress`
  - `messages`
  - `peserta_event`

### External Integration

- LLM analytics:
  - Default provider: Gemini
  - Alternatif: OpenAI
- File upload:
  - TOR event disimpan ke disk `public`
  - Perlu menjalankan `php artisan storage:link`

## 3. Role dan Hak Akses

### Client

Client adalah user yang mengajukan dan memantau event.

Fitur Client:

- Login
- Logout
- Dashboard client
- Melihat daftar event miliknya
- Membuat event baru
- Upload file TOR saat membuat event
- Melihat detail event
- Melihat KPI event
- Melihat data peserta event
- Melihat analitik demografi peserta:
  - gender
  - kategori peserta
  - usia
- Melihat progress pekerjaan EO
- Mengirim pesan ke EO pada event tertentu
- Membuka inbox pesan client
- Mengirim pertanyaan ke AI chat untuk analisis event

Route Client:

```text
GET  /client/dashboard
GET  /client/events
GET  /client/events/create
POST /client/events
GET  /client/events/{event}
POST /client/events/{event}/chat
GET  /client/messages
POST /client/events/{event}/messages
```

### EO

EO adalah user event organizer yang mengelola operasional event.

Fitur EO:

- Login
- Logout
- Dashboard EO
- Melihat semua event
- Filter dan pencarian event
- Melihat halaman manage events
- Mengubah status event:
  - `Pending`
  - `In Progress`
  - `Done`
  - `Cancelled`
- Melihat detail event
- Menambahkan progress event
- Mengubah progress event
- Mengelola tahapan progress:
  - `Pending`
  - `On Progress`
  - `Done`
- Melihat data peserta
- Upload CSV peserta event
- Mengimpor data peserta ke database
- Membaca pesan dari client
- Mengirim pesan ke client
- Melihat daftar user client
- Mengaktifkan atau menonaktifkan akun user client

Route EO:

```text
GET   /eo/dashboard
GET   /eo/manage-events
PATCH /eo/events/{event}/status
GET   /eo/events/{event}
POST  /eo/events/{event}/messages
PATCH /eo/progress/{progress}
POST  /eo/events/{event}/progress
GET   /eo/data-peserta
GET   /eo/events/{event}/upload-csv
POST  /eo/events/{event}/upload-csv
GET   /eo/messages
GET   /eo/users
PATCH /eo/users/{user}/toggle-status
```

### Shared Auth

Fitur auth:

- Halaman login
- Proses login
- Redirect dashboard berdasarkan role
- Logout
- Middleware `auth`
- Middleware custom `role`

Route auth:

```text
GET  /
GET  /login
POST /login
GET  /dashboard
POST /logout
GET  /up
```

## 4. Modul Fitur

### 4.1 Authentication and Authorization

Deskripsi:

- User login memakai email dan password.
- Setelah login, user diarahkan ke dashboard sesuai role.
- Role yang tersedia hanya `Client` dan `EO`.
- Middleware `role` membatasi halaman berdasarkan role user.
- Policy event membatasi akses event:
  - Client hanya melihat event miliknya.
  - EO dapat melihat dan mengelola semua event.

Catatan:

- Field `status_akun` tersedia (`Aktif` atau `Nonaktif`), tetapi perlu dipastikan apakah status ini akan diblokir saat login pada versi deployment final.

### 4.2 Event Management

Fitur:

- Client membuat event baru.
- Client mengisi:
  - nama event
  - kategori event
  - target peserta
  - tanggal event
  - file TOR opsional
- EO melihat semua event.
- EO mengubah status event.
- Client melihat status event miliknya.

Status event:

```text
Pending
In Progress
Done
Cancelled
```

### 4.3 Event Progress Tracking

Fitur:

- EO menambahkan tahapan progress event.
- EO memperbarui status tahapan.
- Client melihat progress yang sudah dibuat EO.

Status tahapan:

```text
Pending
On Progress
Done
```

### 4.4 Participant Data Management

Fitur:

- EO melihat halaman data peserta.
- EO memilih event.
- EO upload CSV peserta.
- Data peserta disimpan ke tabel `peserta_event`.

Kolom CSV yang diharapkan:

```text
id_pendaftaran
nama_peserta
gender
usia
kategori
ukuran_jersey
waktu_daftar
```

Data peserta digunakan untuk:

- jumlah peserta
- statistik gender
- statistik usia
- statistik kategori
- konteks AI analytics

### 4.5 Messaging

Fitur:

- Client mengirim pesan pada event tertentu.
- EO melihat pesan dari client.
- EO membalas pesan pada event tertentu.
- Kedua role dapat melihat daftar pesan terkait event.

Data pesan:

- event terkait
- pengirim
- isi pesan
- timestamp

### 4.6 AI Analytics

Fitur:

- Client dapat mengirim pertanyaan AI pada detail event.
- Sistem membangun konteks dari:
  - data event
  - jumlah peserta
  - demografi peserta
  - progress event
- Provider default adalah Gemini.
- Provider alternatif adalah OpenAI.

Environment yang diperlukan:

```env
LLM_PROVIDER=gemini
LLM_API_KEY=
LLM_API_URL=https://generativelanguage.googleapis.com/v1beta/models/gemini-pro:generateContent
```

Catatan deployment:

- Container `app` harus punya akses outbound HTTPS ke API LLM.
- Jika tidak memakai AI, `LLM_API_KEY` boleh kosong tetapi fitur chat AI tidak akan berfungsi penuh.

### 4.7 User Management

Fitur:

- EO melihat daftar user.
- EO dapat toggle status akun user:
  - `Aktif`
  - `Nonaktif`

Catatan:

- Modul ini saat ini tersedia pada route EO.
- Jika status akun harus memblokir login, perlu penambahan validasi di proses login atau middleware.

## 5. Skema Database

### 5.1 Entity Relationship

```text
users 1 --- 1 client_profiles
users 1 --- 1 eo_profiles
users 1 --- * events
users 1 --- * messages

events 1 --- * event_progress
events 1 --- * messages
events 1 --- * peserta_event
```

### 5.2 Tabel `users`

Kolom utama:

- `id`
- `name`
- `email`
- `email_verified_at`
- `password`
- `role`
- `status_akun`
- `remember_token`
- `created_at`
- `updated_at`

Enum:

```text
role: Client, EO
status_akun: Aktif, Nonaktif
```

### 5.3 Tabel `client_profiles`

Kolom utama:

- `id`
- `user_id`
- `nama_instansi`
- `no_hp`
- `alamat`
- `nama_pic`
- `created_at`
- `updated_at`

Relasi:

- `user_id` references `users.id`
- delete cascade

### 5.4 Tabel `eo_profiles`

Kolom utama:

- `id`
- `user_id`
- `nama_staff`
- `jabatan`
- `created_at`
- `updated_at`

Relasi:

- `user_id` references `users.id`
- delete cascade

### 5.5 Tabel `events`

Kolom utama:

- `id`
- `id_client`
- `nama_event`
- `kategori_event`
- `target_peserta`
- `tanggal_event`
- `file_tor`
- `status_event`
- `created_at`
- `updated_at`

Enum:

```text
status_event: Pending, In Progress, Done, Cancelled
```

Relasi:

- `id_client` references `users.id`
- delete cascade

### 5.6 Tabel `event_progress`

Kolom utama:

- `id`
- `id_event`
- `nama_tahapan`
- `status_tahapan`
- `catatan`
- `created_at`
- `updated_at`

Enum:

```text
status_tahapan: Pending, On Progress, Done
```

Relasi:

- `id_event` references `events.id`
- delete cascade

### 5.7 Tabel `messages`

Kolom utama:

- `id`
- `id_event`
- `id_pengirim`
- `isi_pesan`
- `created_at`
- `updated_at`

Relasi:

- `id_event` references `events.id`
- delete cascade
- `id_pengirim` references `users.id`
- delete cascade

### 5.8 Tabel `peserta_event`

Kolom utama:

- `id`
- `id_event`
- `id_pendaftaran`
- `nama_peserta`
- `gender`
- `usia`
- `kategori`
- `ukuran_jersey`
- `waktu_daftar`
- `created_at`
- `updated_at`

Enum:

```text
gender: L, P
```

Relasi:

- `id_event` references `events.id`
- delete cascade

### 5.9 Tabel Infrastruktur Laravel

Tabel Laravel yang ikut digunakan:

- `sessions`
- `password_reset_tokens`
- `cache`
- `cache_locks`
- `jobs`
- `job_batches`
- `failed_jobs`

Untuk Docker minimal, rekomendasi runtime:

```env
SESSION_DRIVER=file
CACHE_STORE=file
QUEUE_CONNECTION=sync
```

Dengan konfigurasi ini, aplikasi tidak membutuhkan queue worker, Redis, atau service cache tambahan.

## 6. Environment Docker

Target `.env` untuk Docker:

```env
APP_NAME=RunFlow
APP_ENV=local
APP_KEY=
APP_DEBUG=true
APP_URL=http://localhost:8000

APP_LOCALE=en
APP_FALLBACK_LOCALE=en
APP_FAKER_LOCALE=en_US

LOG_CHANNEL=stack
LOG_STACK=single
LOG_LEVEL=debug

DB_CONNECTION=mariadb
DB_HOST=mariadb
DB_PORT=3306
DB_DATABASE=runflow
DB_USERNAME=runflow
DB_PASSWORD=runflow_password

SESSION_DRIVER=file
SESSION_LIFETIME=120
SESSION_ENCRYPT=false
SESSION_PATH=/
SESSION_DOMAIN=null

BROADCAST_CONNECTION=log
FILESYSTEM_DISK=local
QUEUE_CONNECTION=sync
CACHE_STORE=file

MAIL_MAILER=log
MAIL_FROM_ADDRESS=hello@example.com
MAIL_FROM_NAME="${APP_NAME}"

LLM_PROVIDER=gemini
LLM_API_KEY=
LLM_API_URL=https://generativelanguage.googleapis.com/v1beta/models/gemini-pro:generateContent

VITE_APP_NAME="${APP_NAME}"
```

Production adjustment:

```env
APP_ENV=production
APP_DEBUG=false
APP_URL=https://your-domain.example
```

## 7. Docker Architecture

### 7.1 Service Minimal

Service yang dibuat:

```text
app
mariadb
```

Service yang tidak dibuat:

```text
redis
mailhog
node
queue
scheduler
phpmyadmin
nginx
```

Alasan:

- Aplikasi saat ini tidak membutuhkan Redis.
- Email masih memakai `log`.
- Queue bisa memakai `sync`.
- Frontend utama memakai Blade + Tailwind CDN.
- Apache dipakai langsung sebagai web server.
- MariaDB adalah satu-satunya database service yang dibutuhkan.

### 7.2 Port

```text
app     : host 8000 -> container 80
mariadb : host 3306 -> container 3306
```

Jika port 3306 host sudah dipakai, gunakan:

```text
mariadb : host 3307 -> container 3306
```

## 8. File Docker yang Disarankan

Struktur file:

```text
.
├── Dockerfile
├── docker-compose.yml
├── docker/
│   └── apache/
│       └── 000-default.conf
├── .dockerignore
└── .env.docker.example
```

## 9. Template `Dockerfile`

```dockerfile
FROM php:8.3-apache

WORKDIR /var/www/html

RUN apt-get update \
    && apt-get install -y --no-install-recommends \
        git \
        unzip \
        libzip-dev \
        libpng-dev \
        libonig-dev \
        libxml2-dev \
    && docker-php-ext-install \
        pdo_mysql \
        mbstring \
        zip \
        exif \
        pcntl \
        bcmath \
    && a2enmod rewrite headers \
    && rm -rf /var/lib/apt/lists/*

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

COPY docker/apache/000-default.conf /etc/apache2/sites-available/000-default.conf
COPY . .

RUN composer install --no-dev --optimize-autoloader --no-interaction \
    && chown -R www-data:www-data storage bootstrap/cache \
    && chmod -R ug+rwx storage bootstrap/cache

EXPOSE 80

CMD ["apache2-foreground"]
```

## 10. Template Apache Virtual Host

File:

```text
docker/apache/000-default.conf
```

Isi:

```apache
<VirtualHost *:80>
    ServerAdmin webmaster@localhost
    DocumentRoot /var/www/html/public

    <Directory /var/www/html/public>
        AllowOverride All
        Require all granted
        Options FollowSymLinks
    </Directory>

    ErrorLog ${APACHE_LOG_DIR}/error.log
    CustomLog ${APACHE_LOG_DIR}/access.log combined
</VirtualHost>
```

Alasan:

- Laravel harus diarahkan ke folder `public`.
- File `public/.htaccess` sudah tersedia dan membutuhkan `mod_rewrite`.

## 11. Template `docker-compose.yml`

```yaml
services:
  app:
    build:
      context: .
      dockerfile: Dockerfile
    container_name: runflow-app
    restart: unless-stopped
    ports:
      - "8000:80"
    env_file:
      - .env
    volumes:
      - ./storage:/var/www/html/storage
      - ./bootstrap/cache:/var/www/html/bootstrap/cache
    depends_on:
      mariadb:
        condition: service_healthy

  mariadb:
    image: mariadb:11
    container_name: runflow-mariadb
    restart: unless-stopped
    ports:
      - "3306:3306"
    environment:
      MARIADB_DATABASE: runflow
      MARIADB_USER: runflow
      MARIADB_PASSWORD: runflow_password
      MARIADB_ROOT_PASSWORD: root_password
    volumes:
      - mariadb-data:/var/lib/mysql
    healthcheck:
      test: ["CMD", "healthcheck.sh", "--connect", "--innodb_initialized"]
      interval: 10s
      timeout: 5s
      retries: 5

volumes:
  mariadb-data:
```

Catatan:

- Tidak ada service `node` karena aplikasi utama tidak perlu Vite dev server di container.
- Tidak ada service `queue` karena `QUEUE_CONNECTION=sync`.
- Tidak ada Redis karena `CACHE_STORE=file` dan `SESSION_DRIVER=file`.

## 12. Template `.dockerignore`

```gitignore
.git
.gitignore
node_modules
npm-debug.log
vendor
.env
.env.*
storage/logs/*.log
storage/framework/cache/*
storage/framework/sessions/*
storage/framework/views/*
```

Catatan:

- `vendor` di-ignore agar dependency di-install bersih di dalam image.
- `.env` tidak masuk image; runtime memakai `env_file`.

## 13. Langkah Setup Docker

### 13.1 Siapkan file environment

```bash
cp .env.example .env
```

Ubah database ke MariaDB:

```env
DB_CONNECTION=mariadb
DB_HOST=mariadb
DB_PORT=3306
DB_DATABASE=runflow
DB_USERNAME=runflow
DB_PASSWORD=runflow_password
```

Gunakan konfigurasi minimal tanpa service tambahan:

```env
SESSION_DRIVER=file
CACHE_STORE=file
QUEUE_CONNECTION=sync
```

### 13.2 Build dan start container

```bash
docker compose up -d --build
```

### 13.3 Generate app key

```bash
docker compose exec app php artisan key:generate
```

### 13.4 Jalankan migration

```bash
docker compose exec app php artisan migrate --force
```

### 13.5 Jalankan seeder jika butuh data demo

```bash
docker compose exec app php artisan db:seed --force
```

### 13.6 Buat storage link

```bash
docker compose exec app php artisan storage:link
```

### 13.7 Cache config untuk production

Untuk development, boleh dilewati.

```bash
docker compose exec app php artisan config:cache
docker compose exec app php artisan route:cache
docker compose exec app php artisan view:cache
```

### 13.8 Akses aplikasi

```text
http://localhost:8000
```

## 14. Default Akun Demo

Jika menjalankan seeder, akun demo yang tersedia:

```text
Client
Email    : bumn.client@gmail.com
Password : password123

EO
Email    : galang@ayamsayur.id
Password : password123
```

## 15. Checklist Fitur Setelah Deploy

### Auth

- [ ] Halaman login bisa dibuka
- [ ] Client bisa login
- [ ] EO bisa login
- [ ] Logout berhasil
- [ ] `/dashboard` mengarahkan sesuai role

### Client

- [ ] Client melihat dashboard
- [ ] Client melihat daftar event
- [ ] Client membuat event
- [ ] Client upload TOR
- [ ] Client melihat detail event
- [ ] Client melihat data peserta
- [ ] Client melihat progress event
- [ ] Client mengirim pesan
- [ ] Client membuka inbox pesan
- [ ] Client memakai AI chat jika `LLM_API_KEY` tersedia

### EO

- [ ] EO melihat dashboard
- [ ] EO melihat semua event
- [ ] EO memfilter event
- [ ] EO mengubah status event
- [ ] EO melihat detail event
- [ ] EO menambahkan progress
- [ ] EO mengubah progress
- [ ] EO membuka halaman data peserta
- [ ] EO upload CSV peserta
- [ ] EO membaca pesan
- [ ] EO membalas pesan
- [ ] EO melihat daftar user
- [ ] EO toggle status akun user

### Database

- [ ] Koneksi MariaDB berhasil
- [ ] Migration berhasil
- [ ] Seeder berhasil jika dibutuhkan
- [ ] Data event tersimpan
- [ ] Data peserta tersimpan
- [ ] Data pesan tersimpan

### File Upload

- [ ] Folder `storage` writable
- [ ] `storage:link` berhasil
- [ ] File TOR bisa di-upload
- [ ] File TOR bisa diakses dari aplikasi jika view menyediakan link

### AI

- [ ] `LLM_PROVIDER` benar
- [ ] `LLM_API_KEY` terisi
- [ ] Container punya akses internet keluar
- [ ] Endpoint chat tidak error

## 16. Catatan Konfigurasi Laravel untuk MariaDB

Pastikan `.env` memakai:

```env
DB_CONNECTION=mariadb
DB_HOST=mariadb
DB_PORT=3306
DB_DATABASE=runflow
DB_USERNAME=runflow
DB_PASSWORD=runflow_password
```

Laravel sudah memiliki konfigurasi `mariadb` di `config/database.php`, sehingga tidak perlu menambah driver database baru.

## 17. Catatan Operasional

### Permission

Folder berikut harus writable oleh user Apache (`www-data`):

```text
storage
bootstrap/cache
```

### Public Document Root

Apache wajib mengarah ke:

```text
/var/www/html/public
```

Jangan arahkan Apache ke root project karena akan mengekspos file sensitif seperti `.env`, `composer.json`, dan folder source.

### Queue

Versi Docker minimal memakai:

```env
QUEUE_CONNECTION=sync
```

Jika suatu saat fitur queue asynchronous ditambahkan, baru tambahkan service:

```text
queue-worker
```

Untuk saat ini tidak perlu.

### Cache dan Session

Versi Docker minimal memakai:

```env
CACHE_STORE=file
SESSION_DRIVER=file
```

Dengan ini tidak perlu Redis atau Memcached.

### Asset Build

Karena layout utama memakai Tailwind CDN, aplikasi dapat berjalan tanpa service Node.

Jika nanti semua view dipindahkan ke Vite asset pipeline, tambahkan proses build di Dockerfile:

```dockerfile
RUN npm ci && npm run build
```

Namun untuk kondisi proyek saat ini, service Node terpisah tidak diperlukan.

## 18. Rekomendasi Perbaikan Sebelum Production

- Blokir login untuk user dengan `status_akun=Nonaktif`.
- Tambahkan rate limit untuk endpoint AI chat.
- Tambahkan validasi ukuran dan format CSV yang lebih eksplisit.
- Tambahkan test untuk auth, role middleware, event creation, CSV upload, dan messaging.
- Pastikan `LLM_API_KEY` tidak pernah dikomit ke repository.
- Gunakan `APP_DEBUG=false` pada production.
- Gunakan HTTPS di reverse proxy atau hosting layer.

## 19. Definition of Done Docker

Docker setup dianggap selesai jika:

- `docker compose up -d --build` berhasil.
- Service `app` dan `mariadb` healthy/running.
- `php artisan migrate --force` berhasil di container.
- Halaman `http://localhost:8000/login` bisa dibuka.
- Login Client berhasil.
- Login EO berhasil.
- Client bisa membuat event.
- EO bisa mengubah status event.
- EO bisa upload CSV peserta.
- Pesan antar role berhasil.
- AI chat berhasil jika API key tersedia.