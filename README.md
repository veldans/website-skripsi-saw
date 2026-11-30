# 🎯 SPK Penentuan Harga Jual Produk — Metode SAW

> Sistem Pendukung Keputusan untuk menentukan harga jual optimal produk UMKM Bakso Onny menggunakan metode **Simple Additive Weighting (SAW)**

[![Live Demo](https://img.shields.io/badge/🌐_Live_Demo-GitHub_Pages-blue?style=for-the-badge)](https://veldans.github.io/website-skripsi-saw/)
[![PHP](https://img.shields.io/badge/PHP-777BB4?style=for-the-badge&logo=php&logoColor=white)](https://php.net)
[![MySQL](https://img.shields.io/badge/MySQL-4479A1?style=for-the-badge&logo=mysql&logoColor=white)](https://mysql.com)
[![Bootstrap](https://img.shields.io/badge/Bootstrap-563D7C?style=for-the-badge&logo=bootstrap&logoColor=white)](https://getbootstrap.com)

---

## 📋 Deskripsi

Website **Sistem Pendukung Keputusan (SPK)** ini dibangun untuk membantu **UMKM Bakso Onny** dalam menentukan harga jual produk yang optimal. Menggunakan metode **Simple Additive Weighting (SAW)**, sistem ini menganalisis berbagai kriteria untuk menghasilkan rekomendasi harga jual terbaik secara objektif dan terukur.

## 🌐 Live Demo

👉 **[Klik di sini untuk melihat demo website](https://veldans.github.io/website-skripsi-saw/)**

## ✨ Fitur Utama

| Fitur | Deskripsi |
|-------|-----------|
| 📊 **Dashboard** | Ringkasan data produk, kriteria, alternatif, dan penilaian |
| 🛒 **Manajemen Produk & HPP** | CRUD data produk beserta Harga Pokok Penjualan |
| 📐 **Manajemen Kriteria** | Kelola kriteria (Benefit/Cost) untuk perhitungan SAW |
| ⚖️ **Bobot Kriteria** | Atur bobot setiap kriteria (total wajib 100%) |
| 🔄 **Alternatif Harga** | Kelola pilihan alternatif harga jual |
| 📝 **Penilaian** | Input matriks keputusan untuk setiap alternatif |
| 🧮 **Perhitungan SAW** | Normalisasi matriks & perangkingan otomatis |
| 💰 **Estimasi Harga Jual** | Kalkulasi perkiraan harga jual optimal |
| 📄 **Laporan & Cetak PDF** | Generate laporan hasil analisis |

## 🔧 Teknologi

- **Backend:** PHP Native
- **Database:** MySQL
- **Frontend:** HTML, CSS, Bootstrap
- **Metode:** Simple Additive Weighting (SAW)
- **Server:** Apache (XAMPP)

## 📐 Metode SAW

Metode **Simple Additive Weighting (SAW)** dikenal juga dengan istilah metode penjumlahan terbobot. Konsep dasar metode SAW adalah mencari penjumlahan terbobot dari rating kinerja pada setiap alternatif pada semua atribut.

### Kriteria yang Digunakan

| Kode | Kriteria | Atribut | Bobot |
|------|----------|---------|-------|
| C1 | Biaya Produksi | Cost | 30% |
| C2 | Permintaan Pasar | Benefit | 25% |
| C3 | Keuntungan yang Diharapkan | Benefit | 25% |
| C4 | Daya Beli Konsumen | Benefit | 20% |

### Tahapan Perhitungan

1. **Menentukan kriteria** dan atribut (Benefit/Cost)
2. **Membuat matriks keputusan** (X) berdasarkan data penilaian
3. **Normalisasi matriks** (R) menggunakan rumus SAW
4. **Menghitung nilai preferensi** (V) = bobot × nilai normalisasi
5. **Perangkingan** berdasarkan nilai preferensi tertinggi

## 🚀 Instalasi & Menjalankan

### Prasyarat
- [XAMPP](https://www.apachefriends.org/) (Apache + MySQL)
- Web Browser

### Langkah Instalasi

```bash
# 1. Clone repository
git clone https://github.com/veldans/website-skripsi-saw.git

# 2. Pindahkan ke folder htdocs XAMPP
# Letakkan di: C:/xampp/htdocs/webskripsi

# 3. Buat database
# Buka phpMyAdmin → Buat database "spk_bakso"
# Import file SQL (jika ada)

# 4. Jalankan
# Buka browser → http://localhost/webskripsi
```

## 📁 Struktur Project

```
webskripsi/
├── auth/               # Login & autentikasi
├── config/             # Konfigurasi database
├── dashboard/          # Halaman dashboard
├── produk/             # CRUD data produk
├── kriteria/           # CRUD data kriteria
├── bobot/              # Manajemen bobot
├── alternatif/         # CRUD alternatif harga
├── penilaian/          # Input matriks penilaian
├── saw/                # Perhitungan SAW
│   ├── fungsi_saw.php  # Fungsi utama SAW
│   ├── normalisasi.php # Normalisasi matriks
│   ├── prefensi.php    # Nilai preferensi
│   ├── rangking.php    # Perangkingan
│   └── harga_jual.php  # Estimasi harga jual
├── laporan/            # Laporan & cetak PDF
├── Layout/             # Header, sidebar, footer
├── docs/               # Demo statis (GitHub Pages)
└── index.php           # Entry point
```

## 👤 Author

**Zidan Aljuhdy**
- GitHub: [@veldans](https://github.com/veldans)
- Email: zidanaljuhdy10@gmail.com

---

<p align="center">
  <i>Dibuat sebagai Tugas Akhir / Skripsi</i><br>
  <strong>© 2026 Zidan Aljuhdy</strong>
</p>
