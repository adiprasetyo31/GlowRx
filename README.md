# GlowRx — Sistem Manajemen & Rekomendasi Produk Skincare

GlowRx adalah aplikasi web berbasis PHP untuk mengelola produk skincare, memantau penjualan, dan memberikan rekomendasi produk berbasis AI menggunakan Groq LLM.

---

## Fitur Utama

- **Dashboard** — Statistik ringkasan: pengguna aktif, produk terlaris, total produk, dan rating kepuasan.
- **Analitik** — Visualisasi distribusi jenis kelamin, tipe kulit, masalah kulit, dan bahan utama produk menggunakan Chart.js.
- **Manajemen Produk** — Daftar produk, halaman detail, dan manajemen stok.
- **Rekomendasi AI** — Form rekomendasi produk bertenaga Groq LLM berdasarkan tipe kulit, bahan, dan masalah kulit.
- **Chatbot AI** — Chatbot AJAX real-time menggunakan Groq untuk menjawab pertanyaan seputar produk, penjualan, dan pengguna.
- **Laporan Keuangan** — Grafik pemasukan dan pengeluaran dengan filter bulan dan tahun.
- **Autentikasi** — Login dengan kode unik pengguna.

---

## Tech Stack

| Layer | Teknologi |
|---|---|
| Backend | PHP 7.2.5+ / 8.0+ |
| Database | MySQL / MariaDB (XAMPP) |
| Frontend | HTML, CSS, jQuery, Chart.js |
| AI / LLM | [Groq API](https://groq.com) — model `mixtral-8x7b-32768` |
| PHP LLM Client | [lucianotonet/groq-php](https://github.com/lucianotonet/groq-php) |
| JS Dependencies | LangChain.js, jQuery, Boxicons |

---

## Prasyarat

- [XAMPP](https://www.apachefriends.org/) (PHP + Apache + MySQL)
- [Composer](https://getcomposer.org/)
- Akun [Groq](https://console.groq.com/) untuk mendapatkan API key

---

## Instalasi

### 1. Clone Repository

```bash
git clone https://github.com/username/GlowRx.git
cd GlowRx
```

### 2. Install PHP Dependencies

```bash
composer install
```

### 3. Setup Database

1. Buka phpMyAdmin di `http://localhost/phpmyadmin`
2. Buat database baru bernama `expo`
3. Import file `expo.sql`:
   - Klik database `expo` → tab **Import** → pilih `expo.sql` → klik **Go**

### 4. Konfigurasi Koneksi Database

Pastikan konfigurasi di `php/koneksi.php` dan `llm/koneksi.php` sesuai dengan environment Anda:

```php
$host = 'localhost';
$user = 'root';
$pass = '';       // Isi password MySQL jika ada
$db   = 'expo';
```

### 5. Konfigurasi API Key Groq

Salin file konfigurasi contoh:

```bash
cp php/config.example.php php/config.php
```

Kemudian buka `php/config.php` dan isi dengan API key Groq Anda:

```php
define('GROQ_API_KEY', 'gsk_xxxxxxxxxxxxxxxxxxxxxxxx');
```

> Dapatkan API key gratis di [https://console.groq.com/keys](https://console.groq.com/keys)

### 6. Jalankan Aplikasi

Pastikan Apache dan MySQL sudah berjalan di XAMPP, lalu buka:

```
http://localhost/GlowRx/
```

---

## Struktur Proyek

```
GlowRx/
├── index.php                  # Halaman login
├── composer.json              # Dependensi PHP
├── expo.sql                   # Skema & data awal database
│
├── css/
│   ├── index.css              # Styling halaman login
│   └── style.css              # Styling dashboard
│
├── js/
│   └── analytic.js            # Logika chart halaman analitik
│
├── img/                       # Gambar produk & UI
│
├── llm/
│   ├── groq_api_setup.py      # Inisialisasi klien Groq (Python)
│   └── koneksi.php            # Koneksi database (duplikat)
│
├── php/
│   ├── config.php             # API key (TIDAK ditrack git — buat dari config.example.php)
│   ├── config.example.php     # Template konfigurasi
│   ├── koneksi.php            # Koneksi database
│   ├── homepage.php           # Dashboard utama
│   ├── analytic.php           # Halaman analitik
│   ├── produk.php             # Daftar produk
│   ├── produk_detail.php      # Detail produk
│   ├── report.php             # Laporan keuangan
│   ├── rekomendasi.php        # Form rekomendasi AI
│   ├── eksekusiRekomendasi.php# Proses rekomendasi via Groq API
│   ├── hasil.php              # Tampilan hasil rekomendasi
│   ├── ai.php                 # Antarmuka chatbot
│   ├── response.php           # Handler respons chatbot via Groq API
│   ├── get_analytic.php       # API endpoint data analitik
│   ├── get_data.php           # API endpoint data penjualan
│   ├── get_penjualan_data.php # API endpoint detail penjualan
│   ├── get_report_data.php    # API endpoint laporan keuangan
│   └── update_rating.php      # Update rating produk
│
└── vendor/                    # Dependensi Composer (tidak ditrack git)
```

---

## Variabel Konfigurasi

| File | Variabel | Keterangan |
|---|---|---|
| `php/config.php` | `GROQ_API_KEY` | API key dari Groq Console |
| `php/koneksi.php` | `$host`, `$user`, `$pass`, `$db` | Koneksi MySQL |

---

## Penggunaan Fitur AI (Python)

Untuk menjalankan `llm/groq_api_setup.py`, set environment variable terlebih dahulu:

```bash
# Linux / macOS
export GROQ_API_KEY="gsk_xxxxxxxxxxxxxxxxxxxxxxxx"
python llm/groq_api_setup.py

# Windows PowerShell
$env:GROQ_API_KEY="gsk_xxxxxxxxxxxxxxxxxxxxxxxx"
python llm/groq_api_setup.py
```

---

## Catatan Keamanan

- File `php/config.php` sudah ditambahkan ke `.gitignore` dan **tidak akan ikut ter-push** ke repository.
- Jangan pernah menaruh API key langsung di dalam kode sumber.
- Pastikan untuk merevoke API key lama jika sebelumnya pernah ter-commit ke repository.
- Untuk produksi, gunakan password MySQL yang kuat dan aktifkan HTTPS.

---

## Lisensi

Proyek ini dibuat untuk kebutuhan internal / demonstrasi. Lisensi menyusul.
