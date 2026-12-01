import type { ThemeManifest } from "../contracts/theme.js";

const MANIFEST_URL = (themeId: string): string => `/themes/${themeId}/theme.json`;

/**
 * Fetch a theme manifest. Manifests are static JSON shipped alongside themes.
 * Returns null on any failure (caller falls back safely).
 */
export async function loadThemeManifest(themeId: string): Promise<ThemeManifest | null> {
  try {
    const response = await fetch(MANIFEST_URL(themeId), { credentials: "same-origin" });
    if (!response.ok) return null;
    const data = (await response.json()) as ThemeManifest;
    if (data.id !== themeId) return null;
    return data;
  } catch {
    return null;
  }
}

export function isValidThemeId(themeId: string, knownIds: readonly string[]): boolean {
  return knownIds.includes(themeId);
}
