# KasaLog 🚢

**KasaLog** adalah sebuah platform Sistem Manajemen Logistik dan Kargo maritim berbasis web. Aplikasi ini dirancang khusus untuk memfasilitasi, memantau, dan mengelola alur pengiriman barang (khususnya jalur laut) dari pihak _Supplier_ kepada _Konsumen_.

KasaLog mengintegrasikan berbagai pilar operasional pengiriman secara terpusat, antara lain:

- **Manajemen Entitas**: Mengelola data _Supplier_, _Konsumen_, _Operator_ lapangan, serta titik-titik _Pelabuhan_ (asal, transit, dan tujuan).
- **Manajemen Pesanan & Rute (Order & Routing)**: Menangani pencatatan detail muatan (seperti dimensi, berat, hingga kebutuhan khusus seperti kemasan es/pendingin) serta mendefinisikan rute laut secara terstruktur.
- **Tracking & Status Real-Time**: Memberikan kemampuan bagi _Operator_ untuk memperbarui status pengiriman secara langsung di setiap titik lokasi pelabuhan, sehingga riwayat perjalanan barang dapat dipantau secara transparan.
- **Sistem Role/Hak Akses**: Mendukung operasional multi-pengguna dengan antarmuka dan batasan akses yang disesuaikan untuk masing-masing peran (seperti Staff/Admin, Supplier, dan Operator).

---

## 🛠️ Persyaratan Sistem

Pastikan sistem Anda telah menginstal beberapa perangkat lunak berikut sebelum menjalankan aplikasi:

- **PHP** >= 8.5
- **Composer** (untuk dependensi PHP)
- **Node.js** & **NPM** (untuk dependensi Frontend)
- **MySQL** / MariaDB (sebagai _Database_)

---

## 🚀 Cara Instalasi

Ikuti langkah-langkah di bawah ini untuk menjalankan KasaLog di lingkungan lokal Anda:

### 1. Clone Repositori

Lakukan _clone_ repositori ke mesin lokal Anda:

```bash
git clone https://github.com/musukodev/kasalog.git
cd kasalog
```

### 2. Instal Dependensi Backend (PHP)

Instal paket-paket Laravel yang dibutuhkan menggunakan Composer:

```bash
composer install
```

### 3. Instal Dependensi Frontend (JavaScript/CSS)

Instal _package_ NodeJS (disarankan dengan flag `--ignore-scripts` untuk menghindari error tak terduga jika ada script OS spesifik):

```bash
npm install --ignore-scripts
```

### 4. Pengaturan Lingkungan (Environment)

Salin file konfigurasi bawaan `.env.example` menjadi `.env`:

```bash
cp .env.example .env
```

Setelah itu, **buka file `.env`** dan sesuaikan konfigurasi _database_ Anda:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=kasalog_db  # Ganti dengan nama database Anda
DB_USERNAME=root        # Ganti dengan username database Anda
DB_PASSWORD=            # Ganti dengan password database Anda
```

_(Catatan: Pastikan Anda telah membuat database kosong di MySQL dengan nama yang sesuai sebelum lanjut ke langkah berikutnya)._

### 5. Generate Application Key

Buat _key_ unik untuk keamanan aplikasi Laravel Anda:

```bash
php artisan key:generate
```

### 6. Migrasi & Seeding Database

Jalankan migrasi untuk membentuk struktur tabel beserta _seeder_ untuk mengisi data _dummy_ awal (seperti akun _Superadmin_, Pelabuhan, Operator, dsb):

```bash
php artisan migrate --seed
```

### 7. Build Aset Frontend

Lakukan kompilasi aset (Tailwind CSS & JavaScript):

```bash
npm run build
```

_(Atau gunakan `npm run dev` jika Anda ingin melakukan modifikasi secara langsung / hot-reload)._

### 8. Jalankan Server Lokal

Nyalakan _development server_ bawaan Laravel:

```bash
php artisan serve
```

🎉 **Aplikasi siap digunakan!** Buka browser Anda dan akses `http://localhost:8000`.

---

## 🔑 Akses Login Default (Dummy Data)

Setelah melakukan _seeding_, Anda dapat login menggunakan beberapa akun _default_ berdasarkan _role_ berikut:

- **Superadmin / Staff**
    - Email: `staff@kasalog.id`
    - Password: `password`

- **Supplier**
    - Email: `supplier1@kasalog.id` (Tersedia hingga `supplier10@kasalog.id`)
    - Password: `password`

- **Operator (Driver / Kurir)**
    - Email: `operator.p1_1@kasalog.id` (Format: `operator.p{idPelabuhan}_{no}@kasalog.id`)
    - Password: `password`

---
