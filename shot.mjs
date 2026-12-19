import { chromium } from 'playwright';

const base = process.env.BASE || 'http://127.0.0.1:8000';
const out = process.env.OUT || '/downloads/shots';
const pages = JSON.parse(process.env.PAGES || '[]');
const width = parseInt(process.env.W || '1440', 10);
const height = parseInt(process.env.H || '900', 10);

const browser = await chromium.launch();
const ctx = await browser.newContext({ viewport: { width, height }, deviceScaleFactor: 1 });
const page = await ctx.newPage();
page.setDefaultTimeout(60000);
page.on('pageerror', e => console.log('PAGEERROR', e.message));

async function go(path) {
  await page.goto(base + path, { waitUntil: 'domcontentloaded', timeout: 60000 });
  await page.waitForLoadState('networkidle', { timeout: 25000 }).catch(() => {});
}

for (const p of pages) {
  await go(p.path);
  if (p.login && await page.locator('#email').count()) {
    await page.fill('#email', 'admin@manara.test');
    await page.fill('#password', 'manara2026');
    await Promise.all([
      page.waitForLoadState('domcontentloaded').catch(() => {}),
      page.click('button[type=submit]'),
    ]);
    await page.waitForTimeout(1500);
    await go(p.path);
  }
  await page.addStyleTag({ content: '.reveal{opacity:1!important;transform:none!important}' });
  await page.waitForTimeout(900);
  await page.screenshot({ path: `${out}/${p.name}.png`, fullPage: !!p.full });
  console.log('shot', p.name, page.url());
}
await browser.close();
