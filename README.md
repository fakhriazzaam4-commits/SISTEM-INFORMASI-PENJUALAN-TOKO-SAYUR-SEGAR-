# SISTEM INFORMASI POS TOKO SAYUR SEGAR
=====================================

TEKNOLOGI
- PHP 8.0 atau lebih baru
- MySQL / MariaDB (XAMPP)
- HTML, CSS, JavaScript
- PDO untuk koneksi database

CARA INSTALASI DI XAMPP
1. Ekstrak folder pos_toko_sayur_segar ke:
   C:\xampp\htdocs\
2. Jalankan Apache dan MySQL melalui XAMPP Control Panel.
3. Buka http://localhost/phpmyadmin
4. Pilih menu Import, pilih file database.sql dari folder proyek, lalu klik Import.
   File SQL akan membuat database db_pos_sayur_segar beserta tabel dan data contoh.
5. Buka http://localhost/pos_toko_sayur_segar/
6. Login menggunakan akun demo:
   Admin : username admin, password admin123
   Kasir : username kasir, password kasir123

PENTING TENTANG AKUN DEMO
Jika login demo tidak berhasil karena hash password pada server berbeda, buat hash baru
dengan menjalankan file buat_hash.php (jika disediakan) atau ubah password pengguna
melalui fitur pengelolaan pengguna setelah akun admin dapat diakses.

KONFIGURASI DATABASE
Pengaturan default pada config.php:
host     = localhost
database = db_pos_sayur_segar
username = root
password = (kosong)
Sesuaikan jika MySQL di komputer menggunakan password.

FITUR
- Login dan hak akses Admin/Kasir
- Dashboard ringkasan transaksi harian dan stok menipis
- CRUD kategori dan produk (admin)
- Kelola akun pengguna (admin)
- Transaksi penjualan tunai dengan validasi stok
- Stok otomatis berkurang setelah transaksi berhasil
- Struk transaksi yang dapat dicetak
- Laporan penjualan berdasarkan rentang tanggal (admin)

STRUKTUR DATABASE
users -> transaksi
kategori -> produk -> detail_transaksi -> transaksi
Relasi menggunakan foreign key InnoDB.

CATATAN
- Sistem ini adalah implementasi awal sesuai ruang lingkup laporan: transaksi tunai,
  belum mencakup penjualan online dan pembayaran non-tunai.
- Untuk penggunaan nyata, ganti password demo, gunakan HTTPS, lakukan backup database,
  dan batasi akses server.
