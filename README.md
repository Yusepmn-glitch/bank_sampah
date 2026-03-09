# 🏦 Proyek Bank Sampah Desa - Terintegrasi

Proyek ini adalah pengembangan aplikasi Bank Sampah Desa menggunakan **Laravel 10** sebagai Backend Framework, **Blade** sebagai Template Engine, dan **Bootstrap 5** untuk tampilan UI.

Aplikasi ini mendukung operasional via Web (Browser) dan juga menyediakan REST API dengan autentikasi JWT untuk pengujian atau pengembangan mobile di masa depan.

## 📁 Struktur Proyek Utama
- `app/Http/Controllers/`: Logika utama untuk Auth dan CRUD Setoran (Web & API).
- `app/Models/`: Model `User` dan `SetoranSampah`.
- `resources/views/`: Template tampilan UI menggunakan Blade & Bootstrap.
- `routes/web.php`: Rute untuk akses via browser.
- `routes/api.php`: Rute untuk akses via REST API (dengan JWT).

## 🚀 Langkah-langkah Persiapan (Debian 11 / Lokal)

### 1. Instalasi Dependency
Buka terminal di folder `bank_sampah_project` dan jalankan:
```bash
composer install
```

### 2. Konfigurasi Environment
Salin file `.env.example` menjadi `.env` dan sesuaikan pengaturan database:
```bash
cp .env.example .env
```
Edit `.env`:
```env
DB_DATABASE=bank_sampah
DB_USERNAME=yusep
DB_PASSWORD=yusep123
```

### 3. Setup Laravel & JWT
Jalankan perintah berikut untuk mengaktifkan fitur keamanan:
```bash
php artisan key:generate
php artisan jwt:secret
```

### 4. Migrasi Database
Pastikan database `bank_sampah` sudah ada di MariaDB/MySQL, lalu jalankan:
```bash
php artisan migrate
```

### 5. Seeding Data (Opsional)
Untuk membuat akun Admin default, jalankan:
```bash
php artisan db:seed
```
**Akun Default:**
- **Admin**: `admin@banksampah.com` / `admin123`
- **Warga**: `yusep@gmail.com` / `yusep123`

### 6. Jalankan Aplikasi
Sekarang, jalankan server Laravel:
```bash
php artisan serve
```
Buka browser dan akses: **`http://localhost:8000/login`**

**Opsi B: Apache (Debian 11)**
Pastikan `DocumentRoot` Apache mengarah ke folder `public/` agar semua aset dan routing terbaca dengan benar.

## 📡 REST API (JWT)
Jika ingin mencoba API via Postman:
- **Registration**: `POST /api/register`
- **Login**: `POST /api/login` (Mendapatkan Token)
- **Read Setoran**: `GET /api/setoran` (Header: `Authorization: Bearer <TOKEN>`)

## 🛠️ Fitur Terpasang
- **Register & Login**: Sistem masuk yang aman.
- **Dashboard**: Melihat riwayat setoran dalam tabel modern.
- **Tambah Setoran**: Form input data setoran sampah.
- **Hapus Data**: Menghapus riwayat yang salah.
- **Middleware JWT**: Melindungi API dari akses tanpa izin.
