
# ArenaJuara

### Sistem Booking Lapangan Olahraga Multi-Cabang Berbasis Web (Laravel)

<div align="center">

[Kenapa ArenaJuara](#kenapa-arenajuara) • [Fitur](#fitur-per-modul) • [Arsitektur](#arsitektur) • [Instalasi](#menjalankan-secara-lokal) • [Dokumentasi](#dokumentasi-proyek)

![Laravel](https://img.shields.io/badge/Laravel-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-777BB4?style=for-the-badge&logo=php&logoColor=white)
![TailwindCSS](https://img.shields.io/badge/Tailwind_CSS-38B2AC?style=for-the-badge&logo=tailwind-css&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-4479A1?style=for-the-badge&logo=mysql&logoColor=white)
![Status](https://img.shields.io/badge/Status-Active_Development-2EA44F?style=for-the-badge)

</div>

> [!NOTE]
> Repository ini berisi source code aplikasi web Laravel **ArenaJuara** untuk mengelola pemesanan lapangan olahraga multi-cabang, dilengkapi dashboard statistik per cabang, pelunasan pembayaran, dan ekspor laporan ke Excel.

| 🏢 Manajemen Cabang | 🏟️ Kelola Lapangan | 📊 Dashboard & Laporan | 🗄️ Arsitektur |
| :---: | :---: | :---: | :---: |
| **CRUD Cabang** | **CRUD Lapangan** | **Filter Cabang & Excel** | **Laravel MVC + MySQL** |

---

## Daftar Isi

- [Kenapa ArenaJuara](#kenapa-arenajuara)
- [Fitur per Modul](#fitur-per-modul)
- [Arsitektur](#arsitektur)
- [Role & Akses](#role--akses)
- [Keamanan](#keamanan)
- [Tech Stack](#tech-stack)
- [Struktur Proyek](#struktur-proyek)
- [Menjalankan Secara Lokal](#menjalankan-secara-lokal)
- [Push Perubahan ke GitHub](#push-perubahan-ke-github)
- [Dokumentasi Proyek](#dokumentasi-proyek)

---

## Kenapa ArenaJuara?

Pengelolaan jadwal penyewaan lapangan olahraga di banyak cabang sering mengalami masalah seperti bentrok jadwal, pencatatan transaksi yang terpisah, serta proses rekap pendapatan yang masih dilakukan secara manual.

**ArenaJuara** hadir untuk menyatukan proses tersebut dalam satu aplikasi web.

Pelanggan dapat memilih cabang, menentukan lapangan dan jadwal, melakukan pembayaran, serta melihat bukti transaksi. Sementara itu, admin dapat mengelola data cabang dan lapangan, memantau statistik, memproses pelunasan, serta mengunduh laporan Excel berdasarkan cabang yang dipilih.

---

## Fitur per Modul

| Modul | Yang Bisa Dilakukan |
| :--- | :--- |
| 🏟️ **Booking & Pembayaran Pelanggan** | Memilih cabang, lapangan, jadwal booking, melakukan pembayaran, dan melihat struk transaksi. |
| 🏢 **Manajemen Cabang** | Menambah, melihat, mengubah, dan menghapus data cabang (`kelola-cabang`). |
| ⚽ **Manajemen Lapangan** | Menambah, mengedit, mengelola, dan menghapus data lapangan berdasarkan cabang. |
| 📈 **Dashboard Admin Multi-Cabang** | Memfilter statistik pendapatan, transaksi, dan jadwal berdasarkan cabang atau seluruh cabang. |
| 🧾 **Pelunasan & Struk Lunas** | Memproses pelunasan tagihan booking dan menampilkan bukti pelunasan. |
| 📑 **Laporan Excel per Cabang** | Menghasilkan dan mengunduh laporan booking serta pendapatan dalam format Excel berdasarkan cabang. |

---

## Arsitektur

### 1. Arsitektur Sistem

```mermaid
flowchart TD
    A["👤 Client Browser<br/>(Pelanggan & Admin)"]
    B["🌐 Web Server<br/>(Apache / XAMPP / Laravel Serve)"]
    C["⚙️ Application Server<br/>(Laravel MVC, Blade & Tailwind CSS)"]
    D[("🗄️ MySQL Database")]
    E[("📁 Local Storage & Public Assets")]

    A -->|HTTP Request| B
    B --> C
    C <-->|Eloquent ORM| D
    C <-->|File & Assets| E
```

### 2. Alur Booking, Pelunasan & Laporan Multi-Cabang

```mermaid
sequenceDiagram
    actor Pelanggan
    participant Web as Laravel App (ArenaJuara)
    participant DB as MySQL Database
    actor Admin

    Pelanggan->>Web: Pilih cabang, lapangan & jadwal
    Web->>DB: Cek ketersediaan & simpan booking
    Web-->>Pelanggan: Tampilkan pembayaran & struk

    Admin->>Web: Login & pilih filter cabang
    Web->>DB: Ambil statistik, jadwal & transaksi
    DB-->>Web: Data sesuai filter cabang

    Admin->>Web: Konfirmasi pelunasan
    Web->>DB: Perbarui status pembayaran
    Web-->>Admin: Tampilkan struk lunas & laporan Excel
```

### 3. Siklus Status Booking & Pembayaran

```mermaid
stateDiagram-v2
    [*] --> MenungguPembayaran: Pelanggan membuat booking
    MenungguPembayaran --> Lunas: Pembayaran dikonfirmasi
    MenungguPembayaran --> Dibatalkan: Booking dibatalkan
    Lunas --> Selesai: Sesi penggunaan lapangan selesai
    Selesai --> [*]
    Dibatalkan --> [*]
```

> [!IMPORTANT]
> Filter cabang pada Dashboard Admin dan Laporan Excel membantu memisahkan rekap pendapatan serta jadwal antar-cabang agar tidak tercampur.

---

## Role & Akses

| Fitur / Hak Akses | Pelanggan | Admin / Pengelola |
| :--- | :---: | :---: |
| Memilih cabang dan lapangan | ✅ | ✅ |
| Membuat booking | ✅ | ✅ |
| Melihat pembayaran dan struk booking | ✅ | ✅ |
| Login panel admin | ❌ | ✅ |
| Filter dashboard per cabang | ❌ | ✅ |
| CRUD data cabang dan lapangan | ❌ | ✅ |
| Memproses pelunasan | ❌ | ✅ |
| Mencetak struk lunas | ❌ | ✅ |
| Ekspor laporan Excel per cabang | ❌ | ✅ |

---

## Keamanan

- **Proteksi CSRF:** Form booking, pembayaran, pelunasan, dan CRUD dilindungi token CSRF Laravel (`@csrf`).
- **Autentikasi dan Pembatasan Akses:** Halaman administrasi dan pengelolaan data dilindungi mekanisme autentikasi.
- **Pencegahan SQL Injection dan XSS:** Menggunakan Eloquent ORM / Query Builder dan escaping otomatis pada Blade.
- **Konfigurasi Sensitif:** Kredensial database disimpan dalam file `.env`.
- **Git Ignore:** File environment dan binary lokal seperti `ngrok.exe` dikecualikan dari repository.

---

## Tech Stack

| Layer | Teknologi |
| :--- | :--- |
| Frontend | HTML5, Blade Template, Tailwind CSS, JavaScript, Vite |
| Backend | PHP 8.x, Laravel Framework |
| Database | MySQL |
| Reporting | Ekspor Laporan Excel per Cabang |
| Local Environment | Windows, XAMPP, VS Code, Git |

---

## Struktur Proyek

```text
booking-lapangan/
│
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   └── Middleware/
│   │
│   └── Models/
│
├── database/
│   ├── migrations/
│   └── seeders/
│
├── public/
│
├── resources/
│   └── views/
│       ├── admin/
│       └── booking/
│
├── routes/
│   └── web.php
│
└── .gitignore
```

---

## Menjalankan Secara Lokal

### Persyaratan

- PHP >= 8.1
- Composer
- Node.js dan NPM
- MySQL (XAMPP)
- Git

### 1. Clone Repository

```bash
git clone https://github.com/hadiwijoyodanu-oss/Sistem-Booking-Lapangan.git

cd Sistem-Booking-Lapangan
```

### 2. Install Dependensi

```bash
composer install

npm install

npm run build
```

### 3. Konfigurasi Environment

```bash
cp .env.example .env

php artisan key:generate
```

### 4. Konfigurasi Database

Sesuaikan file `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=nama_database_kamu
DB_USERNAME=root
DB_PASSWORD=
```

### 5. Migrasi Database

```bash
php artisan migrate --seed
```

### 6. Jalankan Aplikasi

```bash
php artisan serve
```

Buka browser:

```text
http://127.0.0.1:8000
```

> [!TIP]
> Pastikan Apache dan MySQL di XAMPP sudah aktif.

> [!WARNING]
> Jangan mengunggah file `.env` atau binary lokal seperti `ngrok.exe` ke repository publik.

---

## Push Perubahan ke GitHub

```powershell
git pull origin main

git add .

git commit -m "Update fitur multi-cabang, dashboard admin, dan laporan ArenaJuara"

git push origin main
```

---

## Dokumentasi Proyek

Dokumentasi proyek mencakup:

- Source code aplikasi Laravel.
- Dokumen perancangan sistem.
- Diagram UML dan aset pendukung.

---

<div align="center">

### ArenaJuara

**Main Nyaman, Booking Gampang!**

Dibangun untuk mempermudah pengelolaan pemesanan lapangan olahraga dalam satu sistem terintegrasi.

</div>
