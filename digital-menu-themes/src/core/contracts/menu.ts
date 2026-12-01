import type { Restaurant } from "./restaurant.js";
import type { MenuCategory } from "./category.js";
import type { Product } from "./product.js";

export interface MenuSettings {
  themeId: string;
  themeConfig?: Record<string, unknown>;
  orderingEnabled: boolean;
  showPrices: boolean;
  showUnavailableProducts: boolean;
}

export interface Menu {
  id: string;
  restaurant: Restaurant;
  categories: MenuCategory[];
  featuredProducts?: Product[];
  settings: MenuSettings;
}
