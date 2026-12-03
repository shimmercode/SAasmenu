/**
 * Generates static prototype pages (prototypes/<theme-id>/index.html) from the
 * shared fixture. Prototypes mirror the V2 PHP views (same classes + data attrs)
 * and run the real theme bundles via the Vite dev server.
 * Usage: npm run prototypes  (then npm run dev)
 */
import { readFileSync, writeFileSync, mkdirSync } from "node:fs";
import { dirname, join } from "node:path";
import { fileURLToPath } from "node:url";

const root = join(dirname(fileURLToPath(import.meta.url)), "..");
const fixturePath = join(root, "tests", "fixtures", "sample-menu.json");
const menu = JSON.parse(readFileSync(fixturePath, "utf8"));

const THEMES = ["dark-luxury", "contemporary-minimal", "warm-craft"];
const PREFIX = { "dark-luxury": "dl", "contemporary-minimal": "cm", "warm-craft": "wc" };

function esc(value) {
  return String(value ?? "")
    .replaceAll("&", "&amp;")
    .replaceAll("<", "&lt;")
    .replaceAll(">", "&gt;")
    .replaceAll('"', "&quot;");
}

function faDigits(value) {
  return String(value).replace(/[0-9]/g, (d) => "۰۱۲۳۴۵۶۷۸۹"[Number(d)]);
}

function formatPrice(amount, currency) {
  const grouped = new Intl.NumberFormat("fa-IR").format(amount);
  return `${faDigits(grouped)} ${currency.symbol}`;
}

function pad2(n) {
  return faDigits(String(n).padStart(2, "0"));
}

function imgTag(image, fallbackAlt, w = 800, h = 600) {
  if (!image) return "";
  return `<img src="${esc(image.src)}" alt="${esc(image.alt || fallbackAlt)}" width="${image.width || w}" height="${image.height || h}" loading="lazy">`;
}

function renderPrototype(themeId) {
  const p = PREFIX[themeId];
  const manifest = JSON.parse(readFileSync(join(root, "src", "themes", themeId, "theme.json"), "utf8"));
  const config = manifest.defaultConfig ?? {};
  const restaurant = menu.restaurant;
  const currency = restaurant.currency;
  const showPrices = menu.settings.showPrices;
  const orderingEnabled = menu.settings.orderingEnabled;
  const visible = menu.categories.filter((c) => c.isVisible);
  const featured = menu.categories.flatMap((c) => c.products).filter((pr) => pr.isFeatured);

  // ---- navigation ----
  let navHtml = "";
  if (themeId === "dark-luxury") {
    navHtml = `<nav class="${p}-nav" aria-label="دسته‌بندی‌ها"><ul class="${p}-nav__list">${visible
      .map((c, i) => `<li><button type="button" class="${p}-nav__link${i === 0 ? " is-active" : ""}" data-category-link="${esc(c.id)}" aria-current="${i === 0 ? "true" : "false"}"><span class="${p}-nav__num" aria-hidden="true">${pad2(i + 1)}</span>${esc(c.name)}</button></li>`)
      .join("")}</ul></nav>`;
  } else if (themeId === "contemporary-minimal") {
    navHtml = `<nav class="${p}-index" aria-label="دسته‌بندی‌ها">${visible
      .map((c, i) => `<button type="button" class="${p}-index__item${i === 0 ? " is-active" : ""}" data-category-link="${esc(c.id)}" aria-current="${i === 0 ? "true" : "false"}"><span class="${p}-index__num" aria-hidden="true">${pad2(i + 1)}</span><span>${esc(c.name)}</span></button>`)
      .join("")}</nav>`;
  } else {
    navHtml = `<nav class="${p}-nav" aria-label="دسته‌بندی‌ها"><ul class="${p}-nav__list">${visible
      .map((c, i) => `<li><button type="button" class="${p}-nav__link${i === 0 ? " is-active" : ""}" data-category-link="${esc(c.id)}" aria-current="${i === 0 ? "true" : "false"}">${esc(c.name)}</button></li>`)
      .join("")}</ul></nav>`;
  }

  // ---- featured ----
  const featuredHtml = featured
    .map((pr) => {
      const price = showPrices ? `<span class="${p}-featured__price">${esc(formatPrice(pr.price, currency))}</span>` : "";
      const add = orderingEnabled && pr.isAvailable ? `<button type="button" class="${p}-item__add" data-cart-add="${esc(pr.id)}">افزودن</button>` : "";
      const open = `<button type="button" class="${p}-item__open" data-product-open="${esc(pr.id)}">جزئیات</button>`;
      const desc = pr.description ? `<p class="${p}-featured__description">${esc(pr.description)}</p>` : "";
      if (themeId === "dark-luxury") {
        return `<article class="${p}-featured__card" data-reveal><figure class="${p}-featured__media">${imgTag(pr.image, pr.name, 600, 800)}</figure><h3 class="${p}-featured__name">${esc(pr.name)}</h3>${desc}<div class="${p}-featured__footer">${price}${open}${add}</div></article>`;
      }
      if (themeId === "warm-craft") {
        const stamp = showPrices ? `<span class="${p}-featured__stamp" aria-hidden="true">${esc(formatPrice(pr.price, currency))}</span>` : "";
        return `<article class="${p}-featured__item" data-reveal><figure class="${p}-featured__media">${imgTag(pr.image, pr.name)}</figure>${stamp}<h3 class="${p}-featured__name">${esc(pr.name)}</h3>${desc}<div class="${p}-featured__footer">${price}${open}${add}</div></article>`;
      }
      return `<article class="${p}-featured__item" data-reveal><figure class="${p}-featured__media">${imgTag(pr.image, pr.name)}</figure><div class="${p}-featured__body"><span class="${p}-featured__kicker">ویژه</span><h3 class="${p}-featured__name">${esc(pr.name)}</h3>${desc}<div class="${p}-featured__footer">${price}${open}${add}</div></div></article>`;
    })
    .join("");

  let featuredSection = "";
  if (featured.length > 0) {
    if (themeId === "dark-luxury") {
      featuredSection = `<section class="${p}-featured" aria-label="پیشنهاد سرآشپز"><div class="${p}-featured__heading"><h2 class="${p}-featured__heading-title">پیشنهاد سرآشپز</h2><span class="${p}-featured__heading-line" aria-hidden="true"></span></div><div class="${p}-featured__rail">${featuredHtml}</div></section>`;
    } else if (themeId === "warm-craft") {
      featuredSection = `<section class="${p}-featured" aria-label="پیشنهادهای تازه"><div class="${p}-featured__heading"><h2 class="${p}-featured__heading-title">پیشنهادهای تازه</h2><p class="${p}-featured__heading-note">از تنور ما، مستقیم به سفره شما</p></div>${featuredHtml}</section>`;
    } else {
      featuredSection = `<section class="${p}-featured" aria-label="پیشنهادها"><h2 class="${p}-featured__heading-title">پیشنهادهای امروز</h2><div class="${p}-featured__rule" aria-hidden="true"></div>${featuredHtml}</section>`;
    }
  }

  // ---- categories ----
  const scallop = `<svg class="${p}-scallop" viewBox="0 0 1200 20" preserveAspectRatio="none" aria-hidden="true"><path d="M0 20 Q 25 0 50 20 T 100 20 T 150 20 T 200 20 T 250 20 T 300 20 T 350 20 T 400 20 T 450 20 T 500 20 T 550 20 T 600 20 T 650 20 T 700 20 T 750 20 T 800 20 T 850 20 T 900 20 T 950 20 T 1000 20 T 1050 20 T 1100 20 T 1150 20 T 1200 20" fill="none" stroke="#a84a24" stroke-width="2"/></svg>`;

  const categoriesHtml = visible
    .map((c, ci) => {
      const products = c.products
        .map((pr, pi) => {
          const badge = pr.isNew ? `<span class="${p}-item__badge">جدید</span>` : "";
          const unavailable = pr.isAvailable ? "" : `<span class="${p}-item__unavailable-label">ناموجود</span>`;
          const desc = pr.description ? `<p class="${p}-item__description">${esc(pr.description)}</p>` : "";
          const open = `<button type="button" class="${p}-item__open" data-product-open="${esc(pr.id)}">جزئیات</button>`;
          const add = orderingEnabled && pr.isAvailable ? `<button type="button" class="${p}-item__add" data-cart-add="${esc(pr.id)}">افزودن به سبد</button>` : "";
          const price = showPrices
            ? `<span class="${p}-item__price">${esc(formatPrice(pr.price, currency))}${pr.compareAtPrice ? ` <span class="${p}-item__compare">${esc(formatPrice(pr.compareAtPrice, currency))}</span>` : ""}</span>`
            : "";
          if (themeId === "dark-luxury") {
            return `<article class="${p}-dish${pr.isAvailable ? "" : ` ${p}-dish--unavailable`}"><span class="${p}-dish__index" aria-hidden="true">${pad2(pi + 1)}</span><div class="${p}-dish__main"><h3 class="${p}-dish__name">${esc(pr.name)}</h3>${badge}${unavailable}${desc}</div><span class="${p}-dish__leader" aria-hidden="true"></span>${price}<div class="${p}-dish__actions">${open}${add}</div></article>`;
          }
          if (themeId === "warm-craft") {
            const wide = pi === 0 ? ` ${p}-product--wide` : "";
            const stamp = showPrices ? `<span class="${p}-product__stamp" aria-hidden="true">${esc(formatPrice(pr.price, currency))}</span>` : "";
            const wprice = showPrices
              ? `<span class="${p}-product__price">${esc(formatPrice(pr.price, currency))}${pr.compareAtPrice ? ` <span class="${p}-product__compare">${esc(formatPrice(pr.compareAtPrice, currency))}</span>` : ""}</span>`
              : "";
            const wopen = `<button type="button" class="${p}-product__open" data-product-open="${esc(pr.id)}">جزئیات</button>`;
            const wadd = orderingEnabled && pr.isAvailable ? `<button type="button" class="${p}-product__add" data-cart-add="${esc(pr.id)}">افزودن</button>` : "";
            const wdesc = pr.description ? `<p class="${p}-product__description">${esc(pr.description)}</p>` : "";
            return `<article class="${p}-product${wide}${pr.isAvailable ? "" : ` ${p}-product--unavailable`}"><figure class="${p}-product__media">${imgTag(pr.image, pr.name, 600, 450)}</figure>${stamp}<div class="${p}-product__body"><h3 class="${p}-product__name">${esc(pr.name)}</h3>${badge}${unavailable}${wdesc}<div class="${p}-product__footer">${wprice}<div class="${p}-product__actions">${wopen}${wadd}</div></div></div></article>`;
          }
          return `<article class="${p}-item${pr.isAvailable ? "" : ` ${p}-item--unavailable`}"><div class="${p}-item__main"><h3 class="${p}-item__name">${esc(pr.name)}</h3>${badge}${unavailable}${desc}</div>${price}<div class="${p}-item__actions">${open}${add}</div></article>`;
        })
        .join("");

      if (themeId === "dark-luxury") {
        const band = c.image
          ? `<div class="${p}-category__band" data-reveal><img src="${esc(c.image.src)}" alt="${esc(c.image.alt || c.name)}" width="${c.image.width || 1600}" height="${c.image.height || 600}" loading="lazy"><div class="${p}-category__band-text"><span class="${p}-category__index" aria-hidden="true">${pad2(ci + 1)}</span><h2 class="${p}-category__title">${esc(c.name)}</h2></div></div>`
          : `<div class="${p}-category__heading"><span class="${p}-category__index" aria-hidden="true">${pad2(ci + 1)}</span><h2 class="${p}-category__title">${esc(c.name)}</h2></div>`;
        return `<section class="${p}-category" data-category-id="${esc(c.id)}" aria-label="${esc(c.name)}">${band}<div class="${p}-category__dishes">${products}</div></section>`;
      }
      if (themeId === "warm-craft") {
        return `${scallop}<section class="${p}-category" data-category-id="${esc(c.id)}" aria-label="${esc(c.name)}" data-reveal><div class="${p}-category__heading"><span class="${p}-category__index" aria-hidden="true">${pad2(ci + 1)}</span><h2 class="${p}-category__title">${esc(c.name)}</h2>${c.description ? `<p class="${p}-category__description">${esc(c.description)}</p>` : ""}</div><div class="${p}-products">${products}</div></section>`;
      }
      const catImage = c.image ? `<figure class="${p}-category__image"><img src="${esc(c.image.src)}" alt="${esc(c.image.alt || c.name)}" width="${c.image.width || 1400}" height="${c.image.height || 613}" loading="lazy"></figure>` : "";
      return `<section class="${p}-category" data-category-id="${esc(c.id)}" aria-label="${esc(c.name)}" data-reveal><h2 class="${p}-category__title">${esc(c.name)}</h2><div class="${p}-category__rule" aria-hidden="true"></div>${catImage}${c.description ? `<p class="${p}-category__description">${esc(c.description)}</p>` : ""}${products}</section>`;
    })
    .join("");

  // ---- hero ----
  let heroHtml = "";
  if (themeId === "dark-luxury") {
    heroHtml = `<header class="${p}-hero">
      ${restaurant.coverImage ? `<figure class="${p}-hero__image"><img src="${esc(restaurant.coverImage.src)}" alt="${esc(restaurant.coverImage.alt || restaurant.name)}" width="${restaurant.coverImage.width || 1600}" height="${restaurant.coverImage.height || 900}" fetchpriority="high"></figure>` : ""}
      <div class="${p}-hero__bar"><a class="${p}-hero__brand" href="#" aria-label="${esc(restaurant.name)}">${esc(restaurant.name)}</a><button type="button" class="${p}-hero__cart" data-cart-toggle aria-expanded="false" aria-controls="${p}-cart"><span data-icon="shopping-bag" data-icon-size="16" aria-hidden="true"></span><span>سبد خرید</span><span class="${p}-hero__cart-count" data-cart-count hidden>۰</span></button></div>
      <div class="${p}-hero__text"><div class="${p}-hero__rule" aria-hidden="true"></div><p class="${p}-hero__kicker">منوی دیجیتال</p><h1 class="${p}-hero__title">${esc(restaurant.name)}</h1><p class="${p}-hero__description">${esc(restaurant.description)}</p><div class="${p}-hero__meta"><span class="${p}-hero__meta-item"><span data-icon="map-pin" data-icon-size="16" aria-hidden="true"></span><span>${esc(restaurant.address)}</span></span><span class="${p}-hero__meta-item"><span data-icon="phone" data-icon-size="16" aria-hidden="true"></span><bdi dir="ltr">${esc(restaurant.phone)}</bdi></span></div></div>
    </header>`;
  } else if (themeId === "contemporary-minimal") {
    heroHtml = `<section class="${p}-hero" aria-label="${esc(restaurant.name)}">
      <div class="${p}-hero__text"><p class="${p}-hero__kicker">منوی دیجیتال</p><h1 class="${p}-hero__title">${esc(restaurant.name)}</h1><p class="${p}-hero__description">${esc(restaurant.description)}</p><div class="${p}-hero__meta"><span class="${p}-hero__meta-item"><span data-icon="map-pin" data-icon-size="16" aria-hidden="true"></span><span>${esc(restaurant.address)}</span></span><span class="${p}-hero__meta-item"><span data-icon="phone" data-icon-size="16" aria-hidden="true"></span><bdi dir="ltr">${esc(restaurant.phone)}</bdi></span></div></div>
      ${restaurant.coverImage ? `<figure class="${p}-hero__image"><img src="${esc(restaurant.coverImage.src)}" alt="${esc(restaurant.coverImage.alt || restaurant.name)}" width="${restaurant.coverImage.width || 1000}" height="${restaurant.coverImage.height || 750}" fetchpriority="high"></figure>` : ""}
      <button type="button" class="${p}-hero__cart" data-cart-toggle aria-expanded="false" aria-controls="${p}-cart"><span data-icon="shopping-bag" data-icon-size="16" aria-hidden="true"></span><span>سبد خرید</span><span class="${p}-hero__cart-count" data-cart-count hidden>۰</span></button>
    </section>`;
  } else {
    heroHtml = `<section class="${p}-hero" aria-label="${esc(restaurant.name)}">
      ${restaurant.coverImage ? `<figure class="${p}-hero__image"><img src="${esc(restaurant.coverImage.src)}" alt="${esc(restaurant.coverImage.alt || restaurant.name)}" width="${restaurant.coverImage.width || 800}" height="${restaurant.coverImage.height || 1000}" fetchpriority="high"></figure>` : ""}
      <div class="${p}-hero__stamp" aria-hidden="true">پخت تازه<br>هر روز</div>
      <div class="${p}-hero__text"><h1 class="${p}-hero__title">${esc(restaurant.name)}</h1><p class="${p}-hero__description">${esc(restaurant.description)}</p><div class="${p}-hero__meta"><span class="${p}-hero__meta-item"><span data-icon="map-pin" data-icon-size="16" aria-hidden="true"></span><span>${esc(restaurant.address)}</span></span><span class="${p}-hero__meta-item"><span data-icon="phone" data-icon-size="16" aria-hidden="true"></span><bdi dir="ltr">${esc(restaurant.phone)}</bdi></span></div><button type="button" class="${p}-hero__cart" data-cart-toggle aria-expanded="false" aria-controls="${p}-cart"><span data-icon="shopping-bag" data-icon-size="16" aria-hidden="true"></span><span>سبد خرید</span><span class="${p}-hero__cart-count" data-cart-count hidden>۰</span></button></div>
    </section>`;
  }

  const mainInner =
    themeId === "contemporary-minimal"
      ? `<div class="${p}-layout">${navHtml}<div class="${p}-categories">${categoriesHtml}</div></div>${featuredSection}`
      : `${navHtml}${featuredSection}<div class="${p}-categories">${categoriesHtml}</div>`;

  const html = `<!DOCTYPE html>
<html lang="fa" dir="rtl" data-theme="${themeId}" data-theme-config="${esc(JSON.stringify(config))}">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
  <title>${esc(restaurant.name)} — ${esc(manifest.name)} (پروتوتایپ)</title>
</head>
<body class="theme-${themeId}">
  <div class="menu-app">
    ${heroHtml}
    <main class="menu-main">${mainInner}</main>
    <footer class="${p}-footer">
      <p class="${p}-footer__name">${esc(restaurant.name)}</p>
      <div class="${p}-footer__meta"><p>${esc(restaurant.address)}</p><p><bdi dir="ltr">${esc(restaurant.phone)}</bdi></p></div>
      <p class="${p}-footer__note">پروتوتایپ — داده‌ها از فیکسچر نمونه</p>
    </footer>
    <dialog class="${p}-dialog" data-product-dialog aria-labelledby="${p}-dialog-title">
      <button type="button" class="${p}-dialog__close" data-dialog-close aria-label="بستن"><span data-icon="x" data-icon-size="18" aria-hidden="true"></span></button>
      <figure class="${p}-dialog__media"><img data-dialog-image alt="" hidden></figure>
      <div class="${p}-dialog__body">
        <h2 class="${p}-dialog__name" id="${p}-dialog-title" data-dialog-name></h2>
        <p class="${p}-dialog__description" data-dialog-description></p>
        <div class="${p}-dialog__footer">
          <span class="${p}-dialog__price" data-dialog-price></span>
          <div data-quantity><button type="button" data-quantity-minus aria-label="کاهش تعداد">−</button><span data-quantity-value data-dialog-quantity-value>۱</span><button type="button" data-quantity-plus aria-label="افزایش تعداد">+</button></div>
          <button type="button" data-dialog-add>افزودن به سبد</button>
        </div>
      </div>
    </dialog>
    <aside class="${p}-cart" id="${p}-cart" data-cart-panel aria-hidden="true" aria-label="سبد خرید">
      <div class="${p}-cart__header"><h2 class="${p}-cart__title">سبد خرید</h2><button type="button" class="${p}-dialog__close" data-cart-toggle aria-label="بستن سبد"><span data-icon="x" data-icon-size="18" aria-hidden="true"></span></button></div>
      <div class="${p}-cart__items" data-cart-items></div>
      <p class="${p}-cart__empty" data-cart-empty>سبد خرید شما خالی است.</p>
      <div class="${p}-cart__footer"><span>جمع کل</span><span class="${p}-cart__total" data-cart-total>۰</span></div>
    </aside>
  </div>
  <script type="application/json" id="menu-data">${JSON.stringify(menu).replaceAll("</", "<\\/")}</script>
  <script type="module" src="/src/entries/${themeId}.ts"></script>
</body>
</html>
`;
  return html;
}

for (const themeId of THEMES) {
  const outDir = join(root, "prototypes", themeId);
  mkdirSync(outDir, { recursive: true });
  const outPath = join(outDir, "index.html");
  writeFileSync(outPath, renderPrototype(themeId), "utf8");
  console.log(`generated ${outPath}`);
}
