/**
 * Ensures themes are visually independent: no two themes may share identical
 * view/component markup (normalized: whitespace + theme namespace stripped).
 * Usage: npm run validate:isolation
 */
import { readFileSync, readdirSync, existsSync } from "node:fs";
import { join, dirname } from "node:path";
import { fileURLToPath } from "node:url";

const root = join(dirname(fileURLToPath(import.meta.url)), "..");
const themesDir = join(root, "src", "themes");
const PREFIX = { "dark-luxury": "dl", "contemporary-minimal": "cm", "warm-craft": "wc" };

function normalize(content, themeId) {
  const prefix = PREFIX[themeId] ?? "";
  return content
    .replaceAll(`${prefix}-`, "NS-")
    .replaceAll(`theme-${themeId}`, "theme-NS")
    .replace(/\s+/g, " ")
    .trim();
}

function collectPhpFiles(themeId) {
  const files = {};
  for (const sub of ["views", "components"]) {
    const dir = join(themesDir, themeId, sub);
    if (!existsSync(dir)) continue;
    for (const file of readdirSync(dir)) {
      if (!file.endsWith(".php")) continue;
      files[`${sub}/${file}`] = normalize(readFileSync(join(dir, file), "utf8"), themeId);
    }
  }
  return files;
}

const themeIds = readdirSync(themesDir, { withFileTypes: true })
  .filter((e) => e.isDirectory())
  .map((e) => e.name);

const allFiles = Object.fromEntries(themeIds.map((id) => [id, collectPhpFiles(id)]));
let failures = 0;

for (let i = 0; i < themeIds.length; i++) {
  for (let j = i + 1; j < themeIds.length; j++) {
    const a = themeIds[i];
    const b = themeIds[j];
    for (const [name, contentA] of Object.entries(allFiles[a])) {
      const contentB = allFiles[b][name];
      if (contentB !== undefined && contentA === contentB && contentA.length > 50) {
        console.error(`FAIL ${a} and ${b} share identical ${name} (themes must be visually independent)`);
        failures++;
      }
    }
  }
}

// Also check SCSS partials are not identical across themes.
function collectScss(themeId) {
  const dir = join(themesDir, themeId, "styles");
  const files = {};
  if (!existsSync(dir)) return files;
  for (const file of readdirSync(dir)) {
    if (!file.endsWith(".scss")) continue;
    files[file] = normalize(readFileSync(join(dir, file), "utf8"), themeId);
  }
  return files;
}
const allScss = Object.fromEntries(themeIds.map((id) => [id, collectScss(id)]));
for (let i = 0; i < themeIds.length; i++) {
  for (let j = i + 1; j < themeIds.length; j++) {
    const a = themeIds[i];
    const b = themeIds[j];
    for (const [name, contentA] of Object.entries(allScss[a])) {
      const contentB = allScss[b][name];
      if (contentB !== undefined && contentA === contentB && contentA.length > 50) {
        console.error(`FAIL ${a} and ${b} share identical styles/${name}`);
        failures++;
      }
    }
  }
}

if (failures > 0) {
  console.error(`\n${failures} isolation violation(s).`);
  process.exit(1);
}
console.log("Theme isolation OK: no shared view/component/style markup across themes.");
