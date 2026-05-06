// Функціональний смоук нових vanilla-скриптів теми pbt на локалці
import { chromium } from 'playwright';

const BASE = process.env.PBT_BASE_URL || 'http://pbt.local';

const results = [];
const ok = (name, cond, extra = '') => results.push(`${cond ? 'PASS' : 'FAIL'} ${name}${extra ? ' — ' + extra : ''}`);

const browser = await chromium.launch();

async function newPage(ctx) {
  const page = await ctx.newPage();
  page.errors = [];
  page.on('pageerror', e => page.errors.push('pageerror: ' + e.message));
  page.on('console', m => { if (m.type() === 'error') page.errors.push('console: ' + m.text()); });
  return page;
}

// ---------- Desktop ----------
const desktop = await browser.newContext({ viewport: { width: 1440, height: 900 } });
let page = await newPage(desktop);
await page.goto(BASE + '/', { waitUntil: 'domcontentloaded' }); await page.waitForTimeout(1500);

// pbtSlide helper експортований
ok('pbtSlide helper', await page.evaluate(() => typeof window.pbtSlide === 'object'));

// jQuery відсутній
ok('jQuery відсутній', await page.evaluate(() => typeof window.jQuery === 'undefined'));

// FAQ акордеон: відкрити 2-ге питання, 1-ше має закритись
const faqHeads = page.locator('.faq-item__head');
if (await faqHeads.count() >= 2) {
  await faqHeads.nth(1).click();
  await page.waitForTimeout(350);
  const state = await page.evaluate(() => {
    const items = document.querySelectorAll('.faq-item');
    const second = items[1];
    const body = second.querySelector('.faq-item__body');
    return {
      secondOpen: second.classList.contains('is-open'),
      secondVisible: body && getComputedStyle(body).display !== 'none',
      openCount: document.querySelectorAll('.faq-item.is-open').length,
      icon: second.querySelector('.faq-item__icon')?.textContent,
    };
  });
  ok('FAQ: 2-ге відкрилось', state.secondOpen && state.secondVisible, JSON.stringify(state));
  ok('FAQ: відкрите лише одне', state.openCount === 1);
  await faqHeads.nth(1).click();
  await page.waitForTimeout(350);
  ok('FAQ: закрилось повторним кліком', await page.evaluate(() =>
    document.querySelectorAll('.faq-item.is-open').length === 0));
} else {
  ok('FAQ: знайдено елементи', false, 'faq-item__head < 2');
}

// Попап: відкрити кнопкою в хедері, закрити хрестиком, потім Esc
await page.locator('.header .popup-form-open').first().click();
await page.waitForTimeout(200);
ok('Попап відкрився', await page.evaluate(() =>
  document.getElementById('contactPopup').classList.contains('is-active') &&
  document.body.style.overflow === 'hidden'));
await page.locator('.contact-popup__close').click();
await page.waitForTimeout(200);
ok('Попап закрився хрестиком', await page.evaluate(() =>
  !document.getElementById('contactPopup').classList.contains('is-active') &&
  document.body.style.overflow === ''));
await page.locator('.header .popup-form-open').first().click();
await page.waitForTimeout(200);
await page.keyboard.press('Escape');
await page.waitForTimeout(200);
ok('Попап закрився по Esc', await page.evaluate(() =>
  !document.getElementById('contactPopup').classList.contains('is-active')));

// SEO-текст "Читати більше"
const readMore = page.locator('.read-more-btn');
if (await readMore.count()) {
  await readMore.scrollIntoViewIfNeeded();
  await readMore.click();
  ok('SEO-текст розгорнувся', await page.evaluate(() =>
    document.querySelector('.seo-text-container').classList.contains('expanded')));
} else {
  ok('SEO-текст: кнопка є', false);
}

ok('Головна: 0 JS-помилок', page.errors.length === 0, page.errors.join(' | '));

// ---------- Товар: галерея ----------
page = await newPage(desktop);
await page.goto(BASE + '/products/gogo-laundry-dosing-system/', { waitUntil: 'domcontentloaded' }); await page.waitForTimeout(1500);
await page.waitForTimeout(500);
const swiperState = await page.evaluate(() => {
  const main = document.querySelector('.product-gallery__main');
  return {
    swiperDefined: typeof Swiper !== 'undefined',
    glightboxDefined: typeof GLightbox !== 'undefined',
    initialized: !!(main && main.swiper),
    slides: main ? main.querySelectorAll('.swiper-slide').length : 0,
  };
});
ok('Swiper ініціалізований (1 раз, main.swiper існує)', swiperState.initialized, JSON.stringify(swiperState));
ok('GLightbox завантажений', swiperState.glightboxDefined);
ok('Товар: 0 JS-помилок', page.errors.length === 0, page.errors.join(' | '));

// ---------- Мобільний: бургер + футер-акордеон ----------
const mobile = await browser.newContext({ viewport: { width: 390, height: 844 } });
page = await newPage(mobile);
await page.goto(BASE + '/', { waitUntil: 'domcontentloaded' }); await page.waitForTimeout(1500);

await page.locator('#burger-btn').click();
await page.waitForTimeout(400);
ok('Бургер: меню відкрилось', await page.evaluate(() => {
  const m = document.getElementById('mobile-menu');
  return m.classList.contains('is-open') && getComputedStyle(m).display !== 'none' &&
    document.body.classList.contains('menu-open');
}));
await page.locator('#burger-btn').click();
await page.waitForTimeout(400);
ok('Бургер: меню закрилось', await page.evaluate(() => {
  const m = document.getElementById('mobile-menu');
  return !m.classList.contains('is-open') && getComputedStyle(m).display === 'none';
}));

// Футер-акордеон
const footerToggle = page.locator('.footer-menu__toggle').first();
await footerToggle.scrollIntoViewIfNeeded();
const bodyHiddenBefore = await page.evaluate(() =>
  getComputedStyle(document.querySelector('.footer-menu__body')).display === 'none');
await footerToggle.click();
await page.waitForTimeout(300);
const bodyShownAfter = await page.evaluate(() =>
  getComputedStyle(document.querySelector('.footer-menu__body')).display !== 'none');
ok('Футер-акордеон: закритий на мобілці, відкривається кліком', bodyHiddenBefore && bodyShownAfter,
  `before hidden=${bodyHiddenBefore}, after shown=${bodyShownAfter}`);

ok('Мобільна головна: 0 JS-помилок', page.errors.length === 0, page.errors.join(' | '));

await browser.close();
console.log(results.join('\n'));
const fails = results.filter(r => r.startsWith('FAIL')).length;
console.log(`\n${results.length - fails}/${results.length} PASS`);
process.exit(fails ? 1 : 0);
