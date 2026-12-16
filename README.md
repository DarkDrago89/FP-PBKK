# Final Project Web Framework: PesanYuk (FOODORDER)

Platform web pemesanan makanan multi-restoran dengan pembayaran Midtrans Snap Sandbox.

```
FP-PBKK/
├── 01_SOURCE_CODE/aplikasi-web/   Aplikasi Laravel (lihat README di dalamnya untuk instalasi & akun demo)
├── 02_DATABASE/                   database.sql dan ERD.png
├── 03_DOKUMENTASI/                UseCase.png, ActivityDiagram.png, Screenshot/
├── 04_LAPORAN/                    Laporan_Final_Project.pdf
├── 05_VIDEO_DEMO/                 Video_Demo.mp4, Video_Demo_Thumbnail.png, README.md (link YouTube & daftar bab)
├── docs/                          PRD.md dan PRD.pdf (dokumen kebutuhan produk)
└── README.md
```

Rincian kebutuhan aplikasi ada di [docs/PRD.md](docs/PRD.md) dan [docs/PRD.pdf](docs/PRD.pdf). Website deploy: https://fp-pbkk.wasmer.app (repositori buat deploy: https://github.com/Miko-a/FP-PBKK)

## Video demo

[![Thumbnail video demo PesanYuk, klik untuk menonton di YouTube](05_VIDEO_DEMO/Video_Demo_Thumbnail.png)](https://youtu.be/GDTPAZo1wTk)

Tonton di YouTube: <https://youtu.be/GDTPAZo1wTk> (9 menit 1 detik). Daftar bab dengan timestamp ada di [05_VIDEO_DEMO/README.md](05_VIDEO_DEMO/README.md).

## Status artefak

- [x] Source code aplikasi (`01_SOURCE_CODE/aplikasi-web`)
- [x] `02_DATABASE/database.sql`: dump MySQL (18 tabel + data demo), lihat `02_DATABASE/README.md`
- [x] `02_DATABASE/ERD.png`
- [x] Use case & activity diagram (`03_DOKUMENTASI/`)
- [x] Screenshot setiap halaman (`03_DOKUMENTASI/Screenshot/`, daftar di `03_DOKUMENTASI/README.md`)
- [ ] Laporan PDF
- [x] Video demo 9 menit 1 detik (`05_VIDEO_DEMO/Video_Demo.mp4`, juga di [YouTube](https://youtu.be/GDTPAZo1wTk))

## Skenario demo

Penjual mendaftar → admin menyetujui → pembeli memesan dari 2 restoran (1 dine-in, 1 takeaway) →
bayar QRIS Sandbox → penjual memproses → pembeli menerima pop-up hingga Selesai → pembeli memberi rating →
laporan penjual dan admin ikut terbarui.
