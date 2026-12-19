import { chromium } from 'playwright';
const base = 'http://127.0.0.1:8000';
const browser = await chromium.launch();
const ctx = await browser.newContext({ viewport: { width: 1440, height: 900 } });
const page = await ctx.newPage();
const errors = [];
page.on('pageerror', e => errors.push('PAGEERROR ' + e.message));
page.on('console', m => { if (m.type() === 'error') errors.push('CONSOLE ' + m.text()); });
page.on('response', r => { if (r.status() >= 400) errors.push('HTTP ' + r.status() + ' ' + r.url()); });

// login
await page.goto(base + '/login', { waitUntil: 'domcontentloaded' });
await page.fill('#email', 'admin@manara.test');
await page.fill('#password', 'manara2026');
await Promise.all([page.waitForLoadState('domcontentloaded'), page.click('button[type=submit]')]);
console.log('after login:', page.url());

// rooms for current hotel (Makkah)
await page.goto(base + '/dashboard/rooms', { waitUntil: 'networkidle' });
let cards = await page.locator('.dash-card .dash-room, .dash-room-row, [wire\\:key]').count();
let body = await page.locator('body').innerText();
console.log('makkah rooms page has "غرفة مجموعة بستة أسرّة":', body.includes('بستة أسرّة'));
await page.screenshot({ path: '/downloads/shots/v-rooms-makkah.png' });

// switch to Madinah
await Promise.all([
  page.waitForLoadState('domcontentloaded').catch(() => {}),
  page.selectOption('select[name="hotel_id"]', { index: 1 }),
]);
await page.waitForTimeout(800);
await page.goto(base + '/dashboard/rooms', { waitUntil: 'networkidle' });
body = await page.locator('body').innerText();
console.log('madinah rooms page has "غرفة توأم":', body.includes('غرفة توأم'), '| has 6-bed:', body.includes('بستة أسرّة'));
await page.screenshot({ path: '/downloads/shots/v-rooms-madinah.png' });

// overview shows madinah
await page.goto(base + '/dashboard', { waitUntil: 'networkidle' });
body = await page.locator('body').innerText();
console.log('overview mentions madinah:', body.includes('المدينة'));
await page.screenshot({ path: '/downloads/shots/v-overview-madinah.png' });

// back to makkah
await page.goto(base + '/dashboard/rooms', { waitUntil: 'networkidle' });
await Promise.all([
  page.waitForLoadState('domcontentloaded').catch(() => {}),
  page.selectOption('select[name="hotel_id"]', { index: 0 }),
]);
await page.waitForTimeout(800);
await page.goto(base + '/dashboard/rooms', { waitUntil: 'networkidle' });
body = await page.locator('body').innerText();
console.log('back to makkah (6-bed visible):', body.includes('بستة أسرّة'));

// public pages
for (const p of ['/', '/h/al-manara-makkah', '/h/al-manara-madinah']) {
  const r = await page.goto(base + p, { waitUntil: 'networkidle' });
  console.log(p, r.status());
}
console.log('ERRORS:', errors.length ? errors.join('\n') : 'none');
await browser.close();
