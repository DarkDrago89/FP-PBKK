# Sumber diagram & screenshot

Diagram ditulis sebagai kode supaya mudah direvisi, lalu dirender ke PNG memakai Chrome yang sudah terpasang.

| File | Hasil |
|---|---|
| `erd.html` (Mermaid + ELK) | `02_DATABASE/ERD.png` |
| `usecase.html` (SVG) | `03_DOKUMENTASI/UseCase.png` |
| `activity-main.html` + `activity.js` | `03_DOKUMENTASI/ActivityDiagram.png` |
| `activity-approval.html` + `activity.js` | `03_DOKUMENTASI/ActivityDiagram-Approval.png` |
| `screenshots.js`, `screenshots-extra.js` | `03_DOKUMENTASI/Screenshot/` |

Cara render ulang (butuh Node.js dan Google Chrome):

```bash
npm install
node render.js erd.html ../../02_DATABASE/ERD.png 2200
node render.js usecase.html ../../03_DOKUMENTASI/UseCase.png 1800
node render.js activity-main.html ../../03_DOKUMENTASI/ActivityDiagram.png 1720
node render.js activity-approval.html ../../03_DOKUMENTASI/ActivityDiagram-Approval.png 1400
```

Skrip screenshot menjalankan alur demo sungguhan terhadap `php artisan serve` (port 8000) memakai akun dari
`DatabaseSeeder`. Jalankan setelah `migrate:fresh --seed`. Path di dalam skrip menyesuaikan lokasi proyek.
