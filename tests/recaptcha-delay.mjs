// Чек delayed reCAPTCHA: до взаємодії скрипт не вантажиться,
// після pointerdown вантажиться і CF7 отримує токен у приховане поле.
import { chromium } from 'playwright';

const BASE = process.env.PBT_BASE_URL || 'http://pbt.local';

const browser = await chromium.launch();
const page = await browser.newPage();
const errors = [];
page.on('pageerror', (e) => errors.push(String(e)));

let recaptchaRequested = false;
page.on('request', (r) => {
  if (/(google\.com|gstatic\.com)\/recaptcha/.test(r.url())) recaptchaRequested = true;
});

await page.goto(BASE + '/', { waitUntil: 'networkidle' });
const beforeInteraction = recaptchaRequested;

// імітуємо першу взаємодію
await page.mouse.move(200, 200);
await page.mouse.down();
await page.mouse.up();

await page.waitForFunction(() => typeof window.grecaptcha !== 'undefined', { timeout: 15000 }).catch(() => {});
// CF7 пише токен у приховане поле _wpcf7_recaptcha_response (може з'явитись із затримкою)
await page.waitForFunction(() => {
  const f = document.querySelector('input[name="_wpcf7_recaptcha_response"]');
  return f && f.value.length > 50;
}, { timeout: 15000 }).catch(() => {});

const result = await page.evaluate(() => {
  const f = document.querySelector('input[name="_wpcf7_recaptcha_response"]');
  return {
    grecaptcha: typeof window.grecaptcha !== 'undefined',
    tokenField: !!f,
    tokenLen: f ? f.value.length : 0,
  };
});

console.log('reCAPTCHA до взаємодії:', beforeInteraction ? 'ВАНТАЖИЛАСЬ (FAIL)' : 'не вантажилась (PASS)');
console.log('після взаємодії:', JSON.stringify(result));
console.log('JS-помилки:', errors.length ? errors : 'немає');
const pass = !beforeInteraction && result.grecaptcha && result.tokenField && result.tokenLen > 50 && errors.length === 0;
console.log(pass ? 'PASS delayed reCAPTCHA' : 'FAIL delayed reCAPTCHA');
await browser.close();
process.exit(pass ? 0 : 1);
