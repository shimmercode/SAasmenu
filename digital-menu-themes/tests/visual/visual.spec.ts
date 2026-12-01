import { test, expect } from "@playwright/test";

/**
 * Visual regression screenshots. Baselines live in tests/visual/snapshots/.
 * Review every diff manually — never blindly accept changed screenshots.
 * Requires: npm run prototypes && npm run dev.
 */
const THEMES = ["dark-luxury", "contemporary-minimal", "warm-craft"];
const WIDTHS = [360, 768, 1280];

for (const theme of THEMES) {
  for (const width of WIDTHS) {
    test(`${theme} @ ${width}px`, async ({ page }) => {
      await page.setViewportSize({ width, height: 900 });
      await page.goto(`/prototypes/${theme}/`);
      await page.waitForTimeout(800);
      await expect(page).toHaveScreenshot(`${theme}-${width}.png`, { fullPage: false });
    });
  }
}
