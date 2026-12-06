# ERD: Favorit Buku

```text
users (1) ───< book_favorites >─── (1) books
```

| Tabel | Kolom | Aturan |
|---|---|---|
| `users` | `id` | Primary key, sudah ada |
| `books` | `id` | Primary key, sudah ada |
| `book_favorites` | `id` | Primary key |
| `book_favorites` | `user_id` | NOT NULL, FK ke `users.id`, cascade saat user dihapus |
| `book_favorites` | `book_id` | NOT NULL, FK ke `books.id`, cascade saat buku dihapus |
| `book_favorites` | `created_at`, `updated_at` | Timestamp favorit |
| `book_favorites` | (`user_id`, `book_id`) | UNIQUE agar satu akun tidak menyimpan buku yang sama dua kali |

Relasi `users` ke `books` adalah many-to-many melalui `book_favorites`.
Batas maksimal tiga favorit per akun adalah aturan bisnis lintas-baris; API
memeriksanya di dalam transaksi yang mengunci baris akun. Foreign key, cascade,
dan keunikan pasangan tetap ditegakkan oleh database.

Migrasi: `backend/database/migrations/2026_12_07_000000_create_book_favorites_table.php`.
