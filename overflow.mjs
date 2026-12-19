import { chromium } from 'playwright';
const base = 'http://127.0.0.1:8000';
const paths = ['/', '/h/al-manara-makkah', '/h/al-manara-makkah/rooms', '/h/al-manara-makkah/rooms/2'];
const browser = await chromium.launch();
const ctx = await browser.newContext({ viewport: { width: 390, height: 844 } });
const page = await ctx.newPage();
for (const p of paths) {
  await page.goto(base + p, { waitUntil: 'networkidle' });
  await page.waitForTimeout(600);
  const res = await page.evaluate(() => {
    const vw = document.documentElement.clientWidth;
    const out = [];
    document.querySelectorAll('*').forEach(el => {
      const r = el.getBoundingClientRect();
      if (r.width > vw + 2 || r.right > vw + 2) {
        out.push({ tag: el.tagName.toLowerCase(), cls: (el.className || '').toString().slice(0, 60), w: Math.round(r.width), right: Math.round(r.right) });
      }
    });
    return { vw, scrollW: document.documentElement.scrollWidth, offenders: out.slice(0, 12) };
  });
  console.log(p, 'scrollW=', res.scrollW, 'vw=', res.vw);
  res.offenders.forEach(o => console.log('   ', o.tag, '.' + o.cls, 'w=' + o.w, 'right=' + o.right));
}
await browser.close();
