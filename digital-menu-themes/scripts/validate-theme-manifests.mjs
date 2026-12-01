/**
 * Validates every src/themes/<id>/theme.json against the manifest contract.
 * Usage: npm run validate:themes
 */
import { readFileSync, readdirSync, existsSync } from "node:fs";
import { join, dirname } from "node:path";
import { fileURLToPath } from "node:url";

const root = join(dirname(fileURLToPath(import.meta.url)), "..");
const themesDir = join(root, "src", "themes");
const ID_PATTERN = /^[a-z0-9]+(-[a-z0-9]+)*$/;
const VERSION_PATTERN = /^\d+\.\d+\.\d+$/;
const REQUIRED = ["id", "name", "version", "status", "direction", "supports", "assets"];
const SUPPORTS_REQUIRED = ["productImages", "productOptions", "featuredProducts", "cart", "multilingual"];

let failures = 0;
const ids = new Set();

for (const entry of readdirSync(themesDir, { withFileTypes: true })) {
  if (!entry.isDirectory()) continue;
  const themeId = entry.name;
  const manifestPath = join(themesDir, themeId, "theme.json");
  if (!existsSync(manifestPath)) {
    console.error(`FAIL ${themeId}: missing theme.json`);
    failures++;
    continue;
  }
  let manifest;
  try {
    manifest = JSON.parse(readFileSync(manifestPath, "utf8"));
  } catch (err) {
    console.error(`FAIL ${themeId}: invalid JSON (${err.message})`);
    failures++;
    continue;
  }
  const errors = [];
  for (const key of REQUIRED) if (!(key in manifest)) errors.push(`missing "${key}"`);
  if (manifest.id !== themeId) errors.push(`id "${manifest.id}" does not match directory "${themeId}"`);
  if (!ID_PATTERN.test(manifest.id ?? "")) errors.push("id does not match kebab-case pattern");
  if (!VERSION_PATTERN.test(manifest.version ?? "")) errors.push("version must be semver x.y.z");
  if (!["active", "draft", "archived"].includes(manifest.status)) errors.push("status must be active|draft|archived");
  if (!["rtl", "ltr", "both"].includes(manifest.direction)) errors.push("direction must be rtl|ltr|both");
  for (const key of SUPPORTS_REQUIRED) {
    if (typeof manifest.supports?.[key] !== "boolean") errors.push(`supports.${key} must be boolean`);
  }
  if (typeof manifest.assets?.css !== "string" || typeof manifest.assets?.js !== "string") {
    errors.push("assets.css and assets.js must be strings");
  }
  if (ids.has(manifest.id)) errors.push("duplicate theme id");
  ids.add(manifest.id);

  // Required structure
  const requiredFiles = [
    "manifest.ts",
    "entry.ts",
    "tokens.scss",
    "theme.scss",
    "motion.ts",
    "interactions.ts",
    "views/menu.php",
    "views/header.php",
    "views/navigation.php",
    "views/featured.php",
    "views/categories.php",
    "views/product.php",
    "views/product-dialog.php",
    "views/cart.php",
    "views/footer.php",
    "README.md"
  ];
  for (const file of requiredFiles) {
    if (!existsSync(join(themesDir, themeId, file))) errors.push(`missing file ${file}`);
  }

  if (errors.length > 0) {
    console.error(`FAIL ${themeId}: ${errors.join("; ")}`);
    failures++;
  } else {
    console.log(`OK ${themeId} (${manifest.name} v${manifest.version}, ${manifest.status})`);
  }
}

if (failures > 0) {
  console.error(`\n${failures} theme(s) failed validation.`);
  process.exit(1);
}
console.log("\nAll theme manifests valid.");
