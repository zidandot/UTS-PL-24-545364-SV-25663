# Rencana kerja: Favorit Buku

Setiap langkah adalah satu commit lokal. Subject commit menjadi penanda yang
dapat dicocokkan dengan `git log`; setiap kriteria selesai/gagal bisa diperiksa
dari file dan perintah yang disebutkan tanpa membuka langkah berikutnya.

1. **Menetapkan ruang lingkup** — commit `docs: define book favorites PRD and plan`.
   Selesai jika `PRD.md` memuat empat bagian yang diminta dan acceptance
   criteria dapat diuji; gagal jika salah satu bagian/aturan bisnis tidak jelas.
2. **Menulis tes sebelum implementasi** — commit `test: specify book favorite limits`.
   Jalankan `cd backend; php artisan test --filter=BookFavoriteTest` dan simpan
   hasil merah. Selesai jika tes membuktikan batas tiga favorit dan gagal karena
   endpoint belum tersedia; gagal jika tes lolos atau gagal karena setup.
3. **Menetapkan data dan kontrak** — commit `docs: define favorite schema and API contract`.
   Selesai jika `erd.md`, migrasi, dan `openapi.yaml` sepakat tentang relasi
   unik, cascade, payload, batas tiga, serta status sukses/error; gagal jika
   skema atau kontrak tidak mencakup acceptance criteria.
4. **Menerapkan API dan aturan bisnis** — commit `feat: add per-user book favorites API`.
   Jalankan `cd backend; php artisan test --filter=BookFavoriteTest`. Selesai
   jika suite favorit hijau, termasuk batas 3, duplikat, isolasi akun, dan
   autentikasi; gagal jika ada assertion gagal.
5. **Menghubungkan UI** — commit `feat: add favorites to dashboard`.
   Jalankan `npm run build`, `docker compose up -d --build`, terapkan migrasi,
   lalu verifikasi tombol dan filter dari dashboard. Tes PHPUnit memakai
   konfigurasi SQLite lokal, bukan database layanan Compose. Selesai jika UI
   dan API bekerja; gagal jika build atau interaksi UI tidak bekerja.
6. **Menyiapkan bukti laporan** — commit `docs: add P11b report evidence`.
   Selesai jika PDF memuat screenshot tes merah/hijau, screenshot dashboard,
   urutan log commit langkah 1–5, serta usulan AI yang ditolak beserta alasan;
   gagal jika file atau bukti tersebut tidak tersedia.
