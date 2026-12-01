/**
 * Production build: one isolated Vite build per theme.
 * Output: public/themes/<theme-id>/index.css + index.js (+ font assets).
 * Node/Vite are dev/CI-only; production serves these prebuilt files.
 * Usage: npm run build
 */
import { build } from "vite";
import { resolve, dirname } from "node:path";
import { fileURLToPath } from "node:url";

const root = resolve(dirname(fileURLToPath(import.meta.url)), "..");
const THEMES = ["dark-luxury", "contemporary-minimal", "warm-craft"];

for (const themeId of THEMES) {
  console.log(`\nBuilding ${themeId}…`);
  await build({
    root,
    configFile: false,
    publicDir: false,
    logLevel: "warn",
    css: {
      preprocessorOptions: {
        scss: { api: "modern-compiler", silenceDeprecations: ["import"] }
      }
    },
    build: {
      outDir: `public/themes/${themeId}`,
      emptyOutDir: true,
      sourcemap: false,
      cssCodeSplit: false,
      rollupOptions: {
        input: resolve(root, `src/entries/${themeId}.ts`),
        output: {
          entryFileNames: "index.js",
          chunkFileNames: "chunk-[name].js",
          assetFileNames: (assetInfo) => {
            const name = assetInfo.name ?? "asset";
            if (name.endsWith(".css")) return "index.css";
            return "assets/[name][extname]";
          }
        }
      }
    }
  });
  console.log(`Built public/themes/${themeId}/index.css + index.js`);
}
