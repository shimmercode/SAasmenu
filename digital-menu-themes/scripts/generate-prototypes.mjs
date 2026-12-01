/**
 * Generates static prototype pages (prototypes/<theme-id>/index.html) from the
 * shared fixture. Prototypes mirror the PHP views (same classes + data attrs)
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

  const navLinks = visible
    .map(
      (c, i) =>
        `<li><button type="button" class="${p}-nav__link${i === 0 ? " is-active" : ""}" data-category-link="${esc(c.id)}" aria-current="${i === 0 ? "true" : "false"}">${esc(c.name)}</button></li>`
    )
    .join("");

  const featuredHtml = featured
    .map((pr, i) => {
      const media = pr.image
        ? `<figure class="${p}-featured__media"><img src="${esc(pr.image.src)}" alt="${esc(pr.image.alt || pr.name)}" width="${pr.image.width || 800}" height="${pr.image.height || 600}" loading="lazy"></figure>`
        : "";
      const price = showPrices ? `<span class="${p}-featured__price">${esc(formatPrice(pr.price, currency))}</span>` : "";
      const add = orderingEnabled && pr.isAvailable ? `<button type="button" class="${p}-item__add" data-cart-add="${esc(pr.id)}">افزودن</button>` : "";
      const open = `<button type="button" class="${p}-item__open" data-product-open="${esc(pr.id)}">جزئیات</button>`;
      const desc = pr.description ? `<p class="${p}-featured__description">${esc(pr.description)}</p>` : "";
      if (themeId === "dark-luxury") {
        return `<article class="${p}-featured__item${i % 2 === 1 ? ` ${p}-featured__item--reverse` : ""}" data-reveal>${media}<div class="${p}-featured__body"><span class="${p}-featured__kicker">${pad2(i + 1)}</span><h3 class="${p}-featured__name">${esc(pr.name)}</h3>${desc}<div class="${p}-featured__footer">${price}${open}${add}</div></div></article>`;
      }
      return `<article class="${p}-featured__item" data-reveal>${media}<div class="${p}-featured__body"><span class="${p}-featured__kicker">${pad2(i + 1)}</span><h3 class="${p}-featured__name">${esc(pr.name)}</h3>${desc}<div class="${p}-featured__footer">${price}${open}${add}</div></div></article>`;
    })
    .join("");

  const categoriesHtml = visible
    .map((c, ci) => {
      const products = c.products
        .map((pr, pi) => {
          const price = showPrices
            ? `<span class="${p}-item__price">${esc(formatPrice(pr.price, currency))}${pr.compareAtPrice ? ` <span class="${p}-item__compare">${esc(formatPrice(pr.compareAtPrice, currency))}</span>` : ""}</span>`
            : "";
          const badge = pr.isNew ? `<span class="${p}-item__badge">جدید</span>` : "";
          const unavailable = pr.isAvailable ? "" : `<span class="${p}-item__unavailable-label">ناموجود</span>`;
          const desc = pr.description ? `<p class="${p}-item__description">${esc(pr.description)}</p>` : "";
          const open = `<button type="button" class="${p}-item__open" data-product-open="${esc(pr.id)}">جزئیات</button>`;
          const add = orderingEnabled && pr.isAvailable ? `<button type="button" class="${p}-item__add" data-cart-add="${esc(pr.id)}">افزودن به سبد</button>` : "";
          if (themeId === "dark-luxury") {
            return `<article class="${p}-dish${pr.isAvailable ? "" : ` ${p}-dish--unavailable`}"><span class="${p}-dish__index" aria-hidden="true">${pad2(pi + 1)}</span><div class="${p}-dish__main"><h3 class="${p}-dish__name">${esc(pr.name)}</h3>${badge}${unavailable}${desc}</div><span class="${p}-dish__leader" aria-hidden="true"></span>${price}<div class="${p}-dish__actions">${open}${add}</div></article>`;
          }
          if (themeId === "warm-craft") {
            const media = pr.image
              ? `<figure class="${p}-product__media"><img src="${esc(pr.image.src)}" alt="${esc(pr.image.alt || pr.name)}" width="${pr.image.width || 600}" height="${pr.image.height || 450}" loading="lazy"></figure>`
              : "";
            const wprice = showPrices
              ? `<span class="${p}-product__price">${esc(formatPrice(pr.price, currency))}${pr.compareAtPrice ? ` <span class="${p}-product__compare">${esc(formatPrice(pr.compareAtPrice, currency))}</span>` : ""}</span>`
              : "";
            const wopen = `<button type="button" class="${p}-product__open" data-product-open="${esc(pr.id)}">جزئیات</button>`;
            const wadd = orderingEnabled && pr.isAvailable ? `<button type="button" class="${p}-product__add" data-cart-add="${esc(pr.id)}">افزودن</button>` : "";
            const wdesc = pr.description ? `<p class="${p}-product__description">${esc(pr.description)}</p>` : "";
            return `<article class="${p}-product${pr.isAvailable ? "" : ` ${p}-product--unavailable`}">${media}<div class="${p}-product__body"><h3 class="${p}-product__name">${esc(pr.name)}</h3>${badge}${unavailable}${wdesc}<div class="${p}-product__footer">${wprice}<div class="${p}-product__actions">${wopen}${wadd}</div></div></div></article>`;
          }
          return `<article class="${p}-item${pr.isAvailable ? "" : ` ${p}-item--unavailable`}"><div class="${p}-item__main"><h3 class="${p}-item__name">${esc(pr.name)}</h3>${badge}${unavailable}${desc}</div>${price}<div class="${p}-item__actions">${open}${add}</div></article>`;
        })
        .join("");
      const heading =
        themeId === "dark-luxury"
          ? `<div class="${p}-category__heading"><span class="${p}-category__index" aria-hidden="true">${pad2(ci + 1)}</span><h2 class="${p}-category__title">${esc(c.name)}</h2>${c.description ? `<p class="${p}-category__description">${esc(c.description)}</p>` : ""}</div>`
          : themeId === "warm-craft"
            ? `<div class="${p}-category__heading"><span class="${p}-category__index" aria-hidden="true">${pad2(ci + 1)}</span><h2 class="${p}-category__title">${esc(c.name)}</h2>${c.description ? `<p class="${p}-category__description">${esc(c.description)}</p>` : ""}</div>`
            : `<div class="${p}-category__heading"><span class="${p}-category__index" aria-hidden="true">${pad2(ci + 1)}</span><h2 class="${p}-category__title">${esc(c.name)}</h2></div>${c.description ? `<p class="${p}-category__description">${esc(c.description)}</p>` : ""}`;
      const productsWrap = themeId === "warm-craft" ? `<div class="${p}-products">${products}</div>` : products;
      return `<section class="${p}-category" data-category-id="${esc(c.id)}" aria-label="${esc(c.name)}" data-reveal>${heading}${productsWrap}</section>`;
    })
    .join("");

  const cover = restaurant.coverImage
    ? `<figure class="${p}-intro__cover"><img src="${esc(restaurant.coverImage.src)}" alt="${esc(restaurant.coverImage.alt || restaurant.name)}" width="${restaurant.coverImage.width || 1200}" height="${restaurant.coverImage.height || 800}" fetchpriority="high"></figure>`
    : "";

  const html = `<!DOCTYPE html>
<html lang="fa" dir="rtl" data-theme="${themeId}" data-theme-config="${esc(JSON.stringify(config))}">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
  <title>${esc(restaurant.name)} — ${esc(manifest.name)} (پروتوتایپ)</title>
</head>
<body class="theme-${themeId}">
  <div class="menu-app">
    <header class="${p}-header">
      <div class="${p}-header__inner">
        <a class="${p}-brand" href="#" aria-label="${esc(restaurant.name)}"><span class="${p}-brand__mark" aria-hidden="true">${esc(restaurant.name.slice(0, 1))}</span><span class="${p}-brand__name">${esc(restaurant.name)}</span></a>
        <div class="${p}-header__actions">
          <button type="button" class="${p}-cart-toggle" data-cart-toggle aria-expanded="false" aria-controls="${p}-cart"><span data-icon="shopping-bag" data-icon-size="18" aria-hidden="true"></span><span>سبد خرید</span><span class="${p}-cart-toggle__count" data-cart-count hidden>۰</span></button>
        </div>
      </div>
    </header>
    <main class="menu-main">
      <section class="${p}-intro" aria-label="${esc(restaurant.name)}">
        <div class="${p}-intro__text">
          ${themeId === "dark-luxury" ? `<div class="${p}-intro__rule" aria-hidden="true"></div>` : `<p class="${p}-intro__eyebrow">منوی دیجیتال</p>`}
          <h1 class="${p}-intro__title">${esc(restaurant.name)}</h1>
          <p class="${p}-intro__description">${esc(restaurant.description)}</p>
          <div class="${p}-intro__meta">
            <span class="${p}-intro__meta-item"><span data-icon="map-pin" data-icon-size="16" aria-hidden="true"></span><span>${esc(restaurant.address)}</span></span>
            <span class="${p}-intro__meta-item"><span data-icon="phone" data-icon-size="16" aria-hidden="true"></span><bdi dir="ltr">${esc(restaurant.phone)}</bdi></span>
          </div>
        </div>
        ${cover}
      </section>
      <nav class="${p}-nav" aria-label="دسته‌بندی‌ها"><ul class="${p}-nav__list">${navLinks}</ul></nav>
      <section class="${p}-featured" aria-label="پیشنهادها">
        <div class="${p}-featured__heading"><h2 class="${p}-featured__heading-title">پیشنهادهای امروز</h2></div>
        ${featuredHtml}
      </section>
      <div class="${p}-categories">${categoriesHtml}</div>
    </main>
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
  <script type="application/json" id="menu-data">${JSON.stringify(menu).replaceAll("</", "<\/")}</script>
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
