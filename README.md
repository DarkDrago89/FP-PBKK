# Final Project Web Framework: PesanYuk (FOODORDER)

Platform web pemesanan makanan multi-restoran dengan pembayaran Midtrans Snap Sandbox.

```
FP-PBKK/
├── 01_SOURCE_CODE/aplikasi-web/   Aplikasi Laravel (lihat README di dalamnya untuk instalasi & akun demo)
├── 02_DATABASE/                   database.sql dan ERD.png
├── 03_DOKUMENTASI/                UseCase.png, ActivityDiagram.png, Screenshot/
├── 04_LAPORAN/                    Laporan_Final_Project.pdf
├── 05_VIDEO_DEMO/                 Video_Demo.mp4
├── docs/                          PRD.md dan PRD.pdf (dokumen kebutuhan produk)
└── README.md
```

Rincian kebutuhan aplikasi ada di [docs/PRD.md](docs/PRD.md) dan [docs/PRD.pdf](docs/PRD.pdf).

## Status artefak

- [x] Source code aplikasi (`01_SOURCE_CODE/aplikasi-web`)
- [ ] `02_DATABASE/database.sql`: ekspor dari MySQL setelah pindah dari SQLite (langkahnya ada di README aplikasi)
- [ ] `02_DATABASE/ERD.png`
- [ ] Use case & activity diagram
- [ ] Screenshot setiap halaman
- [ ] Laporan PDF
- [ ] Video demo 5–10 menit

## Skenario demo

Penjual mendaftar → admin menyetujui → pembeli memesan dari 2 restoran (1 dine-in, 1 takeaway) →
bayar QRIS Sandbox → penjual memproses → pembeli menerima pop-up hingga Selesai → pembeli memberi rating →
laporan penjual dan admin ikut terbarui.
