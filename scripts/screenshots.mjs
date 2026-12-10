import { chromium } from '@playwright/test';
import { mkdirSync } from 'node:fs';

const base = process.env.BASE_URL || 'http://lucas-web:8000';
const out = 'docs/previews';
mkdirSync(out, { recursive: true });
const browser = await chromium.launch();

for (const [name, width, height] of [['desktop', 1440, 1100], ['mobile', 390, 844]]) {
  const context = await browser.newContext({ viewport: { width, height } });
  const page = await context.newPage();
  await page.goto(`${base}/`);
  await page.screenshot({ path: `${out}/home-${name}.png`, fullPage: true });
  await page.goto(`${base}/meditacoes`);
  await page.screenshot({ path: `${out}/meditacoes-${name}.png`, fullPage: true });
  await page.goto(`${base}/meditacoes/lucas-9`);
  await page.screenshot({ path: `${out}/leitura-${name}.png`, fullPage: true });
  await page.goto(`${base}/evangelho/lucas-9`);
  await page.screenshot({ path: `${out}/evangelho-${name}.png`, fullPage: true });
  await context.close();
}

const admin = await browser.newContext({ viewport: { width: 1440, height: 1100 } });
const page = await admin.newPage();
await page.goto(`${base}/admin/login`);
await page.screenshot({ path: `${out}/admin-login.png`, fullPage: true });
await admin.close();
await browser.close();
console.log('Capturas geradas em docs/previews/.');
