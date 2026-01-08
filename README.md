# AI Home Workout App 🏋️‍♂️

Aplikasi desktop berbasis web untuk memberikan rekomendasi olahraga ringan di rumah menggunakan kecerdasan buatan (AI). Aplikasi ini dirancang untuk pengguna yang ingin tetap bugar meski memiliki aktivitas harian yang padat (seperti coding seharian).

## Fitur Utama ✨

- **Profil Pengguna**: Menyimpan data fisik (umur, berat, tinggi) dan tujuan fitness.
- **Analisis Aktivitas Harian**: Input aktivitas harian (misal: "duduk 8 jam") untuk konteks AI.
- **Rekomendasi Cerdas**: Menggunakan OpenRouter AI untuk menyusun rencana olahraga singkat yang aman dan efektif.
- **Penyimpanan Riwayat**: Menyimpan riwayat rekomendasi workout di database lokal.
- **Antarmuka Modern**: Desain UI yang bersih dan responsif dengan tema gelap premium.

## Teknlogi yang Digunakan 🛠️

- **Backend**: PHP (Native)
- **Frontend**: HTML5, CSS3 (Custom, no framework), Javascript
- **Database**: SQLite
- **AI Integration**: OpenRouter API (Model: `mistralai/devstral-2512:free` - Mistral AI)

## Persyaratan Sistem 📋

- PHP 7.4 atau lebih baru
- Ekstensi PHP: `pdo`, `pdo_sqlite`, `curl`

## Cara Instalasi & Menjalankan 🚀

1. **Clone/Download Repository**
   Pastikan Anda meletakkan folder proyek di lokasi yang mudah diakses.

2. **Konfigurasi API Key**
   Buka file `config.php` dan pastikan `OPENROUTER_API_KEY` sudah terisi dengan key yang valid.
   ```php
   define('OPENROUTER_API_KEY', 'sk-or-...'); 
   ```

3. **Jalankan Server**
   Buka terminal di dalam folder proyek, lalu jalankan perintah berikut untuk memulai server development PHP:
   ```bash
   php -S localhost:8000
   ```

4. **Buka Aplikasi**
   Buka browser dan kunjungi alamat: [http://localhost:8000](http://localhost:8000)

## Struktur Folder 📂

```
ai-home-workout/
├── assets/
│   └── css/
│       └── style.css       # File styling utama
├── database/
│   └── database.sqlite     # Database (dibuat otomatis)
├── src/
│   ├── Database.php        # Class koneksi database
│   └── OpenRouter.php      # Class integrasi AI
├── config.php              # Konfigurasi aplikasi & env
├── index.php               # Halaman utama & logic
└── README.md               # Dokumentasi ini
```

## Catatan Pengembang 📝

- Aplikasi ini menggunakan koneksi SSL bypass (`CURLOPT_SSL_VERIFYPEER` = false) untuk kemudahan development lokal. Jangan gunakan di environment production tanpa konfigurasi SSL yang benar.
- Model AI yang digunakan dikonfigurasi di `src/OpenRouter.php`.

---
*Dibuat untuk Tugas Akhir Pengembangan Aplikasi Cerdas.*
