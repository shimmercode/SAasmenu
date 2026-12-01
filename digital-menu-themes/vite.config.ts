import { resolve } from "node:path";
import { fileURLToPath } from "node:url";
import { defineConfig } from "vite";

const root = fileURLToPath(new URL(".", import.meta.url));

/**
 * Multi-entry build: each theme produces its own isolated CSS + JS bundle under
 * public/themes/<theme-id>/. Only the active theme's assets are ever loaded by PHP.
 * Node/Vite are dev/CI-only; production serves these prebuilt files.
 */
export default defineConfig({
  root,
  publicDir: false,
  css: {
    preprocessorOptions: {
      scss: {
        api: "modern-compiler",
        silenceDeprecations: ["import"]
      }
    }
  },
  build: {
    outDir: "public/themes",
    emptyOutDir: true,
    sourcemap: false,
    cssCodeSplit: false,
    rollupOptions: {
      input: {
        "dark-luxury": resolve(root, "src/entries/dark-luxury.ts"),
        "contemporary-minimal": resolve(root, "src/entries/contemporary-minimal.ts"),
        "warm-craft": resolve(root, "src/entries/warm-craft.ts"),
        gallery: resolve(root, "gallery/gallery.ts")
      },
      output: {
        entryFileNames: "[name]/index.js",
        chunkFileNames: "[name]/index.js",
        assetFileNames: (assetInfo) => {
          const name = assetInfo.name ?? "asset";
          if (name.endsWith(".css")) return "[name]/index.css";
          return "[name]/[name][extname]";
        }
      }
    }
  },
  server: {
    host: true,
    port: 5173,
    strictPort: true
  },
  preview: {
    host: true,
    port: 4173
  }
});
