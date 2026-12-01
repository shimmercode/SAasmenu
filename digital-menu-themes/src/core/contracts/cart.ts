export interface CartItem {
  productId: string;
  quantity: number;
  selectedOptions?: Record<string, string>;
}

export interface CartState {
  items: CartItem[];
  updatedAt: number;
}

export interface CartTotals {
  itemCount: number;
  subtotal: number;
  currency: string;
}
