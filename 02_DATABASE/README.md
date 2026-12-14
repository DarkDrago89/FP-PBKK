# 02_DATABASE

- `database.sql`: dump MySQL lengkap (struktur 18 tabel + data demo) untuk pengumpulan.
  - Membuat database `pesanyuk` (utf8mb4, InnoDB), lalu tabel, foreign key, index, dan data.
  - Bisa diimpor berulang kali (diawali `DROP TABLE IF EXISTS`).
  - Impor: phpMyAdmin > Import, atau `mysql -u root < database.sql`.
  - Setelah impor, jalankan `php artisan demo:foto` di folder aplikasi agar foto menu tampil.
  - Akun demo (password `password`): `admin@pesanyuk.test`, `penjual@pesanyuk.test`, `pembeli@pesanyuk.test`.
- `ERD.png`: Entity Relationship Diagram 10 tabel aplikasi (PK, FK, UK, kardinalitas crow's foot). Sumber: `docs/diagram/erd.html`.

Tabel aplikasi (10): users, restaurants, categories, menus, cart_items, transactions, orders, order_items, reviews, notifications.
Tabel bawaan Laravel: migrations, password_reset_tokens, sessions, cache, cache_locks, jobs, job_batches, failed_jobs.
