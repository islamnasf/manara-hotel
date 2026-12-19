import { chromium } from 'playwright';
const browser = await chromium.launch();
const page = await browser.newPage({ viewport: { width: 1440, height: 900 } });
await page.goto('http://127.0.0.1:8000/', { waitUntil: 'networkidle' });
const r = await page.evaluate(() => {
  const pick = (sel) => { const el = document.querySelector(sel); if (!el) return null; const b = el.getBoundingClientRect(); return { x: Math.round(b.x), y: Math.round(b.y), w: Math.round(b.width), h: Math.round(b.height) }; };
  return {
    wrap: pick('.hero .wrap'), h1: pick('.hero h1'),
    header: pick('.site-header'), bar: pick('.booking-bar-wrap'), bookingbar: pick('.booking-bar'),
    hero: pick('.hero'), docW: document.documentElement.scrollWidth,
  };
});
console.log(JSON.stringify(r, null, 2));
await browser.close();
