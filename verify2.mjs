import { chromium } from 'playwright';
const base = 'http://127.0.0.1:8000';
const browser = await chromium.launch();
const ctx = await browser.newContext({ viewport: { width: 1440, height: 900 } });
const page = await ctx.newPage();
const errors = [];
page.on('pageerror', e => errors.push('PAGEERROR ' + e.message));
page.on('console', m => { if (m.type() === 'error') errors.push('CONSOLE ' + m.text()); });
page.on('response', r => { if (r.status() >= 400) errors.push('HTTP ' + r.status() + ' ' + r.url()); });

// booking flow on the Makkah hotel
await page.goto(base + '/h/al-manara-makkah/rooms/2', { waitUntil: 'networkidle' });
await page.waitForTimeout(1200);
const nameField = page.locator('.booking-panel input[name="guest_name"], .booking-panel input[wire\\:model="guestName"]').first();
await nameField.fill('أحمد سعيد');
await page.locator('.booking-panel input[wire\\:model="guestPhone"], .booking-panel input[name="guest_phone"]').first().fill('+201000000001');
await page.waitForTimeout(500);
await page.locator('.booking-panel button[type=submit]').first().click();
await page.waitForTimeout(3000);
console.log('after submit url:', page.url());
const body = await page.locator('body').innerText();
console.log('has reference:', /[A-Z]{2}[A-Z0-9]{6}/.test(body));
console.log('has whatsapp link:', await page.locator('a[href*="wa.me"]').count());
await page.screenshot({ path: '/downloads/shots/v-booking.png', fullPage: true });
console.log('ERRORS:', errors.length ? errors.join('\n') : 'none');
await browser.close();
