import { chromium } from 'playwright';
const b = await chromium.launch();
const p = await b.newPage();
await p.goto('http://127.0.0.1:8000/dashboard/bookings', { waitUntil: 'networkidle' });
console.log('url', p.url());
console.log('email count', await p.locator('#email').count());
console.log('body head', (await p.content()).slice(0, 300));
await b.close();
