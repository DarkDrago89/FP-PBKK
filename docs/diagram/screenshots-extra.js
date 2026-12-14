const puppeteer = require('puppeteer-core');
const { execFileSync } = require('child_process');
const APP = 'C:/Users/agill/Documents/Sem_5/PBKK/FP-PBKK/01_SOURCE_CODE/aplikasi-web';
const OUT = 'C:/Users/agill/Documents/Sem_5/PBKK/FP-PBKK/03_DOKUMENTASI/Screenshot/';
const BASE = 'http://localhost:8000';
const tinker = code => execFileSync('php', ['artisan', 'tinker', '--execute', code], { cwd: APP, encoding: 'utf8' }).trim();
const wait = ms => new Promise(r => setTimeout(r, ms));
async function login(browser, email) {
  const ctx = await browser.createBrowserContext(); const p = await ctx.newPage();
  await p.setViewport({ width: 1440, height: 900 });
  await p.goto(BASE + '/login', { waitUntil: 'networkidle0' });
  await p.type('#email', email); await p.type('#password', 'password');
  await Promise.all([p.waitForNavigation({ waitUntil: 'networkidle0' }), p.click('form[action$="/login"] button.btn-primary')]);
  return p;
}
(async () => {
  const browser = await puppeteer.launch({ executablePath: 'C:/Program Files/Google/Chrome/Application/chrome.exe', headless: true, protocolTimeout: 120000 });
  const hide = p => p.addStyleTag({ content: '#toastStack{display:none!important}' });

  const pend = await login(browser, 'penjual19@pesanyuk.test');
  await hide(pend); await wait(800); await pend.screenshot({ path: OUT + '28-penjual-menunggu-approval.png', fullPage: true }); console.log('✓ 28');

  const b = await login(browser, 'pembeli@pesanyuk.test');
  await b.goto(BASE + '/admin', { waitUntil: 'networkidle0' }); await hide(b); await wait(500);
  await b.screenshot({ path: OUT + '36-akses-ditolak-403.png', fullPage: true }); console.log('✓ 36');
  await b.goto(BASE + '/restoran/9999', { waitUntil: 'networkidle0' }); await hide(b); await wait(500);
  await b.screenshot({ path: OUT + '36b-halaman-tidak-ditemukan-404.png', fullPage: true }); console.log('✓ 36b');

  // Pop-up real-time: pembeli membuka dashboard, penjual menandai pesanan Selesai di sisi server.
  await b.goto(BASE + '/dashboard', { waitUntil: 'networkidle0' });
  await wait(6500); // notifikasi lama muncul sebagai pop-up lalu dibersihkan
  await b.evaluate(() => document.querySelectorAll('#toastStack .toast').forEach(t => t.remove()));
  const orderId = tinker("echo App\\Models\\Order::where('status','siap')->whereHas('transaction', fn($q) => $q->whereHas('user', fn($u) => $u->where('email','pembeli@pesanyuk.test')))->latest('id')->value('id');");
  tinker(`app(App\\Services\\OrderService::class)->advance(App\\Models\\Order::find(${orderId}));`);
  await b.waitForSelector('#toastStack .toast.show', { timeout: 12000 }); await wait(700);
  await b.screenshot({ path: OUT + '37-popup-notifikasi-realtime.png' }); console.log('✓ 37 (pesanan', orderId, '→ Selesai)');
  await b.evaluate(() => document.querySelectorAll('#toastStack .toast').forEach(t => t.remove()));
  await b.click('#bellButton'); await wait(900);
  await b.screenshot({ path: OUT + '38-dropdown-notifikasi.png' }); console.log('✓ 38');
  await browser.close();
})().catch(e => { console.error(e); process.exit(1); });
