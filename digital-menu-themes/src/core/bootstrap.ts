import { bootstrap, type ThemeModule } from "./theme-runtime.js";

/** Entry point for dynamic-loader mode (single bundle loads the active theme). */
export function start(): void {
  run(() => bootstrap());
}

/** Entry point for per-theme bundles (the bundle IS the theme entry). */
export function startWithInit(init: ThemeModule["init"]): void {
  run(() => bootstrap(document, init));
}

function run(task: () => Promise<unknown>): void {
  if (document.readyState === "loading") {
    document.addEventListener("DOMContentLoaded", () => void task(), { once: true });
  } else {
    void task();
  }
}
