/** Removes build output (public/themes + generated prototypes). */
import { rmSync, existsSync } from "node:fs";
import { join, dirname } from "node:path";
import { fileURLToPath } from "node:url";

const root = join(dirname(fileURLToPath(import.meta.url)), "..");
for (const target of ["public", "prototypes/dark-luxury/index.html", "prototypes/contemporary-minimal/index.html", "prototypes/warm-craft/index.html"]) {
  const path = join(root, target);
  if (existsSync(path)) {
    rmSync(path, { recursive: true, force: true });
    console.log(`removed ${target}`);
  }
}
console.log("clean done.");
