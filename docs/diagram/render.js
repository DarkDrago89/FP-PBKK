// Render elemen #diagram dari file HTML menjadi PNG (skala 2x untuk ketajaman).
const puppeteer = require('puppeteer-core');
const path = require('path');
const [, , input, output, width = '1600'] = process.argv;
(async () => {
  const browser = await puppeteer.launch({
    executablePath: 'C:/Program Files/Google/Chrome/Application/chrome.exe',
    headless: true, args: ['--no-first-run', '--disable-gpu'],
  });
  const page = await browser.newPage();
  await page.setViewport({ width: Number(width), height: 1000, deviceScaleFactor: 2 });
  page.on('pageerror', e => console.error('PAGE ERROR', e.message));
  await page.goto('file:///' + path.resolve(input).replace(/\\/g, '/'), { waitUntil: 'networkidle0' });
  await page.waitForFunction('window.__ready === true', { timeout: 30000 });
  await page.evaluate(() => document.fonts.ready);
  const el = await page.$('#diagram');
  await el.screenshot({ path: output, omitBackground: false });
  const box = await el.boundingBox();
  console.log(`${output}: ${Math.round(box.width * 2)}x${Math.round(box.height * 2)} px`);
  await browser.close();
})().catch(e => { console.error(e); process.exit(1); });
