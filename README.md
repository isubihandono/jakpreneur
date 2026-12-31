<div align="center">
  <a href="https://jakpreneur.jakarta.go.id" target="_blank" rel="noopener noreferrer">
    <img width="120" src="https://jakpreneur.jakarta.go.id/assets/pkt/logo-jakpreneur.png" alt="JakPreneur Logo">
  </a>
  <h1 align="center">JakPreneur - Platform Pengembangan Kewirausahaan Terpadu</h1>
  <p align="center">
    <strong>Sistem Informasi & Portal Resmi Kewirausahaan Dinas PPKUKM Pemerintah Provinsi DKI Jakarta</strong>
  </p>

  [![Laravel](https://img.shields.io/badge/Laravel-5.7-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)](https://laravel.com)
  [![Vue.js](https://img.shields.io/badge/Vue.js-2.5-4FC08D?style=for-the-badge&logo=vuedotjs&logoColor=white)](https://vuejs.org)
  [![Bootstrap](https://img.shields.io/badge/Bootstrap-4.1-7952B3?style=for-the-badge&logo=bootstrap&logoColor=white)](https://getbootstrap.com)
  [![Oracle](https://img.shields.io/badge/Oracle-19c-F80000?style=for-the-badge&logo=oracle&logoColor=white)](https://www.oracle.com/database/)
</div>

---

## 📌 Tentang JakPreneur

**JakPreneur** adalah program pengembangan kewirausahaan terpadu milik **Pemerintah Provinsi DKI Jakarta** (dikoordinasikan terutama oleh **Dinas PPKUKM**) yang dirancang untuk membina, mendampingi, dan menumbuhkan pelaku Usaha Mikro, Kecil, dan Menengah (UMKM) di wilayah DKI Jakarta.

Melalui portal resmi JakPreneur, masyarakat dan pelaku UMKM dapat secara langsung:
- 📝 **Mendaftar sebagai Anggota JakPreneur**: Bergabung dalam ekosistem kewirausahaan Jakarta.
- 📅 **Jadwal Pelatihan & Event**: Mengikuti berbagai kegiatan peningkatan kapasitas usaha.
- 🛍️ **Katalog Usaha & Produk**: Menampilkan serta menjelajahi produk-produk unggulan UMKM binaan.
- 🔗 **Akses Portal Resmi**: [jakpreneur.jakarta.go.id](https://jakpreneur.jakarta.go.id)

---

## 👨‍💻 Informasi Portofolio & Kontribusi

- **Periode Kontribusi**: 2024
- **Peran**: Software Engineer / Fullstack Developer
- **Ruang Lingkup**: Pengembangan & Pemeliharaan Sistem Informasi JakPreneur (Dinas PPKUKM Pemprov DKI Jakarta)
- **Status Project**: *Archived Portfolio* (Kontribusi aktif hingga tahun 2024)

---

## 📸 Tampilan Portal (Preview)

Berikut adalah gambaran antarmuka portal utama JakPreneur:

![JakPreneur Portal Screenshot](screencapture-jakpreneur-jakarta-go-id-index-2026-12-31-16_48_54.png)

---

## ✨ Fitur Utama

- **Pendaftaran & Pendataan UMKM**: Registrasi mandiri pelaku usaha binaan Pemprov DKI Jakarta.
- **Katalog Produk Digital**: Marketplace dan galeri produk UMKM terintegrasi.
- **Manajemen Event & Pelatihan**: Pendaftaran event, pelatihan keterampilan usaha, dan pendampingan.
- **Fasilitasi & Pembinaan**: Layanan fasilitasi perizinan, pemasaran, hingga akses pembiayaan usaha.
- **Dashboard & Analitik**: Pemantauan dan pelaporan data pelaku UMKM secara terpadu bagi dinas terkait.

---

## 🛠️ Teknologi yang Digunakan

- **Backend**: [Laravel 5.7](https://laravel.com) (PHP Framework)
- **Database**: Oracle Database 19c
- **Frontend**: [Vue.js 2.5.17](https://vuejs.org) & [BootstrapVue 2.0](https://bootstrap-vue.org)
- **Styling UI**: [Bootstrap 4.1.3](https://getbootstrap.com)
- **Web Server**: Nginx / Apache

---

## ⚙️ Persyaratan Sistem (System Requirements)

- **PHP**: `>= 7.1` (Ekstensi aktif: `oci8_12c`, `pdo_oci`, `pdo_sqlite`, `sqlite3`)
- **Database**: Oracle 19c
- **Composer**: `>= 1.8`
- **Node.js & NPM**: `>= 6.9`

---

## 🚀 Panduan Instalasi & Pengembangan

### 1. Clone Repository
```bash
git clone https://github.com/isubihandono/jakpreneur.git
cd jakpreneur
```

### 2. Install Dependensi Backend (PHP)
```bash
composer install
```

### 3. Install Dependensi Frontend (Node/NPM)
```bash
npm install
```

> **Catatan Khusus BootstrapVue:**
> Setelah `npm install` berhasil:
> 1. Unduh `BootstrapVue 2.0.0-rc.11`.
> 2. Gantikan folder `bootstrap-vue` yang ada di dalam `node_modules/` dengan versi tersebut.

### 4. Konfigurasi Environment & Menjalankan Server
1. Salin `.env.example` ke `.env` dan sesuaikan preferensi koneksi Oracle & database Anda.
2. Jalankan aplikasi Laravel:
   ```bash
   php artisan serve
   ```
3. Jalankan pemrosesan aset Frontend (Development mode):
   ```bash
   npm run dev
   ```

---

## 📄 Lisensi & Hak Cipta

Dikembangkan untuk **Dinas PPKUKM Pemerintah Provinsi DKI Jakarta**. Hak Cipta dilindungi undang-undang.
