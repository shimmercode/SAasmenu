#!/usr/bin/env node
/**
 * Real Chromium / Playwright 45-Screenshot Staging Audit Script
 *
 * Usage on Staging machine with Playwright installed:
 *   node scripts/playwright-staging-audit.mjs \
 *     --tenant5-url=https://t5.staging.example.com/menu \
 *     --tenant7-url=https://t7.staging.example.com/menu \
 *     --tenant12-url=https://t12.staging.example.com/menu \
 *     --preview-base=https://preview.staging.example.com \
 *     --saas-base=https://staging.example.com \
 *     --out-dir=/tmp/saasmenu-playwright-report
 */

import fs from 'node:fs';
import path from 'node:path';

let chromium;
try {
  ({ chromium } = await import('playwright'));
} catch {
  console.error('BLOCKED: playwright package is not installed in this environment.');
  process.exit(2);
}

const getArg = (name, fallback = '') =>
  process.argv.find(a => a.startsWith(`--${name}=`))?.split('=')[1] || fallback;

const tenant5Url = getArg('tenant5-url');
const tenant7Url = getArg('tenant7-url');
const tenant12Url = getArg('tenant12-url');
const previewBase = getArg('preview-base').replace(/\/$/, '');
const saasBase = getArg('saas-base').replace(/\/$/, '');
const outDir = path.resolve(getArg('out-dir', '/tmp/saasmenu-playwright-report'));

if (!tenant5Url || !tenant7Url || !tenant12Url || !previewBase || !saasBase) {
  console.error('Missing required URL flags (--tenant5-url, --tenant7-url, --tenant12-url, --preview-base, --saas-base).');
  process.exit(1);
}

fs.mkdirSync(path.join(outDir, 'screenshots'), { recursive: true });

const VP = {
  360: { width: 360, height: 800, hasTouch: true, isMobile: true },
  390: { width: 390, height: 844, hasTouch: true, isMobile: true },
  768: { width: 768, height: 1024, hasTouch: true, isMobile: false },
  1440: { width: 1440, height: 900, hasTouch: false, isMobile: false },
};

const matrix = [];
const addPriorityTheme = (slug, url) => {
  for (const w of [360, 390, 768, 1440]) {
    matrix.push({ id: matrix.length + 1, label: `${slug} (${w}px)`, url, vp: w, touchCheck: false, reducedMotion: false });
  }
  matrix.push({ id: matrix.length + 1, label: `${slug} (touch-390px)`, url, vp: 390, touchCheck: true, reducedMotion: false });
  matrix.push({ id: matrix.length + 1, label: `${slug} (reduced-motion)`, url, vp: 1440, touchCheck: false, reducedMotion: true });
};

addPriorityTheme('theme-05', tenant5Url);
addPriorityTheme('theme-07', tenant7Url);
addPriorityTheme('theme-12', tenant12Url);

const otherThemes = ['01','02','03','04','06','08','09','10','11','13','14','15','16'];
for (const id of otherThemes) {
  matrix.push({ id: matrix.length + 1, label: `theme-${id} (1440px)`, url: `${previewBase}/theme-${id}.html`, vp: 1440, touchCheck: false, reducedMotion: false });
}
for (const [id, vp] of [['01', 390], ['02', 390], ['03', 768], ['04', 390], ['14', 390], ['15', 390], ['16', 390], ['16', 768], ['13', 390]]) {
  matrix.push({ id: matrix.length + 1, label: `theme-${id} (${vp}px)`, url: `${previewBase}/theme-${id}.html`, vp, touchCheck: vp === 390, reducedMotion: false });
}
for (const vp of [360, 768, 1440]) {
  matrix.push({ id: matrix.length + 1, label: `gallery (${vp}px)`, url: `${previewBase}/gallery.html`, vp, touchCheck: vp === 360, reducedMotion: false });
}
matrix.push({ id: matrix.length + 1, label: 'saas-health (1440px)', url: `${saasBase}/`, vp: 1440, touchCheck: false, reducedMotion: false });
matrix.push({ id: matrix.length + 1, label: 'saas-404-unknown (390px)', url: `${saasBase}/nonexistent-route-verify`, vp: 390, touchCheck: false, reducedMotion: false, allow404: true });

if (matrix.length !== 45) {
  throw new Error(`Expected exactly 45 matrix cases, got ${matrix.length}`);
}

const browser = await chromium.launch({ headless: true });
const results = [];

for (const item of matrix) {
  const vpSpec = VP[item.vp];
  const context = await browser.newContext({
    viewport: { width: vpSpec.width, height: vpSpec.height },
    hasTouch: vpSpec.hasTouch,
    isMobile: vpSpec.isMobile,
    reducedMotion: item.reducedMotion ? 'reduce' : 'no-preference',
  });
  const page = await context.newPage();

  const consoleErrors = [];
  const networkFailures = [];
  const notFoundUrls = [];
  page.on('console', msg => { if (msg.type() === 'error') consoleErrors.push(msg.text()); });
  page.on('pageerror', err => consoleErrors.push(String(err)));
  page.on('requestfailed', req => networkFailures.push(`${req.url()} (${req.failure()?.errorText || 'failed'})`));
  page.on('response', res => {
    if (res.status() === 404) notFoundUrls.push(res.url());
    else if (res.status() >= 500) networkFailures.push(`${res.url()} (HTTP ${res.status()})`);
  });

  await page.addInitScript(() => {
    window.__cls = 0;
    new PerformanceObserver((list) => {
      for (const entry of list.getEntries()) {
        if (!entry.hadRecentInput) window.__cls += entry.value;
      }
    }).observe({ type: 'layout-shift', buffered: true });
  });

  const t0 = performance.now();
  let renderOk = true;
  try {
    await page.goto(item.url, { waitUntil: 'networkidle', timeout: 30000 });
  } catch (e) {
    renderOk = false;
    consoleErrors.push(String(e));
  }
  const elapsedMs = Math.round(performance.now() - t0);

  let touchResult = 'N/A';
  if (item.touchCheck && renderOk) {
    const firstCard = page.locator('button, .menu-card, .dish-card, [role="button"], a').first();
    if (await firstCard.count()) {
      const box = await firstCard.boundingBox();
      touchResult = box && box.height >= 36 ? `OK (${Math.round(box.width)}x${Math.round(box.height)})` : 'SMALL_TARGET';
    }
  }

  const metrics = await page.evaluate(() => ({
    cls: Number((window.__cls || 0).toFixed(4)),
    overflow: document.documentElement.scrollWidth > window.innerWidth,
    reducedMotionMatch: window.matchMedia('(prefers-reduced-motion: reduce)').matches,
  }));

  const shotName = `${String(item.id).padStart(2, '0')}-${item.label.replace(/[^a-z0-9-]+/gi, '_')}.png`;
  await page.screenshot({ path: path.join(outDir, 'screenshots', shotName), fullPage: true });
  await context.close();

  const passed = renderOk
    && consoleErrors.length === 0
    && networkFailures.length === 0
    && (item.allow404 || notFoundUrls.length === 0)
    && !metrics.overflow
    && metrics.cls <= 0.1;

  results.push({
    id: item.id,
    label: item.label,
    url: item.url,
    viewport: `${vpSpec.width}x${vpSpec.height}`,
    elapsedMs,
    status: passed ? 'PASS' : 'FAIL',
    consoleErrors,
    networkFailures,
    notFoundCount: notFoundUrls.length,
    cls: metrics.cls,
    responsiveOverflow: metrics.overflow,
    touch: touchResult,
    reducedMotion: item.reducedMotion ? (metrics.reducedMotionMatch ? 'ACTIVE' : 'INACTIVE') : 'no-preference',
    screenshot: shotName,
  });
}

await browser.close();
fs.writeFileSync(path.join(outDir, 'report.json'), JSON.stringify(results, null, 2));
const passCount = results.filter(r => r.status === 'PASS').length;
console.log(`Playwright audit finished: ${passCount}/${results.length} PASS -> ${outDir}`);
if (passCount !== results.length) process.exit(1);
