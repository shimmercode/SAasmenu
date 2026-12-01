export interface ThemeSupports {
  productImages: boolean;
  productOptions: boolean;
  featuredProducts: boolean;
  cart: boolean;
  multilingual: boolean;
}

export interface ThemeManifest {
  id: string;
  name: string;
  description?: string;
  version: string;
  status: "active" | "draft" | "archived";
  direction: "rtl" | "ltr" | "both";
  previewImage?: string;
  suitableFor?: string[];
  tags?: string[];
  supports: ThemeSupports;
  assets: { css: string; js: string };
  configSchema?: Record<string, unknown>;
  defaultConfig?: Record<string, unknown>;
}

export type ThemeId = "dark-luxury" | "contemporary-minimal" | "warm-craft";
