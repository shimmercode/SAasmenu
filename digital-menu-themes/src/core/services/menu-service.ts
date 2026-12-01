import type { Menu } from "../contracts/menu.js";
import type { MenuCategory } from "../contracts/category.js";
import type { Product } from "../contracts/product.js";

/**
 * Read-only access to the normalized menu embedded in the page.
 * The menu is rendered server-side (PHP) and embedded as JSON; this service
 * never fetches business data on its own.
 */
export class MenuService {
  private readonly menu: Menu;

  constructor(menu: Menu) {
    this.menu = menu;
  }

  getMenu(): Menu {
    return this.menu;
  }

  getRestaurant() {
    return this.menu.restaurant;
  }

  getCategories(): MenuCategory[] {
    return this.menu.categories.filter((c) => c.isVisible);
  }

  getCategory(categoryId: string): MenuCategory | undefined {
    return this.menu.categories.find((c) => c.id === categoryId);
  }

  getProduct(productId: string): Product | undefined {
    for (const category of this.menu.categories) {
      const found = category.products.find((p) => p.id === productId);
      if (found) return found;
    }
    return this.menu.featuredProducts?.find((p) => p.id === productId);
  }

  getFeaturedProducts(): Product[] {
    return this.menu.featuredProducts ?? [];
  }

  getSettings() {
    return this.menu.settings;
  }
}

/**
 * Read the embedded menu JSON from the page (`<script type="application/json" id="menu-data">`).
 * Returns null when absent (e.g. static prototype without embedded data).
 */
export function readEmbeddedMenu(doc: Document = document): Menu | null {
  const el = doc.querySelector<HTMLScriptElement>("#menu-data");
  if (!el?.textContent) return null;
  try {
    return JSON.parse(el.textContent) as Menu;
  } catch {
    return null;
  }
}
