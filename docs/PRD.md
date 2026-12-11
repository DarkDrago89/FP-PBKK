# PRD Platform Food Ordering Multi-Restoran

Dec 10, 2026 · @Penyihir

Platform web pemesanan makanan multi-restoran: pembeli memesan menu dari beberapa restoran sekaligus untuk dine-in atau takeaway, lalu membayar lewat Midtrans Sandbox. Dokumen ini adalah PRD Final Project mata kuliah Web Framework (tema FOODORDER) yang dikerjakan 3 orang dalam 7 hari.

## Info dokumen

| Item | Keterangan |
|---|---|
| Nama aplikasi | [ditentukan tim] |
| Mata kuliah | Web Framework, Final Project (Project Based Learning) |
| Versi dokumen | 1.0 (draft) |
| Tim | [Anggota A], [Anggota B], [Anggota C] |
| Pembaca | Dosen dan asisten dosen |
| Durasi pengerjaan | 7 hari |
| Stack | Laravel, MySQL, HTML5, CSS3, Bootstrap 5, JavaScript (template Blade), Midtrans Snap (Sandbox) |
| Platform | Web responsif (desktop dan browser HP) |

## Kesesuaian dengan ketentuan Final Project

Semua ketentuan teknis dan fitur tema FOODORDER dari dosen sudah tercakup dalam requirement di bawah. Karena bobot penilaian terbesar ada pada fungsionalitas dan CRUD (25%) serta backend dan database (20%), seluruh CRUD dan alur pesanan masuk prioritas Must.

| Ketentuan dosen | Cara dipenuhi | Rujukan |
|---|---|---|
| Framework CodeIgniter 4 atau Laravel | Laravel | Info dokumen |
| Frontend HTML5, CSS3, Bootstrap 5, JavaScript | Template Blade dengan Bootstrap 5 dan JavaScript untuk keranjang, pop-up Snap, serta notifikasi | NFR-08 |
| Backend PHP, database MySQL | Laravel + MySQL. Skema dibuat lewat migration | Model data |
| Fungsi minimal: CRUD | CRUD menu, kategori, restoran, keranjang, pengguna (admin), dan ulasan | FR-09–10, FR-29–30, FR-37–38 |
| Fungsi minimal: Authentication | Registrasi dan login pembeli serta penjual | FR-01, FR-03 |
| Fungsi minimal: Role | Tiga peran (pembeli, penjual, super admin) dengan middleware dan policy | FR-02, NFR-04 |
| Fungsi minimal: Validasi | Form Request di server, pesan error per field | FR-40 |
| Fungsi minimal: Dashboard | Dashboard berbeda untuk setiap peran | FR-41 |
| Fungsi minimal: Laporan | Laporan penjualan penjual dan laporan transaksi platform | FR-32–33, FR-39 |
| Tampilan responsif (desktop & mobile) | Grid Bootstrap 5, diuji di lebar 360 px | NFR-08 |
| Minimal 5 tabel yang saling berelasi | 10 tabel berelasi | Model data |
| Fitur tema: CRUD menu & kategori | CRUD menu oleh penjual, CRUD kategori oleh super admin | FR-30, FR-38 |
| Fitur tema: pemesanan dan keranjang belanja | Keranjang multi-restoran, checkout, dine-in/takeaway | FR-09–13 |
| Fitur tema: status pesanan | Siklus status per restoran beserta notifikasi | FR-19–25 |
| Fitur tema: laporan transaksi | Laporan per restoran dan daftar seluruh transaksi | FR-32–33, FR-39 |
| Kelompok maksimal 3 mahasiswa, kontribusi jelas | 3 anggota dengan modul terpisah, commit dari akun masing-masing | Timeline |
| Aplikasi dapat didemonstrasikan | Skenario demo dan data seeder siap pakai | Timeline |

## Latar belakang & problem statement

Di area kuliner seperti food court, kantin, atau deretan restoran, pembeli biasanya harus antre di tiap stan untuk melihat menu, memesan, dan membayar. Restoran kecil umumnya belum punya sistem pemesanan digital sendiri dan masih mencatat penjualan secara manual.

Masalah yang ingin diselesaikan:
- **Pembeli** tidak bisa melihat menu, harga, dan ketersediaan beberapa restoran dari satu tempat sebelum memesan.
- **Pembeli** harus antre dan membayar terpisah di setiap restoran jika ingin memesan dari lebih dari satu restoran.
- **Pembeli** tidak tahu kapan pesanannya siap tanpa bertanya ke kasir.
- **Penjual** kesulitan mengelola pesanan yang masuk bersamaan dan tidak punya rekap penjualan yang rapi.
- **Pengelola platform** butuh cara untuk menyaring restoran yang bergabung dan memantau aktivitas transaksi.

## Tujuan & success metrics

Satu alur utuh harus berjalan saat demo: pembeli memesan dari dua restoran, membayar sekali, lalu menerima notifikasi sampai pesanan selesai.

Tujuan:
- Pembeli bisa menjelajah, memesan, dan membayar menu dari banyak restoran dalam satu checkout.
- Penjual bisa mendaftarkan restoran, mengelola menu, memproses pesanan, dan melihat laporan penjualan.
- Super admin bisa menyetujui restoran, mengelola pengguna, dan memantau laporan seluruh platform.

| Metrik | Target |
|---|---|
| Requirement prioritas Must yang selesai | 100% |
| Requirement prioritas Should yang selesai | ≥ 70% |
| Alur pesan → bayar (Sandbox) → status Selesai saat demo | Berhasil tanpa langkah manual di database |
| Notifikasi perubahan status sampai ke pembeli | ≤ 10 detik |
| Bug kritis (alur utama gagal) saat demo | 0 |
| Tampilan di layar HP lebar 360 px | Semua halaman pembeli bisa dipakai tanpa scroll horizontal |

## Scope

**Masuk scope (in scope):**
- Registrasi dan login untuk pembeli, penjual, dan super admin, dengan hak akses berbasis peran.
- Pendaftaran restoran oleh penjual beserta approval oleh super admin.
- Katalog restoran dan menu yang bisa dilihat tanpa login.
- Keranjang berisi menu dari beberapa restoran, dengan satu checkout dan satu pembayaran.
- Tipe pesanan dine-in (dengan nomor meja) dan takeaway.
- Pembayaran simulasi melalui Midtrans Snap Sandbox.
- Pengelolaan status pesanan oleh penjual dan pelacakan status oleh pembeli.
- Notifikasi pop-up di web dan HP (notifikasi in-app dan notifikasi browser).
- Rating dan ulasan restoran setelah pesanan selesai.
- Laporan penjualan untuk penjual dan untuk super admin.

**Di luar scope (out of scope):**
- Delivery dan kurir.
- Pembayaran dengan uang sungguhan (mode Production Midtrans).
- Refund otomatis lewat API; pembatalan setelah bayar hanya dicatat sebagai refund simulasi.
- Aplikasi mobile native (Android/iOS).
- Promo, voucher, dan program loyalitas.
- Chat antara pembeli dan penjual.
- Komisi atau bagi hasil platform.

## Aktor & persona

Ada empat aktor. Satu akun hanya memiliki satu peran.

| Aktor | Deskripsi | Akses utama |
|---|---|---|
| Tamu (guest) | Pengunjung yang belum login | Melihat restoran, menu, rating, dan fitur pencarian. Diarahkan ke halaman login saat menambah ke keranjang |
| Pembeli | Pengguna terdaftar yang memesan makanan | Keranjang, checkout, pembayaran, riwayat dan status pesanan, rating, notifikasi |
| Penjual | Pemilik atau pengelola satu restoran | Profil restoran, menu, pesanan masuk, laporan penjualan restorannya. Bisa dipakai setelah disetujui |
| Super admin | Pengelola platform | Approval restoran, manajemen pengguna dan restoran, kategori, semua transaksi, laporan platform |

Persona singkat:
- **Rina, mahasiswa (pembeli):** makan siang di food court dekat kampus dan ingin memesan nasi dari satu stan serta minuman dari stan lain tanpa antre dua kali.
- **Pak Budi, pemilik warung (penjual):** ingin pesanan tercatat rapi saat jam ramai dan tahu menu mana yang paling laku.
- **Admin platform (super admin):** ingin memastikan hanya restoran yang valid yang tampil dan ingin memantau total transaksi.

## User stories

Format: Sebagai [aktor], saya ingin [aksi] agar [manfaat].

**Tamu**
- US-01: Sebagai tamu, saya ingin melihat daftar restoran dan menunya tanpa login agar bisa memilih dulu sebelum mendaftar.
- US-02: Sebagai tamu, saya ingin mencari menu dan menyaringnya berdasarkan kategori agar cepat menemukan makanan yang saya mau.

**Pembeli**
- US-03: Sebagai pembeli, saya ingin mendaftar dan login agar bisa memesan.
- US-04: Sebagai pembeli, saya ingin menambahkan menu dari beberapa restoran ke satu keranjang agar cukup checkout sekali.
- US-05: Sebagai pembeli, saya ingin memilih dine-in (dengan nomor meja) atau takeaway untuk tiap restoran agar penjual tahu ke mana pesanan diantar.
- US-06: Sebagai pembeli, saya ingin membayar dengan QRIS, e-wallet, virtual account, atau kartu agar bisa memakai metode yang saya punya.
- US-07: Sebagai pembeli, saya ingin melihat status setiap pesanan dan menerima notifikasi pop-up saat status berubah agar tahu kapan makanan siap.
- US-08: Sebagai pembeli, saya ingin melihat riwayat pesanan agar bisa mengecek pesanan sebelumnya.
- US-09: Sebagai pembeli, saya ingin memberi rating dan ulasan setelah pesanan selesai agar pembeli lain terbantu.

**Penjual**
- US-10: Sebagai penjual, saya ingin mendaftarkan restoran saya dan tahu status approval-nya agar bisa mulai berjualan.
- US-11: Sebagai penjual, saya ingin menambah, mengubah, dan menandai menu sebagai habis agar katalog selalu akurat.
- US-12: Sebagai penjual, saya ingin membuka dan menutup toko agar tidak menerima pesanan di luar jam operasional.
- US-13: Sebagai penjual, saya ingin menerima notifikasi pesanan baru, lalu menerima atau menolaknya, agar pesanan cepat diproses.
- US-14: Sebagai penjual, saya ingin mengubah status pesanan agar pembeli tahu perkembangannya.
- US-15: Sebagai penjual, saya ingin melihat laporan penjualan per periode dan menu terlaris agar bisa mengatur stok.

**Super admin**
- US-16: Sebagai super admin, saya ingin menyetujui atau menolak pendaftaran restoran beserta alasannya agar hanya restoran valid yang tampil.
- US-17: Sebagai super admin, saya ingin menonaktifkan pengguna atau restoran yang bermasalah agar platform tetap aman.
- US-18: Sebagai super admin, saya ingin mengelola kategori makanan agar katalog konsisten.
- US-19: Sebagai super admin, saya ingin melihat semua transaksi dan laporan platform agar bisa memantau performa.

## Functional requirements

Prioritas memakai MoSCoW: **M** = Must (wajib saat demo), **S** = Should (dikerjakan jika semua Must selesai), **C** = Could (tambahan bila ada waktu), **W** = Won't (tidak dikerjakan di versi ini).

| ID | Modul | Requirement | Aktor | Prioritas |
|---|---|---|---|---|
| FR-01 | Autentikasi | Registrasi dan login dengan email dan password, terpisah untuk pembeli dan penjual | Pembeli, Penjual | M |
| FR-02 | Autentikasi | Middleware peran: setiap halaman hanya bisa dibuka oleh peran yang berhak | Semua | M |
| FR-03 | Autentikasi | Akun super admin dibuat lewat seeder, tidak bisa didaftarkan dari web | Super admin | M |
| FR-04 | Autentikasi | Lupa password lewat email | Pembeli, Penjual | C |
| FR-05 | Katalog | Daftar restoran yang disetujui dan aktif, berisi logo, nama, jam buka, status buka/tutup, dan rata-rata rating | Tamu, Pembeli | M |
| FR-06 | Katalog | Halaman detail restoran dengan daftar menu (foto, nama, harga, deskripsi, status tersedia/habis) | Tamu, Pembeli | M |
| FR-07 | Katalog | Pencarian menu dan restoran berdasarkan nama, serta filter berdasarkan kategori | Tamu, Pembeli | S |
| FR-08 | Keranjang | Tamu yang menekan "Tambah ke keranjang" diarahkan ke login, lalu kembali ke halaman semula | Tamu | M |
| FR-09 | Keranjang | Keranjang menampung menu dari beberapa restoran, dikelompokkan per restoran, dengan subtotal per restoran dan total keseluruhan | Pembeli | M |
| FR-10 | Keranjang | Ubah jumlah, hapus item, dan tambah catatan per item (misalnya "tidak pedas") | Pembeli | M |
| FR-11 | Keranjang | Item dari restoran yang tutup atau menu yang habis ditandai dan tidak bisa di-checkout | Pembeli | M |
| FR-12 | Checkout | Pilih tipe pesanan per restoran: dine-in (wajib isi nomor meja) atau takeaway | Pembeli | M |
| FR-13 | Checkout | Satu checkout membuat satu transaksi pembayaran dan memecahnya menjadi satu pesanan per restoran | Pembeli | M |
| FR-14 | Pembayaran | Pembayaran lewat Midtrans Snap Sandbox dengan metode QRIS, GoPay/ShopeePay, virtual account bank, kartu kredit, dan gerai retail | Pembeli | M |
| FR-15 | Pembayaran | Status pembayaran diperbarui dari notifikasi (webhook) Midtrans setelah signature key diverifikasi | Sistem | M |
| FR-16 | Pembayaran | Transaksi yang belum dibayar dalam 15 menit otomatis kedaluwarsa dan pesanannya dibatalkan | Sistem | M |
| FR-17 | Pembayaran | Tombol "Cek status pembayaran" yang memanggil API status Midtrans, sebagai cadangan jika webhook tidak sampai | Pembeli | S |
| FR-18 | Pembayaran | Opsi bayar di kasir: penjual menandai pesanan lunas secara manual | Pembeli, Penjual | C |
| FR-19 | Pesanan | Penjual melihat daftar pesanan masuk yang sudah dibayar, lengkap dengan tipe pesanan, nomor meja, item, dan catatan | Penjual | M |
| FR-20 | Pesanan | Penjual menerima atau menolak pesanan. Pesanan yang ditolak setelah dibayar berstatus Dibatalkan dan dicatat sebagai refund simulasi | Penjual | M |
| FR-21 | Pesanan | Penjual mengubah status: Diproses → Siap → Selesai | Penjual | M |
| FR-22 | Pesanan | Pembeli melihat status terkini setiap pesanan dan riwayat pesanan | Pembeli | M |
| FR-23 | Notifikasi | Notifikasi in-app (pop-up/toast dan ikon lonceng) untuk pesanan baru (penjual), perubahan status (pembeli), dan hasil approval (penjual) | Pembeli, Penjual | M |
| FR-24 | Notifikasi | Notifikasi browser (Web Push) yang muncul di layar HP atau desktop walaupun tab sedang tidak aktif | Pembeli, Penjual | S |
| FR-25 | Notifikasi | Pop-up muncul tanpa refresh halaman (lewat polling atau WebSocket) | Pembeli, Penjual | M |
| FR-26 | Rating | Pembeli memberi rating 1–5 dan ulasan opsional untuk setiap pesanan berstatus Selesai, sekali per pesanan | Pembeli | M |
| FR-27 | Rating | Rata-rata rating dan daftar ulasan tampil di halaman restoran | Tamu, Pembeli | M |
| FR-28 | Rating | Penjual dapat membalas ulasan | Penjual | C |
| FR-29 | Restoran | Penjual mengisi profil restoran (nama, alamat, deskripsi, logo, jam operasional) saat mendaftar, lalu statusnya menjadi Menunggu Approval | Penjual | M |
| FR-30 | Restoran | CRUD menu: nama, harga, foto, kategori, deskripsi, toggle tersedia/habis | Penjual | M |
| FR-31 | Restoran | Toggle buka/tutup toko | Penjual | M |
| FR-32 | Laporan | Laporan penjual: total pendapatan, jumlah pesanan, menu terlaris, dengan filter periode (harian, mingguan, bulanan) | Penjual | M |
| FR-33 | Laporan | Laporan platform: total transaksi, jumlah pesanan, restoran dengan penjualan tertinggi, jumlah pengguna, dengan filter periode | Super admin | M |
| FR-34 | Laporan | Grafik penjualan per hari pada dashboard | Penjual, Super admin | S |
| FR-35 | Laporan | Export laporan ke CSV atau PDF | Penjual, Super admin | C |
| FR-36 | Admin | Daftar pendaftaran restoran dengan aksi setujui atau tolak (alasan wajib diisi saat menolak) | Super admin | M |
| FR-37 | Admin | Menonaktifkan atau mengaktifkan kembali akun pengguna dan restoran | Super admin | M |
| FR-38 | Admin | CRUD kategori menu, dipakai oleh semua restoran | Super admin | M |
| FR-39 | Admin | Daftar semua transaksi dengan filter status dan tanggal | Super admin | M |
| FR-40 | Validasi | Semua form divalidasi di server (Laravel Form Request): wajib isi, format email, angka/harga > 0, ukuran dan tipe file foto, nomor meja wajib untuk dine-in. Pesan error berbahasa Indonesia tampil di bawah field, dan input lama tetap terisi | Semua | M |
| FR-41 | Dashboard | Dashboard per peran. Pembeli: pesanan aktif. Penjual: pesanan hari ini, pendapatan hari ini, menu habis. Super admin: restoran menunggu approval, total transaksi, jumlah pengguna | Semua | M |
| FR-42 | Lainnya | Promo/voucher, delivery, chat, komisi platform | — | W |

## Alur utama

Ada empat alur yang menjadi inti demo. Diagram (use case, activity, ERD) akan dibuat terpisah dari alur ini.

**A. Pendaftaran dan approval restoran**
- Penjual mendaftar akun penjual, lalu mengisi profil restoran.
- Status restoran menjadi **Menunggu Approval**. Penjual sudah bisa login dan menyiapkan menu, tetapi restorannya belum tampil di katalog.
- Super admin meninjau pendaftaran, lalu memilih:
  - **Setujui** → restoran tampil di katalog, dan penjual menerima notifikasi.
  - **Tolak** (alasan wajib diisi) → penjual menerima notifikasi berisi alasan, memperbaiki data, lalu mengajukan ulang.

**B. Pemesanan**
- Tamu atau pembeli menjelajah restoran dan menu.
- Saat menekan "Tambah ke keranjang", tamu diarahkan ke halaman login, lalu kembali ke menu tadi.
- Pembeli menambahkan menu dari satu restoran atau lebih ke keranjang.
- Di halaman checkout, pembeli memilih tipe pesanan per restoran (dine-in + nomor meja, atau takeaway) dan memeriksa total.
- Sistem membuat satu transaksi pembayaran (status Menunggu Pembayaran) dan satu pesanan untuk setiap restoran.

**C. Pembayaran (Midtrans Snap Sandbox)**
- Backend meminta Snap token ke Midtrans dengan order_id transaksi dan total bayar.
- Pop-up Snap terbuka, lalu pembeli memilih metode pembayaran dan menyelesaikannya di simulator Sandbox.
- Midtrans mengirim notifikasi HTTP (webhook) ke endpoint aplikasi. Backend memverifikasi signature_key, lalu memperbarui status:
  - settlement / capture → transaksi **Dibayar**, semua pesanannya berpindah ke **Menunggu Konfirmasi**, dan setiap penjual menerima notifikasi pesanan baru.
  - expire / cancel / deny → transaksi **Gagal**, dan semua pesanannya **Dibatalkan**.
- Jika webhook tidak sampai (misalnya saat development lokal), pembeli bisa menekan "Cek status pembayaran" untuk menarik status dari API Midtrans.

**D. Siklus status pesanan (per restoran)**

| Status | Diubah oleh | Pemicu | Notifikasi ke |
|---|---|---|---|
| Menunggu Pembayaran | Sistem | Checkout dibuat | — |
| Menunggu Konfirmasi | Sistem | Pembayaran berhasil | Penjual |
| Diproses | Penjual | Penjual menerima pesanan | Pembeli |
| Siap | Penjual | Makanan siap disajikan ke meja atau diambil | Pembeli |
| Selesai | Penjual | Pesanan sudah diterima pembeli | Pembeli (ajakan memberi rating) |
| Dibatalkan | Sistem / Penjual | Pembayaran kedaluwarsa atau gagal, atau penjual menolak (dicatat sebagai refund simulasi) | Pembeli |

Satu transaksi bisa memiliki pesanan dengan status berbeda. Contohnya, pesanan nasi sudah Siap sementara pesanan minuman masih Diproses.

## Model data

Aplikasi memakai 10 tabel MySQL yang saling berelasi, sehingga melebihi syarat minimal 5 tabel. Tabel ini menjadi dasar ERD yang akan digambar terpisah.

| Tabel | Kolom utama | Relasi |
|---|---|---|
| users | name, email, password, role (pembeli/penjual/admin), phone, is_active | 1–1 restaurants; 1–N cart_items, transactions, reviews |
| restaurants | user_id, name, address, description, logo, open_time, close_time, is_open, status (pending/approved/rejected), rejection_reason | N–1 users; 1–N menus, orders, reviews |
| categories | name | 1–N menus |
| menus | restaurant_id, category_id, name, description, price, photo, is_available | N–1 restaurants, categories; 1–N cart_items, order_items |
| cart_items | user_id, menu_id, quantity, note | N–1 users, menus |
| transactions | user_id, code (order_id Midtrans), total_amount, payment_status, payment_method, snap_token, paid_at, expired_at | N–1 users; 1–N orders |
| orders | transaction_id, restaurant_id, order_type (dine_in/takeaway), table_number, subtotal, status, cancel_reason | N–1 transactions, restaurants; 1–N order_items; 1–1 reviews |
| order_items | order_id, menu_id, menu_name, price, quantity, note | N–1 orders, menus |
| reviews | order_id (unik), user_id, restaurant_id, rating (1–5), comment | N–1 orders, users, restaurants |
| notifications | tabel bawaan Laravel: notifiable (polimorfik ke users), type, data, read_at | N–1 users |

Kolom menu_name dan price di order_items menyimpan salinan data menu saat checkout (NFR-06). Jika Web Push (FR-24) dikerjakan, ada tambahan tabel push_subscriptions dari package-nya.

## Non-functional requirements

| ID | Kategori | Requirement |
|---|---|---|
| NFR-01 | Keamanan | Password di-hash (bcrypt bawaan Laravel). Semua form memakai proteksi CSRF, kecuali endpoint webhook Midtrans |
| NFR-02 | Keamanan | Server key Midtrans hanya disimpan di .env dan tidak pernah dikirim ke frontend |
| NFR-03 | Keamanan | Webhook hanya diproses jika signature_key (SHA-512 dari order_id + status_code + gross_amount + server key) cocok |
| NFR-04 | Keamanan | Penjual hanya bisa mengakses menu, pesanan, dan laporan milik restorannya sendiri (policy/authorization) |
| NFR-05 | Keandalan | Pemrosesan webhook bersifat idempoten: notifikasi yang sama diterima dua kali tidak mengubah data dua kali |
| NFR-06 | Keandalan | Harga item disimpan ke detail pesanan saat checkout, sehingga perubahan harga menu tidak mengubah pesanan lama |
| NFR-07 | Performa | Halaman katalog dan dashboard termuat dalam ≤ 3 detik dengan data seeder (± 20 restoran, 300 menu) |
| NFR-08 | Usability | Tampilan responsif memakai grid Bootstrap 5, nyaman dipakai di layar 360 px hingga desktop |
| NFR-09 | Kompatibilitas | Berjalan di versi terbaru Chrome, Firefox, dan Edge. Web Push membutuhkan HTTPS atau localhost |
| NFR-10 | Maintainability | Struktur MVC Laravel. Database dibuat lewat migration, dan data demo lewat seeder dan factory |

## Rencana pengujian

Pengujian memakai metode black-box: setiap skenario dijalankan lewat browser, lalu hasilnya dicatat sebagai Berhasil atau Gagal. Hasilnya dipakai untuk Bab V laporan dan komponen penilaian pengujian (10%).

| ID | Skenario | Data uji | Hasil yang diharapkan | Rujukan |
|---|---|---|---|---|
| TC-01 | Registrasi dengan email yang sudah terdaftar | Email milik akun lain | Ditolak, muncul pesan "Email sudah digunakan" | FR-01, FR-40 |
| TC-02 | Login dengan password salah | Password acak | Ditolak, muncul pesan error, tetap di halaman login | FR-01 |
| TC-03 | Pembeli membuka URL dashboard admin | Akun pembeli | Ditolak (403) | FR-02 |
| TC-04 | Penjual mengubah menu milik restoran lain | ID menu restoran lain | Ditolak (403) | NFR-04 |
| TC-05 | Tamu menekan "Tambah ke keranjang" | Belum login | Diarahkan ke login, lalu kembali ke menu | FR-08 |
| TC-06 | Tambah menu dengan harga kosong atau negatif | Harga −1000 | Ditolak, muncul pesan error di bawah field harga | FR-30, FR-40 |
| TC-07 | Checkout dine-in tanpa nomor meja | Nomor meja kosong | Ditolak, muncul pesan "Nomor meja wajib diisi" | FR-12, FR-40 |
| TC-08 | Checkout dari 2 restoran | 2 menu dari 2 restoran | Terbentuk 1 transaksi dan 2 pesanan | FR-13 |
| TC-09 | Bayar dengan QRIS Sandbox | Simulator Midtrans | Transaksi Dibayar, penjual menerima notifikasi pesanan baru | FR-14, FR-15 |
| TC-10 | Pembayaran dibiarkan sampai kedaluwarsa | Tunggu 15 menit | Transaksi Gagal, pesanan Dibatalkan | FR-16 |
| TC-11 | Webhook dengan signature palsu | signature_key acak | Ditolak, status tidak berubah | NFR-03 |
| TC-12 | Penjual mengubah status menjadi Siap | Pesanan Diproses | Pembeli menerima pop-up tanpa refresh dalam ≤ 10 detik | FR-21, FR-23, FR-25 |
| TC-13 | Memberi rating dua kali untuk pesanan yang sama | Pesanan Selesai | Rating kedua ditolak | FR-26 |
| TC-14 | Admin menolak restoran tanpa alasan | Alasan kosong | Ditolak, alasan wajib diisi | FR-36, FR-40 |
| TC-15 | Filter laporan penjual per bulan | Bulan berjalan | Total sesuai jumlah pesanan Selesai di database | FR-32 |
| TC-16 | Buka halaman pembeli di layar 360 px | DevTools mode HP | Tidak ada scroll horizontal, tombol bisa ditekan | NFR-08 |

## Asumsi & batasan

**Asumsi:**
- Dine-in berarti pembeli sudah berada di restoran dan mengisi nomor meja secara manual (tanpa scan QR).
- Tipe pesanan dipilih per restoran, karena restoran dalam platform bisa berada di lokasi yang berbeda.
- Semua pembayaran hanya simulasi di Midtrans Sandbox. Tidak ada uang sungguhan yang berpindah.
- Pesanan yang ditolak setelah dibayar tidak di-refund lewat API. Pesanan itu hanya diberi status Dibatalkan dengan catatan "refund simulasi".
- Satu akun penjual mengelola tepat satu restoran.
- Tidak ada verifikasi dokumen usaha. Approval cukup berdasarkan data profil restoran.

**Batasan:**
- Waktu pengerjaan 7 hari dengan 3 orang, sehingga requirement Could hanya dikerjakan bila semua Must dan Should selesai.
- Webhook Midtrans tidak bisa menjangkau localhost. Saat development, gunakan tunnel (misalnya ngrok) atau tombol cek status (FR-17).
- Notifikasi browser (Web Push) hanya berjalan di HTTPS atau localhost dan harus diizinkan oleh pengguna. Jika ditolak, pengguna tetap menerima notifikasi in-app.

**Pertanyaan terbuka:**
- ☐ Nama aplikasi?
- ☐ Apakah aplikasi perlu di-deploy (hosting) untuk demo, atau cukup berjalan lokal?
- ☐ Pop-up real-time memakai polling (lebih cepat dibuat) atau WebSocket lewat Laravel Reverb (lebih real-time)?

## Timeline & pembagian tugas

Semua requirement Must ditargetkan selesai di Hari 5. Hari 6 untuk Should, dan Hari 7 untuk testing dan menyiapkan artefak pengumpulan. Setiap anggota melakukan commit dari akun GitHub masing-masing agar kontribusinya terlihat jelas.

Pembagian peran:
- **Anggota A, backend & pembayaran:** skema database, checkout, Midtrans, status pesanan.
- **Anggota B, modul penjual & super admin:** restoran, menu, approval, laporan.
- **Anggota C, frontend pembeli & notifikasi:** layout, katalog, keranjang, notifikasi, rating.

| Hari | Anggota A | Anggota B | Anggota C | Hasil akhir hari |
|---|---|---|---|---|
| 1 | Setup repo, migration semua tabel, model dan relasi | Auth multi-peran, middleware, seeder super admin | Layout utama, komponen UI dasar dengan Bootstrap 5 | Proyek berjalan, bisa login sesuai peran |
| 2 | Seeder dan factory data demo | Registrasi restoran, approval admin, CRUD menu | Halaman katalog, detail restoran, pencarian | Menu penjual tampil di katalog |
| 3 | Logika checkout: transaksi + pecah pesanan per restoran | Toggle buka/tutup, kategori, manajemen pengguna | Keranjang multi-restoran, halaman checkout | Checkout membuat pesanan di database |
| 4 | Integrasi Midtrans Snap, webhook, verifikasi signature, kedaluwarsa | Halaman pesanan masuk, terima/tolak, ubah status | Halaman status dan riwayat pesanan pembeli | Pesan → bayar Sandbox → diproses penjual |
| 5 | Cek status manual, event pemicu notifikasi | Dashboard per peran, laporan penjual dan laporan platform | Notifikasi in-app (pop-up + lonceng), rating dan ulasan | Semua Must selesai |
| 6 | Web Push, perbaikan bug backend | Grafik dashboard, polish admin | Responsif 360 px, polish UI | Should selesai |
| 7 | Testing end-to-end, export database.sql, README instalasi | Eksekusi rencana pengujian, screenshot semua halaman | Rekam video demo 5–10 menit | Siap dikumpulkan dan didemokan |

Skenario video demo (5–10 menit, juga dipakai saat presentasi): penjual mendaftar → admin menyetujui → pembeli memesan dari 2 restoran (1 dine-in, 1 takeaway) → bayar dengan QRIS Sandbox → penjual memproses → pembeli menerima pop-up hingga Selesai → pembeli memberi rating → laporan penjual dan admin ikut terbarui.

## Artefak pengumpulan

Semua artefak dikumpulkan dalam struktur folder yang ditentukan dosen. Laporan PDF dikerjakan terpisah setelah aplikasi selesai, dengan PRD ini sebagai bahan Bab I–III.
- ☐ Source code lengkap di GitHub, disertai README.md (cara instalasi, akun demo, konfigurasi Midtrans Sandbox)
- ☐ Database MySQL (database.sql) beserta ERD
- ☐ Use case diagram dan activity diagram
- ☐ Screenshot setiap halaman aplikasi
- ☐ Laporan Final Project (PDF)
- ☐ Video demo 5–10 menit
- ☐ Aplikasi siap dipresentasikan dan didemokan secara langsung

```
FINAL_PROJECT_WEB_FRAMEWORK/
├── 01_SOURCE_CODE/    (aplikasi-web/)
├── 02_DATABASE/       (database.sql, ERD.png)
├── 03_DOKUMENTASI/    (UseCase.png, ActivityDiagram.png, Screenshot/)
├── 04_LAPORAN/        (Laporan_Final_Project.pdf)
├── 05_VIDEO_DEMO/     (Video_Demo.mp4)
└── README.md
```
