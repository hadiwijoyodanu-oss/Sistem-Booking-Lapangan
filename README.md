<div align="center">

![ArenaJuara Banner](./docs/images/banner-arenajuara.png)

# ArenaJuara

### Sistem Booking Lapangan Olahraga Multi-Cabang Berbasis Web

**Main Nyaman, Booking Gampang!**

ArenaJuara adalah platform pemesanan lapangan olahraga berbasis web yang membantu pelanggan memilih cabang dan lapangan, menentukan jadwal, serta melakukan pembayaran uang muka secara online. Admin juga dapat mengelola data operasional dan memantau laporan transaksi melalui satu sistem.

<br>

![Laravel](https://img.shields.io/badge/Laravel-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-777BB4?style=for-the-badge&logo=php&logoColor=white)
![TailwindCSS](https://img.shields.io/badge/Tailwind_CSS-38B2AC?style=for-the-badge&logo=tailwind-css&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-4479A1?style=for-the-badge&logo=mysql&logoColor=white)

</div>

---

## 📌 Tentang ArenaJuara

ArenaJuara merupakan aplikasi booking lapangan olahraga berbasis web yang dirancang untuk mempermudah proses pemesanan dan pengelolaan lapangan olahraga dari berbagai cabang.

Aplikasi ini memiliki dua jenis pengguna, yaitu pelanggan dan admin.

Pelanggan dapat melihat daftar lapangan, memilih cabang, menentukan jadwal, mengisi formulir booking, serta melakukan pembayaran uang muka (DP).

Sementara itu, admin dapat mengelola data cabang dan lapangan, memantau transaksi, melihat pemasukan berdasarkan cabang, memproses pelunasan, serta mengunduh laporan keuangan dalam format Excel.

## ✨ Fitur Utama

| Fitur | Keterangan |
| :--- | :--- |
| 🏟️ Booking Lapangan | Pemesanan lapangan secara online |
| 🏢 Multi-Cabang | Pengelolaan lapangan berdasarkan cabang |
| 📅 Jadwal Booking | Melihat dan memilih jadwal lapangan |
| 💳 Pembayaran DP | Pembayaran uang muka booking |
| 🧾 Struk Transaksi | Menampilkan bukti transaksi pelanggan |
| 📊 Dashboard Admin | Memantau aktivitas dan pendapatan |
| ⚽ Kelola Lapangan | Tambah, edit, dan hapus lapangan |
| 🏢 Kelola Cabang | Mengelola data cabang olahraga |
| 📈 Laporan Keuangan | Melihat pemasukan berdasarkan cabang |
| 📑 Export Excel | Mengunduh laporan transaksi |

---

## 📑 Daftar Isi

- [Tentang ArenaJuara](#-tentang-arenajuara)
- [Fitur Utama](#-fitur-utama)
- [Arsitektur Sistem](#-arsitektur-sistem)
- [Alur Sistem](#-alur-sistem)
- [Tampilan Aplikasi](#-tampilan-aplikasi)
- [Role dan Hak Akses](#-role-dan-hak-akses)
- [Anggota Kelompok](#-anggota-kelompok)
- [Keamanan Sistem](#-keamanan-sistem)
- [Tech Stack](#-tech-stack)
- [Struktur Proyek](#-struktur-proyek)
- [Instalasi Lokal](#-instalasi-lokal)
- [Push ke GitHub](#-push-ke-github)
- [Dokumentasi](#-dokumentasi)

---

## 🏗️ Arsitektur Sistem

ArenaJuara menggunakan arsitektur Monolithic MVC dengan Laravel sebagai framework utama dan MySQL sebagai database.

### Diagram Arsitektur

```mermaid
flowchart TD
    A["👤 Pengguna"] --> B["🌐 ArenaJuara Web"]
    
    B --> C["Pelanggan"]
    B --> D["Admin"]
    
    C --> E["Pilih Cabang dan Lapangan"]
    E --> F["Booking Jadwal"]
    F --> G["Pembayaran DP"]
    G --> H["Struk Booking"]
    
    D --> I["Dashboard Admin"]
    I --> J["Kelola Cabang dan Lapangan"]
    I --> K["Data Transaksi"]
    I --> L["Laporan Keuangan"]
    
    H --> M[("MySQL Database")]
    J --> M
    K --> M
    L --> M
    
    B --> N["Laravel MVC"]
    N --> M
```

### Teknologi Arsitektur

| Komponen | Teknologi |
| :--- | :--- |
| Client | Web Browser |
| Backend | Laravel Framework |
| Frontend | Blade, Tailwind CSS, JavaScript |
| Database | MySQL |
| ORM | Eloquent |
| Web Server | Apache / Laravel Development Server |
| Reporting | Excel Export |

### Diagram Alur Booking

```mermaid
sequenceDiagram
    actor Pelanggan
    participant Web as ArenaJuara
    participant DB as MySQL

    Pelanggan->>Web: Membuka website
    Web-->>Pelanggan: Menampilkan daftar lapangan
    Pelanggan->>Web: Memilih cabang dan lapangan
    Pelanggan->>Web: Mengisi formulir booking
    Web->>DB: Memeriksa dan menyimpan booking
    DB-->>Web: Data booking tersimpan
    Web-->>Pelanggan: Menampilkan pembayaran DP
    Pelanggan->>Web: Melakukan pembayaran
    Web-->>Pelanggan: Menampilkan struk booking
```

---

## 🖥️ Tampilan Aplikasi

ArenaJuara memiliki dua bagian utama, yaitu halaman pelanggan dan dashboard admin.

### 👤 A. Tampilan Pelanggan

#### 1. Halaman Utama

Halaman utama merupakan tampilan awal website ArenaJuara. Terdapat informasi aplikasi serta tombol **Lihat Lapangan** dan **Booking Sekarang** untuk memudahkan pelanggan memulai pemesanan.

<div align="center">
<img src="docs/images/pelanggan-home.png" width="100%" alt="Halaman Utama Pelanggan">
<p><i>Gambar 1. Halaman Utama ArenaJuara</i></p>
</div>

#### 2. Daftar Lapangan

Menampilkan daftar lapangan berdasarkan cabang, jenis olahraga, harga sewa, lokasi, dan status ketersediaan. Pelanggan dapat memilih lapangan yang sesuai dengan kebutuhan.

<div align="center">
<img src="docs/images/pelanggan-lapangan.png" width="100%" alt="Daftar Lapangan">
<p><i>Gambar 2. Halaman Daftar Lapangan</i></p>
</div>

#### 3. Formulir Booking dan Pembayaran

Pelanggan mengisi data diri, memilih jadwal pemesanan, dan melanjutkan proses pembayaran uang muka (DP). Setelah proses booking, pelanggan dapat melihat bukti transaksi.

<div align="center">
<img src="docs/images/pelanggan-booking.png" width="100%" alt="Formulir Booking">
<p><i>Gambar 3. Formulir Booking dan Pembayaran</i></p>
</div>

---

### 🔐 B. Tampilan Admin

#### 1. Dashboard Admin

Dashboard admin digunakan untuk memantau aktivitas ArenaJuara, meliputi pendapatan, aktivitas booking, total transaksi, serta informasi pemasukan berdasarkan cabang yang dipilih.

<div align="center">
<img src="docs/images/admin-dashboard.png" width="100%" alt="Dashboard Admin">
<p><i>Gambar 4. Dashboard Admin</i></p>
</div>

#### 2. Data Transaksi

Halaman ini menampilkan data transaksi pelanggan, total tagihan, status pembayaran, serta tindakan untuk menampilkan informasi pembayaran dan melihat struk transaksi.

<div align="center">
<img src="docs/images/admin-transaksi.png" width="100%" alt="Data Transaksi">
<p><i>Gambar 5. Data Transaksi</i></p>
</div>

#### 3. Kelola Lapangan

Admin dapat mengelola informasi lapangan, melakukan edit data lapangan, menambahkan lapangan baru, serta mengelola data cabang olahraga.

<div align="center">
<img src="docs/images/admin-kelola-lapangan.png" width="100%" alt="Kelola Lapangan">
<p><i>Gambar 6. Kelola Lapangan</i></p>
</div>

---

## 👥 Role dan Hak Akses

ArenaJuara memiliki dua jenis pengguna dengan hak akses yang berbeda.

| Fitur | Pelanggan | Admin |
| :--- | :---: | :---: |
| Melihat daftar lapangan | ✅ | ✅ |
| Memilih cabang dan lapangan | ✅ | ✅ |
| Melakukan booking | ✅ | - |
| Melakukan pembayaran DP | ✅ | - |
| Melihat struk booking | ✅ | ✅ |
| Mengakses dashboard admin | ❌ | ✅ |
| Mengelola data cabang | ❌ | ✅ |
| Mengelola data lapangan | ❌ | ✅ |
| Melihat data transaksi | ❌ | ✅ |
| Memproses pelunasan | ❌ | ✅ |
| Melihat laporan keuangan | ❌ | ✅ |
| Export laporan Excel | ❌ | ✅ |

---

## 👥 Anggota Kelompok

Proyek ArenaJuara dikembangkan secara berkelompok oleh tiga anggota. Pembagian tanggung jawab dilakukan agar proses perancangan, pengembangan, dan dokumentasi aplikasi berjalan terarah.

| No. | Nama Anggota | NPM | Job Description |
| :---: | :--- | :---: | :--- |
| 1 | Tiara Aulia Maharani | 202343501645 | **Frontend Developer** — Mengembangkan tampilan halaman pelanggan dan dashboard admin, mengatur komponen antarmuka menggunakan Blade dan Tailwind CSS, serta memastikan tampilan website mudah digunakan. |
| 2 | Nama Anggota 2 *(isi nama)* | NPM *(isi NPM)* | **Backend Developer** — Mengembangkan logika aplikasi menggunakan Laravel, mengelola database MySQL, serta menangani fitur booking, transaksi, autentikasi, dan pengelolaan data. |
| 3 | Nama Anggota 3 *(isi nama)* | NPM *(isi NPM)* | **UI/UX Designer & Quality Assurance** — Membantu merancang alur dan tampilan antarmuka, melakukan pengujian fitur, memeriksa kesesuaian fungsi aplikasi, serta menyusun dokumentasi proyek. |

> **Catatan:** Nama dan NPM anggota kedua serta ketiga belum diberikan, jadi bagian tersebut disediakan sebagai placeholder. Silakan ganti dengan data anggota kelompok yang sebenarnya. Pembagian job description dapat disesuaikan dengan kontribusi masing-masing anggota.

---

## 🔒 Keamanan Sistem

Beberapa mekanisme keamanan yang digunakan dalam pengembangan aplikasi:

1. **CSRF Protection** – Menggunakan token `@csrf` pada formulir untuk membantu mencegah serangan Cross-Site Request Forgery.
2. **Autentikasi** – Membatasi akses halaman administrasi melalui proses login.
3. **SQL Injection Prevention** – Menggunakan Eloquent ORM dan Query Builder Laravel.
4. **XSS Protection** – Menggunakan escaping otomatis pada Blade Template.
5. **Environment Configuration** – Menyimpan konfigurasi database dan informasi sensitif di file `.env`.

---

## 🛠️ Tech Stack

Teknologi yang digunakan dalam pengembangan ArenaJuara:

| Layer | Teknologi |
| :--- | :--- |
| Frontend | HTML5, Blade Template, Tailwind CSS, JavaScript |
| Backend | PHP 8.x, Laravel |
| Database | MySQL |
| ORM | Eloquent ORM |
| Build Tool | Vite, NPM |
| Reporting | Excel Export |
| Development Tools | VS Code, XAMPP, Composer |
| Version Control | Git & GitHub |

---

## 📁 Struktur Proyek

Struktur direktori utama aplikasi ArenaJuara:

```text
Sistem-Booking-Lapangan/
│
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   └── Middleware/
│   │
│   └── Models/
│
├── bootstrap/
├── config/
│
├── database/
│   ├── migrations/
│   └── seeders/
│
├── public/
│   ├── images/
│   └── storage/
│
├── resources/
│   ├── css/
│   ├── js/
│   └── views/
│       ├── admin/
│       └── booking/
│
├── routes/
│   └── web.php
│
├── storage/
├── tests/
├── .env.example
├── .gitignore
├── artisan
├── composer.json
├── package.json
└── README.md
```

---

## 🚀 Instalasi Lokal

Ikuti langkah berikut untuk menjalankan ArenaJuara di komputer lokal.

### 1. Persyaratan

Pastikan sudah menginstal:

- PHP minimal 8.1 (sesuaikan dengan versi Laravel proyek).
- Composer.
- Node.js dan NPM.
- MySQL melalui XAMPP.
- Git.

### 2. Clone Repository

```bash
git clone https://github.com/hadiwijoyodanu-oss/Sistem-Booking-Lapangan.git

cd Sistem-Booking-Lapangan
```

### 3. Install Dependencies

```bash
composer install

npm install
```

### 4. Konfigurasi Environment

Salin file `.env.example` menjadi `.env`.

```bash
cp .env.example .env
```

Kemudian buat application key:

```bash
php artisan key:generate
```

### 5. Konfigurasi Database

Buka file `.env`, lalu sesuaikan konfigurasi database MySQL.

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=nama_database_kamu
DB_USERNAME=root
DB_PASSWORD=
```

Buat database dengan nama yang sama melalui phpMyAdmin.

### 6. Migrasi Database

Jalankan perintah:

```bash
php artisan migrate --seed
```

Gunakan `--seed` apabila seeder proyek sudah tersedia dan memang diperlukan.

### 7. Build Frontend

```bash
npm run build
```

### 8. Jalankan Aplikasi

```bash
php artisan serve
```

Aplikasi dapat dibuka melalui browser:

```text
http://127.0.0.1:8000
```

**Catatan:** Pastikan Apache dan MySQL pada XAMPP sudah aktif sebelum menjalankan aplikasi.

---

## 📤 Push Perubahan ke GitHub

Gunakan perintah berikut untuk memperbarui repository:

```bash
git pull origin main

git add .

git commit -m "Update dokumentasi ArenaJuara"

git push origin main
```

---

## 📚 Dokumentasi

Dokumentasi proyek ArenaJuara mencakup:

- [x] Source code aplikasi Laravel.
- [x] Dokumentasi tampilan pelanggan.
- [x] Dokumentasi dashboard admin.
- [x] Diagram arsitektur sistem.
- [x] Dokumentasi fitur booking.
- [x] Dokumentasi pembayaran DP.
- [x] Manajemen cabang dan lapangan.
- [x] Pengelolaan transaksi.
- [x] Laporan keuangan dan ekspor Excel.

---

<div align="center">

## 🏟️ ArenaJuara

**Main Nyaman, Booking Gampang!**

Dikembangkan untuk mempermudah pengelolaan dan pemesanan lapangan olahraga dalam satu platform.

<br>

⭐ Terima kasih telah mengunjungi repository ArenaJuara!

</div>
