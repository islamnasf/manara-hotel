import { chromium } from 'playwright';
const browser = await chromium.launch();
const page = await (await browser.newContext({ viewport: { width: 1440, height: 900 } })).newPage();
await page.goto('https://manara-hotel.onrender.com/h/al-manara-makkah', { waitUntil: 'networkidle', timeout: 90000 });
for (let i = 0; i < 8; i++) { await page.mouse.wheel(0, 1200); await page.waitForTimeout(350); }
await page.waitForTimeout(1500);
const bad = await page.evaluate(() => Array.from(document.images).filter(i => i.naturalWidth === 0).map(i => i.currentSrc || i.src));
console.log('broken:', bad.length, bad.slice(0,6));
await browser.close();
