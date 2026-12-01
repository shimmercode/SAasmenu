/**
 * Theme loader (single-bundle mode, optional).
 *
 * Production uses per-theme bundles: each theme's entry calls
 * `startWithInit(...)` with its own interactions, so no dynamic loading is
 * needed and no other theme's code/fonts enter the bundle.
 * This module is kept for a future single-bundle host; it intentionally does
 * NOT statically import theme entries (that would bundle every theme).
 */
const KNOWN_THEMES = new Set(["dark-luxury", "contemporary-minimal", "warm-craft"]);

export function isLoadableTheme(themeId: string): boolean {
  return KNOWN_THEMES.has(themeId);
}

export async function loadThemeEntry(themeId: string): Promise<never> {
  throw new Error(
    `loadThemeEntry(${themeId}) is not available in per-theme bundles. ` +
      "Serve the theme's own index.js (see src/entries/<theme-id>.ts)."
  );
}
