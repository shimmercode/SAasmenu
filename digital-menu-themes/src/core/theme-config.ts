/** Read the validated theme config embedded by PHP (`data-theme-config` on <html>). */

export interface ThemeConfig {
  logoMode?: "mark" | "wordmark" | "both" | "hidden";
  showCover?: boolean;
  showDescription?: boolean;
  showFeatured?: boolean;
  showProductImages?: boolean;
  showPrices?: boolean;
  accentColor?: string;
  fontChoice?: "default" | "serif" | "sans";
  [key: string]: unknown;
}

export function readThemeConfig(doc: Document = document): ThemeConfig {
  const raw = doc.documentElement.getAttribute("data-theme-config");
  if (!raw) return {};
  try {
    const parsed = JSON.parse(raw) as unknown;
    if (typeof parsed === "object" && parsed !== null && !Array.isArray(parsed)) {
      return parsed as ThemeConfig;
    }
    return {};
  } catch {
    return {};
  }
}

export function readThemeId(doc: Document = document): string {
  return doc.documentElement.getAttribute("data-theme") ?? "";
}
