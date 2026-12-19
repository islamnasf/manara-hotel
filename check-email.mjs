import { chromium } from 'playwright';
const browser = await chromium.launch();
const page = await (await browser.newContext({ viewport: { width: 1440, height: 900 }, deviceScaleFactor: 3 })).newPage();
await page.goto('http://127.0.0.1:8000/h/al-manara-makkah', { waitUntil: 'networkidle' });
const el = page.locator('footer a[href^="mailto"]').first();
console.log('text:', JSON.stringify(await el.innerText()), 'href:', await el.getAttribute('href'));
await el.screenshot({ path: '/downloads/shots/email-el.png' });
await browser.close();
