/**
 * Validates built assets + prototype images.
 * Usage: npm run validate:assets  (run npm run build first for built assets)
 */
import { existsSync, readdirSync, statSync } from "node:fs";
import { join, dirname } from "node:path";
import { fileURLToPath } from "node:url";

const root = join(dirname(fileURLToPath(import.meta.url)), "..");
let failures = 0;

// 1. Built theme assets (warn if not built yet, fail if partially built).
const publicThemes = join(root, "public", "themes");
if (!existsSync(publicThemes)) {
  console.warn("WARN public/themes/ not found — run `npm run build` first. Skipping built-asset check.");
} else {
  for (const entry of readdirSync(publicThemes, { withFileTypes: true })) {
    if (!entry.isDirectory() || entry.name === "gallery") continue;
    const dir = join(publicThemes, entry.name);
    const css = join(dir, "index.css");
    const js = join(dir, "index.js");
    if (!existsSync(css) || !existsSync(js)) {
      console.error(`FAIL ${entry.name}: missing index.css/index.js`);
      failures++;
    } else {
      const cssSize = statSync(css).size;
      const jsSize = statSync(js).size;
      if (cssSize === 0 || jsSize === 0) {
        console.error(`FAIL ${entry.name}: empty bundle`);
        failures++;
      } else {
        console.log(`OK ${entry.name}: index.css ${(cssSize / 1024).toFixed(1)}KB, index.js ${(jsSize / 1024).toFixed(1)}KB`);
      }
    }
  }
}

// 2. Prototype images referenced by the fixture must exist.
const fixture = JSON.parse(
  (await import("node:fs")).readFileSync(join(root, "tests", "fixtures", "sample-menu.json"), "utf8")
);
const referenced = new Set();
for (const category of fixture.categories) {
  for (const product of category.products) {
    if (product.image?.src) referenced.add(product.image.src);
  }
}
if (fixture.restaurant.coverImage?.src) referenced.add(fixture.restaurant.coverImage.src);

for (const src of referenced) {
  // src is a dev-server path like /prototypes/shared/assets/x.jpg
  const filePath = join(root, src.replace(/^\//, ""));
  if (!existsSync(filePath)) {
    console.error(`FAIL missing prototype image: ${src}`);
    failures++;
  } else {
    console.log(`OK image ${src}`);
  }
}

if (failures > 0) {
  console.error(`\n${failures} asset check(s) failed.`);
  process.exit(1);
}
console.log("\nAll asset checks passed.");
