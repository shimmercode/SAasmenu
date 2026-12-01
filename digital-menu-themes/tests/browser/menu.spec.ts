import { test, expect } from "@playwright/test";

/**
 * Browser tests against the Vite dev server prototypes.
 * Requires: npm run prototypes && npm run dev (or PLAYWRIGHT_BASE_URL).
 */
const THEMES = ["dark-luxury", "contemporary-minimal", "warm-craft"];

for (const theme of THEMES) {
  test.describe(`${theme} prototype`, () => {
    test.beforeEach(async ({ page }) => {
      await page.goto(`/prototypes/${theme}/`);
    });

    test("renders Persian menu with categories and products", async ({ page }) => {
      await expect(page.locator("h1")).toContainText("کافه نور");
      await expect(page.locator("[data-category-id]")).toHaveCount(3);
      await expect(page.locator("article")).toContainText("لته کلاسیک");
      await expect(page.locator("article")).toContainText("تومان");
    });

    test("category navigation scrolls and sets active state", async ({ page }) => {
      const link = page.locator("[data-category-link]").nth(1);
      await link.click();
      await expect(link).toHaveClass(/is-active/);
    });

    test("product dialog opens and closes", async ({ page }) => {
      await page.locator("[data-product-open]").first().click();
      const dialog = page.locator("dialog[data-product-dialog]");
      await expect(dialog).toBeVisible();
      await dialog.locator("[data-dialog-close]").click();
      await expect(dialog).toBeHidden();
    });

    test("add to cart updates count and total", async ({ page }) => {
      await page.locator("[data-cart-add]").first().click();
      await expect(page.locator("[data-cart-count]").first()).toContainText("۱");
      await page.locator("[data-cart-toggle]").first().click();
      await expect(page.locator("[data-cart-total]")).not.toContainText("۰");
    });

    test("missing product image does not break layout", async ({ page }) => {
      // Fixture product veggie-omelette has no image.
      await expect(page.locator("text=املت سبزیجات")).toBeVisible();
    });

    test("unavailable product is marked", async ({ page }) => {
      await expect(page.locator("text=آیس لته")).toBeVisible();
      await expect(page.locator("text=ناموجود")).toBeVisible();
    });

    test("RTL direction is set", async ({ page }) => {
      await expect(page.locator("html")).toHaveAttribute("dir", "rtl");
      await expect(page.locator("html")).toHaveAttribute("lang", "fa");
    });

    test("no horizontal overflow at mobile width", async ({ page }) => {
      await page.setViewportSize({ width: 360, height: 800 });
      const overflow = await page.evaluate(() => {
        return document.documentElement.scrollWidth > document.documentElement.clientWidth + 1;
      });
      expect(overflow).toBe(false);
    });
  });
}
