# Dokumentasi CISM

## Tentang aplikasi

CISM (*Chemical Inventory Management System*) membantu mengelola persediaan bahan kimia di satu gudang. Pengguna dapat mengajukan kebutuhan bahan, memproses persetujuan, mencatat pergerakan stok, dan mengunduh laporan.

Sistem menyediakan tiga role. Hak akses diperiksa oleh API, selain menu yang ditampilkan sesuai role.

## Role dan tanggung jawab

### 1. Admin

Mengelola konfigurasi operasional dan menyetujui permintaan.

- Melihat dashboard: jumlah bahan, stok rendah, permintaan menunggu, grafik stok, dan mutasi terbaru.
- Membuat, mengubah, menghapus, mengaktifkan, atau menonaktifkan akun pengguna; menentukan role.
- Mengelola data pemasok dan bahan kimia.
- Meninjau detail permintaan, lalu menyetujui atau menolak permintaan berstatus menunggu.
- Melihat dan mengekspor laporan persediaan atau mutasi, termasuk filter stok rendah dan rentang tanggal mutasi.
- Meninjau audit log aktivitas.

### 2. Warehouse Staff

Menjaga akurasi stok dan memenuhi permintaan yang telah disetujui.

- Melihat daftar bahan dan ketersediaan stok.
- Mencatat stok masuk dan keluar. Stok keluar dibatasi oleh jumlah yang tersedia dan tidak dicadangkan.
- Melihat permintaan yang sudah disetujui dan menerbitkan bahan. Penerbitan mengurangi stok serta reservasi.
- Mengunggah, mengunduh, dan menghapus dokumen SDS PDF yang terkait dengan bahan.
- Mengekspor laporan persediaan dan mutasi.

### 3. Requester

Mengajukan kebutuhan bahan untuk tujuan kerja dan memantau permintaannya sendiri.

- Melihat daftar bahan.
- Membuat permintaan dengan jumlah dan tujuan penggunaan.
- Melihat status dan detail permintaannya sendiri.

Requester tidak dapat melihat atau mengubah permintaan pengguna lain.

## Fitur

### Akun dan akses

- Login dan logout dengan token API.
- Halaman profil menampilkan identitas dan role pengguna.
- Akses menu dan endpoint dibatasi menurut role.

### Pengelolaan persediaan

- Data bahan mencakup SKU, nama, kelas bahaya, pemasok, stok, jumlah reservasi, unit, dan ambang pemesanan ulang.
- Data pemasok mencakup nama, kontak, dan catatan.
- Mutasi stok masuk/keluar tercatat bersama bahan, jumlah, waktu, dan pengguna.
- Sistem mencegah pengeluaran melebihi stok tersedia.

### Alur permintaan

1. Requester memilih bahan, jumlah, dan tujuan.
2. Admin menyetujui atau menolak permintaan.
3. Saat disetujui, jumlah diminta dicadangkan dari stok tersedia.
4. Warehouse Staff menerbitkan permintaan yang disetujui. Sistem mengurangi stok dan reservasi, lalu mencatat mutasi keluar.

Status permintaan: `pending`, `approved`, `rejected`, dan `issued`.

### SDS, laporan, dan audit

- Dokumen SDS disimpan sebagai PDF dan dihubungkan dengan bahan.
- Ekspor CSV tersedia untuk laporan persediaan dan mutasi.
- Laporan persediaan dapat difilter berdasarkan nama bahan dan stok rendah. Laporan mutasi mendukung pencarian bahan dan rentang tanggal.
- Aktivitas penting, termasuk login, perubahan data, keputusan permintaan, dan mutasi stok, dicatat dalam audit log.

## Batasan cakupan

- Mendukung satu lokasi gudang.
- Alur persetujuan memakai satu tahap oleh Admin.
- Aplikasi ditujukan untuk pelatihan lokal; data dan akun demo bukan untuk penggunaan produksi.

## Menjalankan aplikasi

Ikuti bagian [Menjalankan aplikasi di README](README.md#menjalankan-aplikasi). Akun demo tercantum di [DEMO_ACCOUNTS.md](DEMO_ACCOUNTS.md).
