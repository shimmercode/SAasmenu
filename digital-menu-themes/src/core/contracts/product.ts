import type { ImageAsset } from "./restaurant.js";

export interface ProductOption {
  id: string;
  label: string;
  priceDelta?: number;
}

export interface ProductOptionGroup {
  id: string;
  name: string;
  required?: boolean;
  options: ProductOption[];
}

export interface Product {
  id: string;
  categoryId: string;
  name: string;
  description?: string;
  image?: ImageAsset | null;
  price: number;
  compareAtPrice?: number | null;
  isAvailable: boolean;
  isFeatured?: boolean;
  isNew?: boolean;
  allergens?: string[];
  options?: ProductOptionGroup[];
  sortOrder: number;
}
