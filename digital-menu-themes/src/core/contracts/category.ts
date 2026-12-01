import type { ImageAsset } from "./restaurant.js";
import type { Product } from "./product.js";

export interface MenuCategory {
  id: string;
  name: string;
  description?: string;
  image?: ImageAsset | null;
  sortOrder: number;
  isVisible: boolean;
  products: Product[];
}
