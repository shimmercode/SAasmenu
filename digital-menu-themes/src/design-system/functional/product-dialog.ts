import { DialogAccessibility } from "../../core/accessibility/dialog-accessibility.js";
import type { ThemeContext } from "../../core/theme-context.js";
import { formatPrice } from "../../core/formatters/currency.js";
import { $ } from "../../core/utils/dom.js";

/**
 * Product detail dialog controller (theme-agnostic behavior).
 * Expects a <dialog data-product-dialog> with [data-dialog-close],
 * [data-dialog-quantity], [data-dialog-add] controls. Themes style it.
 */
export class ProductDialogController {
  private readonly dialog: HTMLDialogElement | null;
  private readonly accessibility: DialogAccessibility | null;
  private currentProductId: string | null = null;
  private quantity = 1;

  constructor(private readonly context: ThemeContext) {
    this.dialog = $("dialog[data-product-dialog]") as HTMLDialogElement | null;
    this.accessibility = this.dialog ? new DialogAccessibility(this.dialog) : null;
  }

  init(): void {
    if (!this.dialog || !this.accessibility) return;

    document.addEventListener("click", (event) => {
      const trigger = (event.target as HTMLElement).closest<HTMLElement>("[data-product-open]");
      if (trigger) {
        const productId = trigger.getAttribute("data-product-open");
        if (productId) this.open(productId);
      }
    });

    this.dialog.addEventListener("click", (event) => {
      const target = event.target as HTMLElement;
      if (target.closest("[data-dialog-close]")) {
        this.close();
        return;
      }
      if (target.closest("[data-dialog-qty-minus]")) {
        this.setQuantity(Math.max(1, this.quantity - 1));
      }
      if (target.closest("[data-dialog-qty-plus]")) {
        this.setQuantity(Math.min(99, this.quantity + 1));
      }
      if (target.closest("[data-dialog-add]")) {
        if (this.currentProductId) {
          this.context.cartService.add(this.currentProductId, this.quantity);
          this.context.events.emit({
            type: "cart:add",
            productId: this.currentProductId,
            quantity: this.quantity
          });
          this.close();
        }
      }
    });

    this.dialog.addEventListener("close", () => {
      this.context.events.emit({ type: "product:close", productId: this.currentProductId ?? undefined });
      this.currentProductId = null;
    });
  }

  open(productId: string): void {
    if (!this.dialog || !this.accessibility) return;
    const product = this.context.productService.getById(productId);
    if (!product) return;
    this.currentProductId = productId;
    this.quantity = 1;
    this.populate(product.id, product.name, product.description ?? "", product.price, product.image?.src ?? "");
    this.accessibility.open();
    this.context.events.emit({ type: "product:open", productId });
  }

  close(): void {
    this.accessibility?.close();
  }

  private populate(id: string, name: string, description: string, price: number, imageSrc: string): void {
    const dialog = this.dialog;
    if (!dialog) return;
    const setText = (selector: string, value: string): void => {
      const node = dialog.querySelector(selector);
      if (node) node.textContent = value;
    };
    setText("[data-dialog-name]", name);
    setText("[data-dialog-description]", description);
    setText("[data-dialog-price]", formatPrice(price, this.context.menuService.getRestaurant().currency));
    setText("[data-dialog-quantity-value]", String(this.quantity));
    const img = this.dialog.querySelector<HTMLImageElement>("[data-dialog-image]");
    if (img) {
      if (imageSrc) {
        img.src = imageSrc;
        img.alt = name;
        img.hidden = false;
      } else {
        img.removeAttribute("src");
        img.hidden = true;
      }
    }
    this.dialog.setAttribute("data-product-id", id);
  }

  private setQuantity(value: number): void {
    this.quantity = value;
    if (!this.dialog) return;
    const node = this.dialog.querySelector("[data-dialog-quantity-value]");
    if (node) node.textContent = String(value);
  }
}
