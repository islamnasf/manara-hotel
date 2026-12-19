import { chromium } from 'playwright';
const browser = await chromium.launch();
const page = await browser.newPage({ viewport: { width: 1440, height: 900 } });
const errors = [];
page.on('console', m => { if (m.type() === 'error') errors.push(m.text()); });
page.on('requestfailed', r => errors.push('FAIL ' + r.url()));
await page.goto('http://127.0.0.1:8000/', { waitUntil: 'networkidle' });
const info = await page.evaluate(() => {
  const vw = window.innerWidth;
  const wide = [...document.querySelectorAll('*')].filter(el => el.getBoundingClientRect().width > vw + 2)
    .slice(0, 12).map(el => el.tagName + '.' + (el.className || '').toString().slice(0, 40) + ' w=' + Math.round(el.getBoundingClientRect().width));
  return { vw, scrollW: document.documentElement.scrollWidth, bodyW: document.body.scrollWidth, wide, dir: document.documentElement.dir, heroImg: document.querySelector('.hero-media img')?.currentSrc || null, bg: getComputedStyle(document.body).backgroundColor };
});
console.log(JSON.stringify(info, null, 2));
console.log('errors', errors.slice(0, 8));
await browser.close();
