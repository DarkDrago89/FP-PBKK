# 03_DOKUMENTASI

## Diagram

| File | Isi |
|---|---|
| `UseCase.png` | Use case diagram: 4 aktor (Tamu, Pembeli, Penjual, Super Admin) + sistem eksternal Midtrans, 25 use case dengan relasi «include», «extend», dan generalisasi Pembeli → Tamu |
| `ActivityDiagram.png` | Activity diagram alur inti (swimlane Pembeli · Sistem · Midtrans · Penjual): keranjang → checkout → bayar Snap → webhook → penjual memproses → rating. Status pesanan ditandai di setiap langkah |
| `ActivityDiagram-Approval.png` | Activity diagram pendaftaran & approval restoran (swimlane Penjual · Sistem · Super Admin), termasuk alur tolak dan ajukan ulang |

ERD ada di `02_DATABASE/ERD.png`. Sumber semua diagram (bisa direvisi lalu dirender ulang) ada di `docs/diagram/`.

## Screenshot (`Screenshot/`)

Diambil otomatis dari aplikasi yang berjalan (desktop 1440 px, halaman penuh) dengan data demo seeder.
Pembayaran disimulasikan sukses lewat jalur yang sama dengan webhook Midtrans karena kunci Sandbox belum diisi.

| No | File | Halaman / skenario | Rujukan |
|---|---|---|---|
| 01 | `01-beranda.png` | Beranda: hero, kategori, restoran populer | FR-05 |
| 02 | `02-beranda-pencarian-menu.png` | Pencarian menu "nasi" | FR-07 |
| 03 | `03-beranda-filter-kategori.png` | Filter kategori Minuman | FR-07 |
| 04 | `04-detail-restoran.png` | Detail restoran: menu per kategori, rating & ulasan | FR-06, FR-27 |
| 05 | `05-login.png` | Halaman masuk | FR-01 |
| 06 | `06-login-gagal-validasi.png` | Login dengan password salah | TC-02 |
| 07 | `07-daftar-pembeli.png` | Registrasi pembeli | FR-01 |
| 08 | `08-daftar-penjual.png` | Registrasi penjual + profil restoran | FR-29 |
| 09 | `09-daftar-penjual-validasi.png` | Validasi form kosong (pesan error per field) | FR-40 |
| 10 | `10-pembeli-dashboard-notifikasi.png` | Dashboard pembeli: pesanan aktif & menunggu rating | FR-41 |
| 11 | `11-tambah-ke-keranjang.png` | Menu berhasil masuk keranjang | FR-09 |
| 12 | `12-keranjang.png` | Keranjang multi-restoran (subtotal per restoran) | FR-09, FR-10 |
| 13 | `13-checkout.png` | Checkout: pilih dine-in / takeaway per restoran | FR-12 |
| 14 | `14-checkout-validasi-nomor-meja.png` | Dine-in tanpa nomor meja ditolak | TC-07 |
| 15 | `15-pembayaran-menunggu.png` | Halaman pembayaran Snap, batas waktu 15 menit | FR-14, FR-16 |
| 16 | `16-pembayaran-berhasil.png` | Pembayaran berhasil, 1 transaksi → 2 pesanan | FR-13, FR-15, TC-08 |
| 17 | `17-lacak-pesanan.png` | Lacak status pesanan (timeline) | FR-22 |
| 18 | `18-riwayat-pesanan.png` | Riwayat transaksi & status per restoran | FR-22 |
| 19 | `19-beri-rating-ulasan.png` | Form rating 1–5 & ulasan untuk pesanan Selesai | FR-26 |
| 19b | `19b-notifikasi.png` | Daftar notifikasi | FR-23 |
| 20 | `20-penjual-dashboard.png` | Dashboard penjual: pesanan & pendapatan hari ini, grafik | FR-41, FR-34 |
| 21 | `21-penjual-pesanan-masuk.png` | Pesanan masuk menunggu konfirmasi (meja, catatan) | FR-19 |
| 22 | `22-penjual-pesanan-diproses.png` | Pesanan diterima → Diproses | FR-20, FR-21 |
| 23 | `23-penjual-kelola-menu.png` | Daftar menu + toggle tersedia/habis | FR-30 |
| 24 | `24-penjual-tambah-menu.png` | Form tambah menu | FR-30 |
| 25 | `25-penjual-tambah-menu-validasi.png` | Validasi form menu | FR-40 |
| 26 | `26-penjual-laporan-penjualan.png` | Laporan penjualan bulanan + menu terlaris | FR-32 |
| 27 | `27-penjual-profil-restoran.png` | Profil restoran & buka/tutup toko | FR-29, FR-31 |
| 28 | `28-penjual-menunggu-approval.png` | Penjual yang restorannya belum disetujui | Alur A |
| 30 | `30-admin-dashboard.png` | Dashboard super admin | FR-41 |
| 31 | `31-admin-approval-restoran.png` | Approval restoran (setujui / tolak + alasan) | FR-36 |
| 32 | `32-admin-kelola-pengguna.png` | Aktif / nonaktifkan pengguna | FR-37 |
| 33 | `33-admin-kategori-menu.png` | CRUD kategori menu | FR-38 |
| 34 | `34-admin-semua-transaksi.png` | Semua transaksi + filter status & tanggal | FR-39 |
| 35 | `35-admin-laporan-platform.png` | Laporan platform + restoran terlaris | FR-33 |
| 36 | `36-akses-ditolak-403.png` | Pembeli membuka halaman admin → 403 | TC-03 |
| 36b | `36b-halaman-tidak-ditemukan-404.png` | Restoran tidak ada / belum disetujui → 404 | — |
| 37 | `37-popup-notifikasi-realtime.png` | Pop-up muncul tanpa refresh saat penjual menandai Selesai | FR-25, TC-12 |
| 38 | `38-dropdown-notifikasi.png` | Lonceng notifikasi + tombol notifikasi browser | FR-23, FR-24 |

Tampilan HP (390 × 844) ada di `Screenshot/mobile/`: beranda, detail restoran, lacak pesanan, riwayat pesanan,
pesanan masuk penjual, dan dashboard admin (NFR-08).
