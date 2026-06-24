# 🏢 Backend API - CMS PT. Karya Karsa Nusantara

Ini adalah repositori _backend_ (Core API) untuk sistem _Headless CMS_ PT. Karya Karsa Nusantara. Dibangun menggunakan arsitektur modern untuk memastikan performa yang cepat, keamanan tingkat tinggi, dan kemudahan skalabilitas.

Proyek ini difungsikan murni sebagai penyedia data (RESTful API). Antarmuka pengguna (Frontend) dikelola secara terpisah menggunakan ekosistem Nuxt 4.

---

## 🚀 Teknologi yang Digunakan

- **Framework:** Laravel 13
- **Bahasa Pemrograman:** PHP 8.4+
- **Database:** MySQL / PostgreSQL
- **Autentikasi:** Laravel Sanctum (Token-based Auth)
- **Arsitektur:** Repository Design Pattern

---

## ✨ Fitur Utama

- **Arsitektur Clean Code:** Menggunakan _Repository Interface_ untuk memisahkan logika bisnis dari _Controller_, sehingga kode lebih mudah diuji (_testable_) dan dipelihara.
- **Tema Dinamis Berdasarkan Waktu:** API memiliki logika pemrosesan waktu (menggunakan `Carbon`) yang secara otomatis mengubah nuansa respons (`fabrikasi` pada jam 08:00 - 17:00 WIB, dan `renovasi` di luar jam tersebut).
- **Endpoint Terpusat:** Mengelola modul _Hero Section_, _Layanan Kami_, _Tentang Kami_, _Pengaturan Global_, dan _Pesan Masuk_.
- **Keamanan Berlapis:** Melindungi rute administratif menggunakan _Middleware_ Sanctum dan sistem rotasi token otomatis saat _login/logout_.

---

## 🛠️ Cara Instalasi & Menjalankan di Lokal

Ikuti langkah-langkah berikut untuk menjalankan proyek ini di komputer Anda.

### 1. Kloning Repositori

Buka terminal Anda dan jalankan perintah berikut:

```bash
git clone [https://github.com/RanggaAns12/backend-kkn.git](https://github.com/RanggaAns12/backend-kkn.git)
cd backend-kkn
```
