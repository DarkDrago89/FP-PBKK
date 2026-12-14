// Ambil screenshot setiap halaman PesanYuk dengan menjalankan alur demo sungguhan.
const puppeteer = require('puppeteer-core');
const { execFileSync } = require('child_process');
const fs = require('fs'); const path = require('path');

const APP = 'C:/Users/agill/Documents/Sem_5/PBKK/FP-PBKK/01_SOURCE_CODE/aplikasi-web';
const OUT = 'C:/Users/agill/Documents/Sem_5/PBKK/FP-PBKK/03_DOKUMENTASI/Screenshot';
const BASE = 'http://localhost:8000';
const ids = JSON.parse(process.argv[2]);
const PASS = 'password'; // akun demo dari DatabaseSeeder
fs.mkdirSync(OUT + '/mobile', { recursive: true });

const tinker = code => execFileSync('php', ['artisan', 'tinker', '--execute', code], { cwd: APP, encoding: 'utf8' }).trim();
const HIDE_TOASTS = '#toastStack{display:none!important}';

async function shot(page, name, { toasts = false, full = true } = {}) {
  if (!toasts) await page.addStyleTag({ content: HIDE_TOASTS });
  await page.evaluate(() => document.fonts.ready);
  // Gambar lazy di luar layar tidak dimuat di headless: paksa eager lalu tunggu (maks. 8 detik).
  await page.evaluate(async () => {
    document.querySelectorAll('img[loading="lazy"]').forEach(i => { i.loading = 'eager'; });
    const pending = [...document.images].filter(i => !i.complete).map(i => new Promise(r => { i.onload = i.onerror = r; }));
    await Promise.race([Promise.all(pending), new Promise(r => setTimeout(r, 8000))]);
  });
  await new Promise(r => setTimeout(r, toasts ? 2500 : 400));
  const file = path.join(OUT, name + '.png');
  await page.screenshot({ path: file, fullPage: full });
  console.log('✓', name);
}
async function go(page, url) { await page.goto(BASE + url, { waitUntil: 'networkidle0' }); }
async function login(ctx, email) {
  const page = await ctx.newPage();
  await page.setViewport({ width: 1440, height: 900 });
  await go(page, '/login');
  await page.type('#email', email); await page.type('#password', PASS);
  await Promise.all([page.waitForNavigation({ waitUntil: 'networkidle0' }), page.click('form[action$="/login"] button.btn-primary')]);
  return page;
}

(async () => {
  const browser = await puppeteer.launch({ executablePath: 'C:/Program Files/Google/Chrome/Application/chrome.exe', headless: true, protocolTimeout: 120000, args: ['--no-first-run'] });

  // ---------- Tamu ----------
  const guestCtx = await browser.createBrowserContext();
  const g = await guestCtx.newPage(); await g.setViewport({ width: 1440, height: 900 });
  await go(g, '/'); await shot(g, '01-beranda');
  await go(g, '/?q=nasi#restoran'); await shot(g, '02-beranda-pencarian-menu');
  await go(g, '/?category=7#restoran'); await shot(g, '03-beranda-filter-kategori');
  await go(g, `/restoran/${ids.r1}`); await shot(g, '04-detail-restoran');
  await go(g, '/login'); await shot(g, '05-login');
  await g.type('#email', 'pembeli@pesanyuk.test'); await g.type('#password', 'salahbanget');
  await Promise.all([g.waitForNavigation({ waitUntil: 'networkidle0' }), g.click('form[action$="/login"] button.btn-primary')]);
  await shot(g, '06-login-gagal-validasi');
  await go(g, '/daftar'); await shot(g, '07-daftar-pembeli');
  await go(g, '/daftar/penjual'); await shot(g, '08-daftar-penjual');
  await Promise.all([g.waitForNavigation({ waitUntil: 'networkidle0' }), g.click('form[action$="/daftar/penjual"] button.btn-primary')]);
  await shot(g, '09-daftar-penjual-validasi');
  await guestCtx.close();

  // ---------- Pembeli: keranjang → checkout → pembayaran ----------
  const buyerCtx = await browser.createBrowserContext();
  const b = await login(buyerCtx, 'pembeli@pesanyuk.test');
  for (const [rid, mid, note] of [[ids.r1, ids.m1, 'tidak pedas'], [ids.r2, ids.m2, '']]) {
    await go(b, `/restoran/${rid}`);
    await b.click(`[data-bs-target="#add-${mid}"]`); await new Promise(r => setTimeout(r, 400));
    if (note) await b.type(`#note-${mid}`, note);
    await Promise.all([b.waitForNavigation({ waitUntil: 'networkidle0' }), b.click(`#add-${mid} button.btn-primary`)]);
  }
  await shot(b, '11-tambah-ke-keranjang');
  await go(b, '/keranjang'); await shot(b, '12-keranjang');
  await go(b, '/checkout'); await shot(b, '13-checkout');
  await Promise.all([b.waitForNavigation({ waitUntil: 'networkidle0' }), b.click('form[action$="/checkout"] button.btn-primary')]);
  await shot(b, '14-checkout-validasi-nomor-meja');
  await b.type(`#table-${ids.r1}`, '7');
  await b.click(`label[for="take-${ids.r2}"]`);
  await Promise.all([b.waitForNavigation({ waitUntil: 'networkidle0' }), b.click('form[action$="/checkout"] button.btn-primary')]);
  const code = b.url().split('/').pop();
  // Kunci Midtrans belum diisi: pasang token contoh agar halaman menampilkan tombol bayar (tanpa memanggil Midtrans).
  tinker(`App\\Models\\Transaction::where('code','${code}')->update(['snap_token'=>'contoh-token-sandbox']);`);
  await go(b, `/pembayaran/${code}`); await shot(b, '15-pembayaran-menunggu');
  // Simulasi pembayaran sukses lewat jalur yang sama dengan webhook Midtrans.
  tinker(`app(App\\Services\\PaymentService::class)->markPaid(App\\Models\\Transaction::where('code','${code}')->first(), 'qris');`);
  await go(b, `/pembayaran/${code}`); await shot(b, '16-pembayaran-berhasil');
  const orderId = tinker(`echo App\\Models\\Transaction::where('code','${code}')->first()->orders()->where('restaurant_id', ${ids.r1})->value('id');`);

  // ---------- Penjual: terima & proses pesanan ----------
  const sellerCtx = await browser.createBrowserContext();
  const s = await login(sellerCtx, ids.seller1);
  await shot(s, '20-penjual-dashboard', { toasts: true });
  await go(s, '/penjual/pesanan'); await shot(s, '21-penjual-pesanan-masuk');
  await Promise.all([s.waitForNavigation({ waitUntil: 'networkidle0' }), s.click(`form[action$="/pesanan/${orderId}/terima"] button`)]);
  await shot(s, '22-penjual-pesanan-diproses');
  await Promise.all([s.waitForNavigation({ waitUntil: 'networkidle0' }), s.click(`form[action$="/pesanan/${orderId}/lanjut"] button`)]);
  await go(s, '/penjual/menu'); await shot(s, '23-penjual-kelola-menu');
  await go(s, '/penjual/menu/create'); await shot(s, '24-penjual-tambah-menu');
  await Promise.all([s.waitForNavigation({ waitUntil: 'networkidle0' }), s.click('form[action$="/penjual/menu"] button.btn-primary')]);
  await shot(s, '25-penjual-tambah-menu-validasi');
  await go(s, '/penjual/laporan?period=bulanan'); await shot(s, '26-penjual-laporan-penjualan');
  await go(s, '/penjual/restoran'); await shot(s, '27-penjual-profil-restoran');

  // ---------- Pembeli: lacak, notifikasi, rating ----------
  await go(b, '/dashboard'); await shot(b, '10-pembeli-dashboard-notifikasi', { toasts: true });
  await go(b, `/pesanan/${orderId}`); await shot(b, '17-lacak-pesanan');
  await go(b, '/pesanan'); await shot(b, '18-riwayat-pesanan');
  await go(b, `/pesanan/${ids.reviewOrder}`); await shot(b, '19-beri-rating-ulasan');
  await go(b, '/notifikasi'); await shot(b, '19b-notifikasi');

  // ---------- Penjual yang masih menunggu approval ----------
  const pendCtx = await browser.createBrowserContext();
  const p = await login(pendCtx, ids.pendingSeller);
  await shot(p, '28-penjual-menunggu-approval');

  // ---------- Super admin ----------
  const adminCtx = await browser.createBrowserContext();
  const a = await login(adminCtx, 'admin@pesanyuk.test');
  await shot(a, '30-admin-dashboard');
  await go(a, '/admin/restoran'); await shot(a, '31-admin-approval-restoran');
  await go(a, '/admin/pengguna'); await shot(a, '32-admin-kelola-pengguna');
  await go(a, '/admin/kategori'); await shot(a, '33-admin-kategori-menu');
  await go(a, '/admin/transaksi'); await shot(a, '34-admin-semua-transaksi');
  await go(a, '/admin/laporan?period=bulanan'); await shot(a, '35-admin-laporan-platform');
  // akses ditolak: pembeli membuka halaman admin
  await go(b, '/admin'); await shot(b, '36-akses-ditolak-403');

  // ---------- Tampilan HP (390x844) ----------
  const mobile = async (page, url, name) => {
    await page.setViewport({ width: 390, height: 844, deviceScaleFactor: 2, isMobile: true, hasTouch: true });
    await go(page, url); await shot(page, 'mobile/' + name, { full: false });
  };
  await mobile(b, '/', 'm1-beranda');
  await mobile(b, `/restoran/${ids.r1}`, 'm2-detail-restoran');
  await mobile(b, `/pesanan/${orderId}`, 'm3-lacak-pesanan');
  await mobile(b, '/pesanan', 'm4-riwayat-pesanan');
  await mobile(s, '/penjual/pesanan?tab=semua', 'm5-penjual-pesanan-masuk');
  await mobile(a, '/admin', 'm6-admin-dashboard');

  await browser.close();
})().catch(e => { console.error(e); process.exit(1); });
