/**
 * Generates a theme inventory report (markdown to stdout).
 * Usage: npm run report:themes
 */
import { readFileSync, readdirSync } from "node:fs";
import { join, dirname } from "node:path";
import { fileURLToPath } from "node:url";

const root = join(dirname(fileURLToPath(import.meta.url)), "..");
const themesDir = join(root, "src", "themes");

const lines = ["# Theme Report", "", `Generated: ${new Date().toISOString()}`, ""];
for (const entry of readdirSync(themesDir, { withFileTypes: true })) {
  if (!entry.isDirectory()) continue;
  const manifest = JSON.parse(readFileSync(join(themesDir, entry.name, "theme.json"), "utf8"));
  lines.push(`## ${manifest.name} (\`${manifest.id}\`)`, "");
  lines.push(`- Version: ${manifest.version} · Status: ${manifest.status} · Direction: ${manifest.direction}`);
  lines.push(`- Description: ${manifest.description ?? "—"}`);
  lines.push(`- Suitable for: ${(manifest.suitableFor ?? []).join(", ") || "—"}`);
  lines.push(`- Tags: ${(manifest.tags ?? []).join(", ") || "—"}`);
  lines.push(`- Supports: ${Object.entries(manifest.supports ?? {}).map(([k, v]) => `${k}=${v}`).join(", ")}`);
  lines.push(`- Preview: /prototypes/${manifest.id}/`);
  lines.push("");
}
console.log(lines.join("\n"));
