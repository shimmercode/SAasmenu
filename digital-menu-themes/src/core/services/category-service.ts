import type { MenuCategory } from "../contracts/category.js";
import { MenuService } from "./menu-service.js";

export class CategoryService {
  constructor(private readonly menuService: MenuService) {}

  listVisible(): MenuCategory[] {
    return this.menuService.getCategories();
  }

  getById(categoryId: string): MenuCategory | undefined {
    return this.menuService.getCategory(categoryId);
  }

  /** Scroll a category section into view, accounting for the sticky nav height. */
  scrollToCategory(categoryId: string, doc: Document = document): boolean {
    const section = doc.querySelector<HTMLElement>(`[data-category-id="${CSS.escape(categoryId)}"]`);
    if (!section) return false;
    section.scrollIntoView({ behavior: "auto", block: "start" });
    return true;
  }
}
