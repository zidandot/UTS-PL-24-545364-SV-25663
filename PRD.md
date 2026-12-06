# PRD: Favorit Buku

## Masalah
Pengguna belum bisa menyimpan buku yang ingin dibaca lagi tanpa mengubah status
peminjaman atau data katalog. Fitur ini menandai pilihan pribadi pengguna,
terpisah dari status ketersediaan buku.

## Penggunanya siapa
Pengguna yang sudah masuk ke aplikasi perpustakaan dan ingin menyimpan beberapa
buku dari katalog sebagai pengingat pribadi.

## Out of scope
Daftar baca bersama, catatan atau ulasan buku, notifikasi, dan pengubahan proses
peminjaman. Favorit tidak mengubah data buku atau statusnya.

## Acceptance criteria
1. Pengguna terautentikasi dapat memfavoritkan buku mana pun di katalog; daftar
   buku menampilkan `is_favorite: true` hanya untuk akun tersebut.
2. Satu akun boleh memiliki paling banyak 3 favorit. Permintaan favorit ke-4
   ditolak dengan HTTP 422 dan tidak menambah baris favorit.
3. Memfavoritkan buku yang sama untuk kedua kalinya ditolak dengan HTTP 409;
   kombinasi akun-buku hanya tersimpan satu kali.
4. Pengguna dapat menghapus favoritnya tanpa mengubah atau menghapus buku.
5. Semua endpoint favorit mewajibkan autentikasi; akun lain tidak dapat melihat
   penanda favorit milik pengguna saat ini.
