import { chromium } from 'playwright';
import fs from 'fs';

const base = 'http://127.0.0.1:8000';
const chapter = process.env.CHAPTER || '1';
const dir = '/downloads/video';
fs.mkdirSync(dir, { recursive: true });

const wait = (ms) => new Promise(r => setTimeout(r, ms));

const browser = await chromium.launch();
const ctx = await browser.newContext({
  viewport: { width: 1280, height: 720 },
  recordVideo: { dir, size: { width: 1280, height: 720 } },
  locale: 'ar-EG',
});
const page = await ctx.newPage();
page.setDefaultTimeout(60000);

// A visible cursor dot so the recording reads as a person using the site.
await ctx.addInitScript(() => {
  const add = () => {
    if (!document.body || document.getElementById('__cursor')) return;
    const dot = document.createElement('div');
    dot.id = '__cursor';
    dot.style.cssText = 'position:fixed;z-index:2147483647;width:14px;height:14px;border-radius:999px;background:rgba(201,168,106,.9);box-shadow:0 0 0 6px rgba(201,168,106,.22);pointer-events:none;transform:translate(-50%,-50%);transition:opacity .3s;opacity:0';
    document.body.appendChild(dot);
    window.addEventListener('mousemove', (e) => {
      dot.style.left = e.clientX + 'px';
      dot.style.top = e.clientY + 'px';
      dot.style.opacity = '1';
    }, { passive: true });
  };
  document.addEventListener('DOMContentLoaded', add);
});

async function smoothScroll(page, distance, duration = 1200) {
  await page.evaluate(async ({ distance, duration }) => {
    const start = window.scrollY;
    const t0 = performance.now();
    await new Promise((resolve) => {
      function step(now) {
        const p = Math.min(1, (now - t0) / duration);
        const ease = p < 0.5 ? 2 * p * p : 1 - Math.pow(-2 * p + 2, 2) / 2;
        window.scrollTo(0, start + distance * ease);
        if (p < 1) requestAnimationFrame(step); else resolve();
      }
      requestAnimationFrame(step);
    });
  }, { distance, duration });
}

async function hoverSlow(page, selector) {
  const el = page.locator(selector).first();
  const box = await el.boundingBox();
  if (!box) return;
  await page.mouse.move(box.x + box.width / 2, box.y + box.height / 2, { steps: 18 });
}

const run = {
  async '1'() {
    await page.goto(base + '/', { waitUntil: 'load' });
    await wait(3200);
    await hoverSlow(page, '.hero-actions .btn-gold');
    await wait(1200);
    await smoothScroll(page, 780, 1500);
    await wait(2200);
    await smoothScroll(page, 700, 1400);
    await wait(2400);
    await smoothScroll(page, 900, 1500);
    await wait(2200);
    await smoothScroll(page, 900, 1500);
    await wait(2200);
    await smoothScroll(page, 800, 1400);
    await wait(1800);
  },

  async '2'() {
    await page.goto(base + '/rooms?check_in=2026-12-22&check_out=2026-12-26&adults=2&children=0', { waitUntil: 'load' });
    await wait(2600);
    await hoverSlow(page, '.result-card:nth-of-type(2)');
    await wait(2200);
    await smoothScroll(page, 520, 1200);
    await wait(2200);
    await page.goto(base + '/rooms/1?check_in=2026-12-22&check_out=2026-12-26', { waitUntil: 'load' });
    await wait(2000);
    await smoothScroll(page, 560, 1300);
    await wait(2600);
  },

  async '3'() {
    await page.goto(base + '/rooms/1?check_in=2026-12-22&check_out=2026-12-24', { waitUntil: 'load' });
    await wait(1800);
    // change the dates so the total changes in front of the viewer
    await page.fill('#bf-in', '2026-12-24');
    await page.dispatchEvent('#bf-in', 'input');
    await wait(1200);
    await page.fill('#bf-out', '2026-12-29');
    await page.dispatchEvent('#bf-out', 'input');
    await wait(2200);
    await page.fill('#bf-name', 'أحمد عبد الرحمن');
    await wait(600);
    await page.fill('#bf-phone', '+966 55 123 4567');
    await wait(600);
    await page.locator('#bf-notes').scrollIntoViewIfNeeded();
    await page.fill('#bf-notes', 'غرفة هادئة بعيد عن المصعد لو ممكن');
    await wait(900);
    await hoverSlow(page, '.booking-panel button[type=submit]');
    await wait(700);
    await page.click('.booking-panel button[type=submit]');
    await page.waitForLoadState('networkidle');
    await wait(2200);
    await smoothScroll(page, 260, 900);
    await wait(1600);
    await page.locator('details summary').click();
    await wait(2600);
  },

  async '4'() {
    const step = async (name, fn) => { try { await fn(); } catch (e) { console.log('STEP FAILED', name, e.message.slice(0, 120)); } };

    await step('login', async () => {
      await page.goto(base + '/login', { waitUntil: 'load' });
      await wait(1500);
      await page.fill('#email', 'admin@manara.test');
      await page.fill('#password', 'manara2026');
      await wait(600);
      await page.click('form[action*="login"] button[type=submit]');
      await page.waitForLoadState('networkidle');
    });
    await wait(2800);
    await step('overview', async () => { await smoothScroll(page, 380, 1100); });
    await wait(1800);

    await step('rooms', async () => {
      await page.goto(base + '/dashboard/rooms', { waitUntil: 'load' });
      await wait(1800);
      await page.locator('button:has-text("تعديل")').first().click();
      await wait(1400);
      const price = page.locator('input[wire\\:model="form.base_price"]').first();
      await price.scrollIntoViewIfNeeded();
      await price.fill('860');
      await wait(800);
      await page.locator('form[wire\\:submit="save"] button[type=submit]').first().click();
      await page.waitForLoadState('networkidle');
      await wait(1200);
    });

    await step('site-price', async () => {
      await page.goto(base + '/rooms/1', { waitUntil: 'load' });
      await wait(2600);
    });

    await step('hotel', async () => {
      await page.goto(base + '/dashboard/hotel', { waitUntil: 'load' });
      await wait(1800);
      const name = page.locator('input[wire\\:model\\.live\\.debounce\\.500ms="form.name_ar"]').first();
      await name.scrollIntoViewIfNeeded();
      await name.fill('فندق المنارة الذهبية أجياد');
      await wait(900);
      await page.locator('button[form="hotel-form"]').first().click();
      await page.waitForLoadState('networkidle');
      await wait(1200);
    });

    await step('site-name', async () => {
      await page.goto(base + '/', { waitUntil: 'load' });
      await wait(2400);
    });

    await step('bookings', async () => {
      await page.goto(base + '/dashboard/bookings', { waitUntil: 'load' });
      await wait(2400);
      await smoothScroll(page, 300, 900);
      await wait(1400);
    });

    await step('calendar', async () => {
      await page.goto(base + '/dashboard/calendar', { waitUntil: 'load' });
      await wait(2200);
      await page.locator('.cal-cell').nth(24).click();
      await wait(2000);
    });
  },

  async '5'() {
    await page.goto(base + '/', { waitUntil: 'load' });
    await wait(2600);
    await hoverSlow(page, '.hero-actions .btn-gold');
    await wait(1800);
    await smoothScroll(page, 2600, 2200);
    await wait(2400);
  },
};

await run[chapter]();
await ctx.close();
await browser.close();
console.log('recorded chapter', chapter);
