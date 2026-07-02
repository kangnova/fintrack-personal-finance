# FinTrack: Personal Finance Tracker & Budget Planner

FinTrack adalah sistem pencatatan keuangan pribadi dan perencana anggaran (*budget planner*) berbasis web yang dirancang dengan pendekatan *mobile-first* dan struktur kode yang *future-proof*. Aplikasi ini mendokumentasikan aset dari berbagai sumber dana, mencatat pengeluaran harian berdasarkan kategori, serta menyediakan kalkulator alokasi anggaran dinamis.

Proyek ini dibangun menggunakan **PHP & MySQL** pada fase awal, namun dirancang dengan pemisahan logika bisnis (*Separation of Concerns*) sehingga siap dimigrasikan menuju ekosistem modern menggunakan **React.js / Next.js** sebagai *frontend* dan PHP sebagai *RESTful API*.

---

## 🚀 Fitur Utama

- **Manajemen Multi-Dompet (Wallets):** Melacak total aset secara *real-time* di berbagai instrumen (Tunai, Rekening Utama, Tabungan).
- **Pencatatan Transaksi Dinamis:** Alur pencatatan pemasukan dan pengeluaran harian yang terintegrasi langsung dengan pembaruan saldo dompet.
- **Kalkulator Alokasi Anggaran (Budget Planner):** 
  - *Mode Simulasi:* Menghitung persentase alokasi dana secara interaktif menggunakan JavaScript di sisi klien tanpa membebani database.
  - *Mode Target:* Mengunci dan menyimpan batas anggaran (budget target) bulanan ke database untuk dievaluasi pada akhir periode.
- **Visualisasi Laporan & Rekapitulasi:** Pemantauan arus kas terorganisir berdasarkan periode Harian, Mingguan, Bulanan, hingga Tahunan.
- **Desain UI/UX Responsif:** Tampilan adaptif yang nyaman digunakan pada perangkat HP (mobile) saat mencatat pengeluaran di lapangan, maupun desktop untuk analisis data yang luas.

---

## 🛠️ Tech Stack & Arsitektur

### Fase 1 (Saat Ini)
- **Backend & Logic:** PHP (Modular & Clean Architecture)
- **Database:** MySQL (Relasional dengan skema yang dinormalisasi penuh)
- **Frontend / UI:** HTML5, Tailwind CSS / Bootstrap 5, Vanilla JavaScript (untuk kalkulasi interaktif)

### Fase 2 (Kesiapan Masa Depan / Future-Proofing)
Struktur kode aplikasi ini sengaja dipisahkan dari elemen presentasi (HTML/UI) agar siap mendukung:
- Transformasi fungsi PHP menjadi **RESTful API endpoints** (`json_encode ready`).
- Integrasi *frontend* modern menggunakan **React.js / TypeScript**.

---

## 🗄️ Skema Database (MySQL)

Arsitektur data dirancang menggunakan relasi bersih guna memastikan integritas data tinggi:
- `wallets`: Menyimpan nama dompet dan saldo berjalan.
- `categories`: Mengelompokkan jenis transaksi secara dinamis (`income` / `expense`).
- `transactions`: Log riwayat transaksi harian yang terikat dengan foreign key ke tabel dompet dan kategori.
- `budgets`: Menyimpan batasan alokasi persentase dan nominal anggaran bulanan pengguna.

---

## 📦 Panduan Instalasi Lokal

1. Kloning repositori ini:
   ```bash
   git clone [https://github.com/username-anda/fintrack-personal-finance.git](https://github.com/username-anda/fintrack-personal-finance.git)