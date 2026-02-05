# Dokumentasi Proyek UMKM (FreshFruit.Id)

## Ringkasan Proyek
Proyek ini adalah sistem informasi penjualan berbasis web (E-Commerce) sederhana yang dibangun menggunakan **PHP Native** dan database **MySQL**. Studi kasus awalnya adalah "UMKM Aksesoris" namun telah disesuaikan visualnya menjadi "FreshFruit.Id".

### Fitur Utama:
1.  **Pelanggan (User)**:
    *   Melihat daftar produk.
    *   Melakukan registrasi dan login.
    *   Memesan produk (Checkout) dengan validasi stok.
    *   Melihat riwayat pesanan (`Pesanan Saya`).
    *   **Upload Bukti Pembayaran** jika status masih pending.
2.  **Admin**:
    *   Manajemen Produk (Tambah, Edit, Hapus, Stok).
    *   Manajemen Pesanan (Lihat bukti bayar, Terima/Tolak pembayaran, Export PDF).
    *   Manajemen Pengguna (Hapus pengguna).
    *   Dashboard Stok (Melihat sisa stok produk).

---

## Penjelasan Per File

### 1. File Utama (Frontend / User)
File-file ini yang diakses oleh pengunjung atau pembeli.

*   `index.php`:
    *   Halaman utama (Landing Page).
    *   Menampilkan menu, banner, tentang kami, dan **Daftar Produk**.
    *   Menampilkan sisa stok pada setiap kartu produk.
*   `koneksi.php`:
    *   Jantung aplikasi. Berisi kode untuk menghubungkan website dengan database MySQL.
*   `login.php` & `register.php`:
    *   Halaman untuk masuk dan mendaftar akun pelanggan baru.
*   `logout.php`:
    *   Script untuk keluar dari sistem (menghapus sesi login).
*   `checkout.php`:
    *   Halaman formulir pembelian.
    *   User mengisi alamat dan no HP.
    *   Sistem mengecek apakah stok mencukupi sebelum membuat pesanan.
*   `pesanan_saya.php`:
    *   Halaman khusus user untuk melihat status pesanan mereka.
    *   Tempat tombol **"Upload Bukti Bayar"** berada.
*   `upload_bukti.php`:
    *   Script di balik layar yang memproses file gambar bukti transfer yang diupload user.
    *   Mengubah status pesanan jadi "Menunggu Konfirmasi".

### 2. File Admin (Backend)
File-file di dalam folder `admin/` untuk pengelola toko.

*   `admin/index.php`:
    *   Dashboard admin. Menampilkan tabel **Daftar Produk**.
    *   Bisa melihat stok dan mengakses tombol Tambah/Edit/Hapus produk.
*   `admin/tambah.php` & `admin/ubah.php`:
    *   Formulir untuk menambah produk baru atau mengganti data produk lama (termasuk upload gambar produk).
*   `admin/hapus.php`:
    *   Script menghapus produk dari database.
*   `admin/pesanan.php`:
    *   Halaman manajemen order.
    *   Admin memverifikasi bukti bayar di sini (Tombol **Terima** atau **Tolak**).
    *   Fitur **Export PDF** ada di sini.
*   `admin/verifikasi_pembayaran.php`:
    *   Script logika untuk mengubah status pesanan (Pending -> Selesai/Dibatalkan) berdasarkan keputusan admin.
*   `admin/users.php`:
    *   Halaman melihat daftar pengguna yang terdaftar.
    *   Admin bisa menghapus user yang tidak diinginkan.
*   `admin/hapus_user.php`:
    *   Script menghapus user beserta riwayat pesanannya (agar database bersih).

### 3. Database Helper (Alat Bantu)
File tambahan untuk mengatur database secara otomatis.

*   `update_schema.php`:
    *   Script untuk membuat tabel-tabel atau kolom baru jika belum ada (misal: kolom `stok`).
*   `update_schema_bukti.php`:
    *   Script khusus yang kita pakai tadi untuk menambahkan kolom `bukti_bayar` ke database.
*   `database.sql`:
    *   File mentahan struktur database awal.

---

## Alur Singkat
1.  **Daftar/Login**: User harus punya akun.
2.  **Belanja**: Pilih produk di `index.php` -> Klik "Pesan" -> Isi form di `checkout.php`.
3.  **Bayar**:
    *   Order masuk dengan status "Belum Bayar".
    *   User buka `pesanan_saya.php`, upload foto bukti.
    *   Status berubah "Menunggu Konfirmasi".
4.  **Verifikasi**:
    *   Admin buka `admin/pesanan.php`.
    *   Cek foto. Klik "Terima".
    *   Status berubah "Selesai" (Lunas).

Semoga dokumentasi ini membantu Anda memahami struktur website Anda!
