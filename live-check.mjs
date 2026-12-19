import { chromium } from 'playwright';
const base = 'https://manara-hotel.onrender.com';
const browser = await chromium.launch();
const ctx = await browser.newContext({ viewport: { width: 1440, height: 900 } });
const page = await ctx.newPage();
const errors = [];
page.on('pageerror', e => errors.push('PAGEERROR ' + e.message));
page.on('console', m => { if (m.type() === 'error') errors.push('CONSOLE ' + m.text().slice(0,120)); });
page.on('response', r => { if (r.status() >= 400) errors.push('HTTP ' + r.status() + ' ' + r.url()); });
const shots = [['/', 'live-company', true], ['/h/al-manara-makkah', 'live-hotel', false], ['/h/al-manara-makkah/rooms/2', 'live-room', false]];
for (const [p, name, full] of shots) {
  await page.goto(base + p, { waitUntil: 'networkidle', timeout: 90000 });
  await page.addStyleTag({ content: '.reveal{opacity:1!important;transform:none!important}' });
  await page.waitForTimeout(1200);
  await page.screenshot({ path: `/downloads/shots/${name}.png`, fullPage: full });
  const imgs = await page.evaluate(() => Array.from(document.images).filter(i => !i.complete || i.naturalWidth === 0).length);
  console.log(name, 'brokenImages=', imgs);
}
console.log('ERRORS:', errors.length ? errors.slice(0,8).join(' | ') : 'none');
await browser.close();
