import type { Product } from "../contracts/product.js";
import { MenuService } from "./menu-service.js";

export class ProductService {
  constructor(private readonly menuService: MenuService) {}

  getById(productId: string): Product | undefined {
    return this.menuService.getProduct(productId);
  }

  listAvailable(categoryId?: string): Product[] {
    const categories = categoryId
      ? [this.menuService.getCategory(categoryId)].filter((c) => c !== undefined)
      : this.menuService.getCategories();
    return categories.flatMap((c) => c.products.filter((p: Product) => p.isAvailable));
  }

  isPurchasable(product: Product): boolean {
    return product.isAvailable && this.menuService.getSettings().orderingEnabled;
  }
}
