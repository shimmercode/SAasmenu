import type { Product } from "../contracts/product.js";
import { MenuService } from "./menu-service.js";

export class AvailabilityService {
  constructor(private readonly menuService: MenuService) {}

  isAvailable(productId: string): boolean {
    return this.menuService.getProduct(productId)?.isAvailable ?? false;
  }

  unavailableProducts(): Product[] {
    return this.menuService
      .getCategories()
      .flatMap((c) => c.products)
      .filter((p) => !p.isAvailable);
  }
}
