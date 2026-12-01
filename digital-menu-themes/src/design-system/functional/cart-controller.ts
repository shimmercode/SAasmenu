import type { ThemeContext } from "../../core/theme-context.js";
import type { CurrencyConfig } from "../../core/contracts/restaurant.js";
import { formatPrice } from "../../core/formatters/currency.js";
import { formatCount } from "../../core/formatters/number.js";
import { $, $all } from "../../core/utils/dom.js";

/**
 * Cart controller (theme-agnostic behavior; themes style the cart UI).
 * Binds to [data-cart-toggle], [data-cart-panel], [data-cart-items],
 * [data-cart-total], [data-cart-count], [data-cart-empty].
 */
export class CartController {
  private readonly panel: HTMLElement | null;
  private readonly itemsEl: HTMLElement | null;
  private readonly totalEl: HTMLElement | null;
  private readonly countEls: HTMLElement[];
  private readonly emptyEl: HTMLElement | null;

  constructor(private readonly context: ThemeContext) {
    this.panel = $("[data-cart-panel]");
    this.itemsEl = $("[data-cart-items]");
    this.totalEl = $("[data-cart-total]");
    this.countEls = $all("[data-cart-count]");
    this.emptyEl = $("[data-cart-empty]");
  }

  init(): void {
    document.addEventListener("click", (event) => {
      const target = event.target as HTMLElement;
      const toggle = target.closest("[data-cart-toggle]");
      if (toggle) {
        this.toggle();
        return;
      }
      const addBtn = target.closest<HTMLElement>("[data-cart-add]");
      if (addBtn) {
        const productId = addBtn.getAttribute("data-cart-add");
        if (productId) {
          this.context.cartService.add(productId, 1);
          this.context.events.emit({ type: "cart:add", productId, quantity: 1 });
          this.pulse(addBtn);
        }
        return;
      }
      const incBtn = target.closest<HTMLElement>("[data-cart-inc]");
      if (incBtn) {
        const id = incBtn.getAttribute("data-cart-inc");
        if (id) {
          this.context.cartService.update(id, this.context.cartService.quantityOf(id) + 1);
          this.context.events.emit({ type: "cart:update", productId: id, quantity: this.context.cartService.quantityOf(id) });
        }
        return;
      }
      const decBtn = target.closest<HTMLElement>("[data-cart-dec]");
      if (decBtn) {
        const id = decBtn.getAttribute("data-cart-dec");
        if (id) {
          this.context.cartService.update(id, this.context.cartService.quantityOf(id) - 1);
          this.context.events.emit({ type: "cart:update", productId: id, quantity: this.context.cartService.quantityOf(id) });
        }
        return;
      }
      const removeBtn = target.closest<HTMLElement>("[data-cart-remove]");
      if (removeBtn) {
        const id = removeBtn.getAttribute("data-cart-remove");
        if (id) {
          this.context.cartService.remove(id);
          this.context.events.emit({ type: "cart:remove", productId: id });
        }
      }
    });

    this.context.cartService.subscribe(() => this.render());
    this.render();
  }

  toggle(): void {
    if (!this.panel) return;
    const isOpen = this.panel.classList.toggle("is-open");
    this.panel.setAttribute("aria-hidden", String(!isOpen));
    this.context.events.emit({ type: isOpen ? "cart:open" : "cart:close" });
  }

  private render(): void {
    const state = this.context.cartService.getState();
    const totals = this.context.cartService.totals();
    const currency = this.context.menuService.getRestaurant().currency;

    for (const el of this.countEls) {
      el.textContent = formatCount(totals.itemCount);
      el.hidden = totals.itemCount === 0;
    }
    if (this.totalEl) this.totalEl.textContent = formatPrice(totals.subtotal, currency);
    if (this.emptyEl) this.emptyEl.hidden = state.items.length > 0;
    if (this.itemsEl) {
      this.itemsEl.innerHTML = "";
      for (const item of state.items) {
        const product = this.context.productService.getById(item.productId);
        if (!product) continue;
        this.itemsEl.appendChild(this.renderItem(product.id, product.name, product.price, item.quantity, currency));
      }
    }
  }

  private renderItem(id: string, name: string, price: number, quantity: number, currency: CurrencyConfig): HTMLElement {
    const row = document.createElement("div");
    row.className = "dm-cart-item";
    row.setAttribute("data-cart-item", id);

    const info = document.createElement("div");
    info.className = "dm-cart-item__info";
    const nameEl = document.createElement("span");
    nameEl.className = "dm-cart-item__name";
    nameEl.textContent = name;
    const priceEl = document.createElement("span");
    priceEl.className = "dm-cart-item__price";
    priceEl.textContent = formatPrice(price * quantity, currency);
    info.append(nameEl, priceEl);

    const controls = document.createElement("div");
    controls.className = "dm-cart-item__controls";
    const dec = document.createElement("button");
    dec.type = "button";
    dec.className = "dm-cart-item__btn";
    dec.setAttribute("data-cart-dec", id);
    dec.setAttribute("aria-label", "کاهش تعداد");
    dec.textContent = "−";
    const qty = document.createElement("span");
    qty.className = "dm-cart-item__qty";
    qty.textContent = formatCount(quantity);
    const inc = document.createElement("button");
    inc.type = "button";
    inc.className = "dm-cart-item__btn";
    inc.setAttribute("data-cart-inc", id);
    inc.setAttribute("aria-label", "افزایش تعداد");
    inc.textContent = "+";
    const remove = document.createElement("button");
    remove.type = "button";
    remove.className = "dm-cart-item__remove";
    remove.setAttribute("data-cart-remove", id);
    remove.setAttribute("aria-label", "حذف از سبد");
    remove.textContent = "×";
    controls.append(dec, qty, inc, remove);

    row.append(info, controls);
    return row;
  }

  private pulse(button: HTMLElement): void {
    button.classList.add("is-added");
    setTimeout(() => button.classList.remove("is-added"), 600);
  }
}
