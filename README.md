# FlipPlay

FlipPlay adalah backend REST API untuk platform **manajemen konten media/streaming** (film, anime, dan sejenisnya). Proyek ini dibangun dengan **Laravel 12** dan menggunakan **JWT Authentication** (`php-open-source-saver/jwt-auth`) untuk autentikasi berbasis token.

Aplikasi ini menyediakan pengelolaan **kategori** (khusus admin), **media** (khusus creator), serta autentikasi pengguna dengan pembagian peran (*role*): `user`, `creator`, dan `admin`.

---

## Fitur

### Autentikasi & Otorisasi

| Fitur | Method | Endpoint | Akses | Keterangan |
|-------|--------|----------|-------|------------|
| Registrasi | `POST` | `/api/register` | Publik | Mendaftar akun baru dengan role `user` |
| Login | `POST` | `/api/login` | Publik | Mendapatkan access token (JWT) |
| Profil | `GET` | `/api/me` | Terautentikasi | Menampilkan data user yang sedang login |
| Refresh Token | `POST` | `/api/refresh` | Terautentikasi | Memperbarui access token |
| Logout | `POST` | `/api/logout` | Terautentikasi | Mengakhiri sesi dan menghapus token |

### Kategori

| Fitur | Method | Endpoint | Akses | Keterangan |
|-------|--------|----------|-------|------------|
| Lihat semua kategori | `GET` | `/api/category` | Publik | Daftar kategori (untuk filter/form) |
| Tambah kategori | `POST` | `/api/category` | `admin` | Membuat kategori baru |
| Update kategori | `PUT/PATCH` | `/api/category/{category}` | `admin` | Mengubah nama kategori |
| Hapus kategori | `DELETE` | `/api/category/{category}` | `admin` | Menghapus kategori |

### Media

| Fitur | Method | Endpoint | Akses | Keterangan |
|-------|--------|----------|-------|------------|
| Lihat semua media | `GET` | `/api/media` | Publik | Daftar seluruh media beserta kategorinya |
| Detail media | `GET` | `/api/media/{media}` | Publik | Menampilkan detail satu media |
| Tambah media | `POST` | `/api/media` | `creator` | Upload media baru (thumbnail + video) |
| Update media | `PUT/PATCH` | `/api/media/{media}` | `creator` | Mengubah data media |
| Hapus media | `DELETE` | `/api/media/{media}` | `creator` | Menghapus media beserta file tersimpannya |
| Pindah kategori | `PUT` | `/api/media/{media}/move` | `creator` | Memindahkan media ke kategori lain |

### Peran (Role) Pengguna

- **`user`** — pengguna umum hasil registrasi (dapat login, melihat profil, dan melihat konten publik).
- **`creator`** — dapat mengelola media (CRUD + pindah kategori).
- **`admin`** — dapat mengelola kategori.

Middleware `role` memberi respons `403 Forbidden` jika pengguna tidak memiliki peran yang diizinkan, dan `401` jika belum login.

---

## Teknologi

- PHP `^8.2`
- Laravel `^12.0`
- `php-open-source-saver/jwt-auth` `^2.10` (JWT)
- `laravel/sanctum` `^4.0`
- Database MySQL
- Vite + Tailwind CSS 4 (front-end asset)

---

## Instalasi

### Prasyarat

- PHP 8.2+ beserta ekstensi yang dibutuhkan Laravel
- Composer
- MySQL (atau database lain yang didukung Laravel)
- Node.js & npm (untuk aset front-end)

### Langkah

1. **Clone repository**

   ```bash
   git clone https://github.com/AhmadFahmy021/flipplay-backend.git
   cd fliplay-laravel
   ```

2. **Install dependensi PHP**

   ```bash
   composer install
   ```

3. **Install dependensi front-end**

   ```bash
   npm install
   ```

4. **Salin file environment dan generate APP key**

   ```bash
   copy .env.example .env
   php artisan key:generate
   ```

   *(Bisa juga menjalankan `composer setup` untuk menjalankan langkah 2–4 sekaligus.)*

---

## Konfigurasi

Edit file `.env` sesuai lingkungan Anda:

```env
APP_NAME=FlipPlay
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=fliplay_laravel
DB_USERNAME=root
DB_PASSWORD=
```

### Konfigurasi JWT

Tambahkan konfigurasi JWT dan generate secret:

```bash
php artisan jwt:secret
```

Ini menambahkan baris berikut ke `.env`:

```env
JWT_SECRET=<secret-anda>
JWT_ALGO=HS256
```

### Storage (untuk upload media)

Media dan thumbnail disimpan di disk `public`. Buat symbolic link storage agar file dapat diakses:

```bash
php artisan storage:link
```

### Database

Buat database `fliplay_laravel` terlebih dahulu, lalu jalankan migrasi dan seeder:

```bash
php artisan migrate --seed
```

Seeder akan membuat akun demo berikut:

| Role | Email | Password |
|------|-------|----------|
| `user` | `user@gmail.com` | `user1234` |
| `creator` | `creator@gmail.com` | `creator123` |
| `admin` | `admin@gmail.com` | `admin123` |

Dan kategori awal: **Anime**.

---

## Menjalankan Proyek

### Mode pengembangan

```bash
composer dev
```

Perintah ini menjalankan server Laravel (`php artisan serve`), queue listener, dan Vite dev server secara bersamaan.

### Atau jalankan manual

```bash
php artisan serve
```

API dapat diakses di `http://localhost:8000/api`.

### Build aset front-end (production)

```bash
npm run build
```

---

## Cara Penggunaan Fitur

Semua endpoint API mengembalikan **JSON**. Untuk endpoint terautentikasi, sertakan header:

```
Authorization: Bearer <access_token>
```

### 1. Registrasi

```bash
curl -X POST http://localhost:8000/api/register \
  -H "Content-Type: application/json" \
  -d '{
    "name": "Nama Saya",
    "username": "namasaya",
    "email": "saya@example.com",
    "password": "rahasia123"
  }'
```

Role otomatis diatur sebagai `user`.

### 2. Login

```bash
curl -X POST http://localhost:8000/api/login \
  -H "Content-Type: application/json" \
  -d '{
    "email": "creator@gmail.com",
    "password": "creator123"
  }'
```

Respons berisi `access_token`, `token_type`, dan `expires_in`.

### 3. Melihat konten publik

```bash
# Daftar semua media
curl http://localhost:8000/api/media

# Detail satu media
curl http://localhost:8000/api/media/1

# Daftar kategori
curl http://localhost:8000/api/category
```

### 4. Mengelola kategori (Admin)

```bash
# Tambah kategori
curl -X POST http://localhost:8000/api/category \
  -H "Authorization: Bearer <TOKEN_ADMIN>" \
  -H "Content-Type: application/json" \
  -d '{"name": "Action"}'

# Update kategori
curl -X PUT http://localhost:8000/api/category/1 \
  -H "Authorization: Bearer <TOKEN_ADMIN>" \
  -H "Content-Type: application/json" \
  -d '{"name": "Action & Adventure"}'

# Hapus kategori
curl -X DELETE http://localhost:8000/api/category/1 \
  -H "Authorization: Bearer <TOKEN_ADMIN>"
```

### 5. Mengelola media (Creator)

```bash
# Tambah media (multipart/form-data)
curl -X POST http://localhost:8000/api/media \
  -H "Authorization: Bearer <TOKEN_CREATOR>" \
  -F "title=Judul Media" \
  -F "description=Deskripsi media" \
  -F "thumbnail=@thumbnail.jpg" \
  -F "url=@video.mp4" \
  -F "status=upcoming" \
  -F "category_id=1"

# Update media
curl -X PUT http://localhost:8000/api/media/1 \
  -H "Authorization: Bearer <TOKEN_CREATOR>" \
  -F "title=Judul Baru"

# Pindah kategori
curl -X PUT http://localhost:8000/api/media/1/move \
  -H "Authorization: Bearer <TOKEN_CREATOR>" \
  -H "Content-Type: application/json" \
  -d '{"category_id": 2}'

# Hapus media
curl -X DELETE http://localhost:8000/api/media/1 \
  -H "Authorization: Bearer <TOKEN_CREATOR>"
```

Nilai `status` yang valid: `on going`, `finshed`, `upcoming`.

### 6. Profil & Token

```bash
# Lihat profil
curl http://localhost:8000/api/me \
  -H "Authorization: Bearer <TOKEN>"

# Refresh token
curl -X POST http://localhost:8000/api/refresh \
  -H "Authorization: Bearer <TOKEN>"

# Logout
curl -X POST http://localhost:8000/api/logout \
  -H "Authorization: Bearer <TOKEN>"
```

---

## Struktur Database

- **users** — `id`, `name`, `username`, `email`, `password`, `role`, timestamps
- **category** — `id`, `name`, timestamps
- **media** — `id`, `slug`, `title`, `description`, `url`, `thumbnail`, `status`, `category_id`, timestamps
- **news** — `id`, `title`, `content`, `slug`, `tag`, timestamps *(model & migrasi tersedia; controller belum diimplementasikan)*
- **comments** — `id`, `user_id`, `news_id`, `content`, timestamps *(model & migrasi tersedia; controller belum diimplementasikan)*

---

## Catatan

- `NewsController` dan `CommentController` masih berupa *stub* dan belum terdaftar di `routes/api.php`, sehingga fitur berita dan komentar belum tersedia melalui API.
- Endpoint `show` kategori (`GET /api/category/{category}`) tersedia di controller namun tidak diekspos di route.
