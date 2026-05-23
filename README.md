# Sistem Perizinan Video Mediatama

Sebuah aplikasi web berbasis Laravel untuk mengelola hak akses menonton video (Video on Demand) antara Admin dan Customer. Proyek ini dibangun untuk memenuhi tugas Test Web Developer di Mediatama.

## Fitur Utama Sistem
Sistem ini menggunakan Role-based Access Control dengan 2 level pengguna:

1. Akses Admin
- Dashboard Analitik: Ringkasan statistik jumlah video, customer, dan status pengajuan.
- Manajemen User (CRUD): Menambah, melihat, mengedit, dan menghapus data Customer.
- Manajemen Video (CRUD): Mengunggah video menggunakan sistem upload file fisik (bukan sekadar embed link URL), serta mengelola detail dan kategori video.
- Persetujuan Hak Akses: Menerima atau menolak permintaan menonton dari Customer dan memberikan batas waktu akses (expired time) secara spesifik.

2. Akses Customer
- Katalog Video: Melihat daftar video yang tersedia di sistem.
- Pengajuan Akses: Meminta izin kepada Admin untuk menonton video tertentu.
- Streaming Video: Menonton video secara langsung di dalam sistem (hanya jika status disetujui dan waktu akses belum habis).
- Riwayat Pengajuan: Memantau status pengajuan (Menunggu, Disetujui, Ditolak, atau Kedaluwarsa) dan mengajukan ulang jika waktu telah habis.

## Panduan Instalasi & Menjalankan Proyek
Pastikan komputer telah terinstall PHP (>= 8.1), Composer, Node.js, NPM, dan MySQL.

1. Clone repositori ini:
git clone https://github.com/dimasrizki196/vid-access-sys.git

2. Masuk ke folder direktori:
cd vid-access-sys

3. Install dependencies PHP dan Frontend:
composer install
npm install

4. Konfigurasi environment:
cp .env.example .env
php artisan key:generate

5. Persiapan Database:
- Buat database baru di MySQL (misalnya: db_video_access).
- Buka file .env dan sesuaikan DB_DATABASE dengan nama database tersebut, beserta DB_USERNAME dan DB_PASSWORD.
- Import file db_video_access.sql (tersedia di root folder) ke dalam database MySQL tersebut agar tabel dan data awal langsung terisi.

6. Konfigurasi Storage & Build Asset:
Karena aplikasi ini menggunakan upload fisik untuk video, tautkan storage lokal ke folder public:
php artisan storage:link

7. Compile aset CSS (Tailwind):
npm run build

8. Jalankan server lokal:
php artisan serve

Aplikasi sekarang dapat diakses melalui browser di: http://localhost:8000

## Akun Login untuk Pengujian (Testing)
- Admin: dimasrizki2004@gmail.com | Password: admin123
- Customer: cs2@gmail.com | Password: css1qwert

## Alur Kerja Sistem (Workflow)
1. Admin menginput data Customer baru dan mengunggah Video fisik ke sistem.
2. Customer masuk ke menu Katalog Video dan mengajukan akses menonton.
3. Admin melihat pengajuan masuk dan menyetujuinya dengan memberikan batas waktu.
4. Customer memutar video di menu Pengajuan Saya selama tenggang waktu belum habis.
5. Saat waktu habis, video terkunci dan Customer dapat menekan tombol Ajukan Ulang.