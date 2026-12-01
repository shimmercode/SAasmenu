import { test, expect } from "@playwright/test";

/**
 * Accessibility tests with axe-core (injected via addScriptTag).
 * Requires: npm run prototypes && npm run dev.
 */
const THEMES = ["dark-luxury", "contemporary-minimal", "warm-craft"];

interface AxeViolation {
  id: string;
  impact?: string;
  description?: string;
}

for (const theme of THEMES) {
  test(`${theme} has no critical axe violations`, async ({ page }) => {
    await page.goto(`/prototypes/${theme}/`);
    await page.addScriptTag({ path: require.resolve("axe-core/axe.min.js") });
    const violations = (await page.evaluate(async () => {
      const axe = (window as unknown as { axe: { run: (ctx: Document, opts: object) => Promise<{ violations: AxeViolation[] }> } }).axe;
      const results = await axe.run(document, { resultTypes: ["violations"] });
      return results.violations;
    })) as AxeViolation[];
    const critical = violations.filter((v) => v.impact === "critical" || v.impact === "serious");
    expect(critical, JSON.stringify(critical, null, 2)).toEqual([]);
  });

  test(`${theme} dialog is keyboard accessible`, async ({ page }) => {
    await page.goto(`/prototypes/${theme}/`);
    await page.locator("[data-product-open]").first().click();
    const dialog = page.locator("dialog[data-product-dialog]");
    await expect(dialog).toBeVisible();
    await page.keyboard.press("Escape");
    await expect(dialog).toBeHidden();
  });

  test(`${theme} interactive elements have accessible names`, async ({ page }) => {
    await page.goto(`/prototypes/${theme}/`);
    const buttons = page.locator("button");
    const count = await buttons.count();
    for (let i = 0; i < count; i++) {
      const name = await buttons.nth(i).evaluate((el) => {
        const labelledBy = el.getAttribute("aria-label");
        const text = (el.textContent ?? "").trim();
        return labelledBy || text;
      });
      expect(name.length, `button #${i} has no accessible name`).toBeGreaterThan(0);
    }
  });
}
