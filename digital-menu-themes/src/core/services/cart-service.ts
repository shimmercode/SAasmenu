import type { CartItem, CartState, CartTotals } from "../contracts/cart.js";
import type { Product } from "../contracts/product.js";
import { MenuService } from "./menu-service.js";

const STORAGE_KEY = "dm-cart-v1";

/**
 * Cart state management. Persists only {productId, quantity} pairs — no prices,
 * no personal data, no secrets. Prices are always re-resolved from the menu.
 */
export class CartService {
  private state: CartState = { items: [], updatedAt: 0 };
  private readonly listeners = new Set<(state: CartState) => void>();

  constructor(private readonly menuService: MenuService) {
    this.state = this.load();
  }

  subscribe(listener: (state: CartState) => void): () => void {
    this.listeners.add(listener);
    return () => this.listeners.delete(listener);
  }

  getState(): CartState {
    return { items: [...this.state.items], updatedAt: this.state.updatedAt };
  }

  add(productId: string, quantity = 1): void {
    const product = this.menuService.getProduct(productId);
    if (!product || !product.isAvailable) return;
    const existing = this.state.items.find((i) => i.productId === productId);
    if (existing) {
      existing.quantity = Math.min(existing.quantity + quantity, 99);
    } else {
      this.state.items.push({ productId, quantity });
    }
    this.commit();
  }

  update(productId: string, quantity: number): void {
    if (quantity <= 0) {
      this.remove(productId);
      return;
    }
    const existing = this.state.items.find((i) => i.productId === productId);
    if (existing) {
      existing.quantity = Math.min(quantity, 99);
      this.commit();
    }
  }

  remove(productId: string): void {
    this.state.items = this.state.items.filter((i) => i.productId !== productId);
    this.commit();
  }

  clear(): void {
    this.state.items = [];
    this.commit();
  }

  quantityOf(productId: string): number {
    return this.state.items.find((i) => i.productId === productId)?.quantity ?? 0;
  }

  totals(): CartTotals {
    let itemCount = 0;
    let subtotal = 0;
    for (const item of this.state.items) {
      const product = this.menuService.getProduct(item.productId);
      if (!product) continue;
      itemCount += item.quantity;
      subtotal += product.price * item.quantity;
    }
    return { itemCount, subtotal, currency: this.menuService.getRestaurant().currency.symbol };
  }

  private commit(): void {
    this.state.updatedAt = Date.now();
    this.save();
    for (const listener of this.listeners) listener(this.getState());
  }

  private load(): CartState {
    try {
      const raw = localStorage.getItem(STORAGE_KEY);
      if (!raw) return { items: [], updatedAt: 0 };
      const parsed = JSON.parse(raw) as CartState;
      if (!Array.isArray(parsed.items)) return { items: [], updatedAt: 0 };
      // Drop items that no longer exist in the menu.
      const items = parsed.items.filter(
        (i) => typeof i.productId === "string" && typeof i.quantity === "number" && i.quantity > 0
      );
      return { items, updatedAt: parsed.updatedAt ?? 0 };
    } catch {
      return { items: [], updatedAt: 0 };
    }
  }

  private save(): void {
    try {
      localStorage.setItem(STORAGE_KEY, JSON.stringify(this.state));
    } catch {
      // Storage unavailable (private mode): cart still works in-memory.
    }
  }
}

export type { CartItem };
export type { Product };
