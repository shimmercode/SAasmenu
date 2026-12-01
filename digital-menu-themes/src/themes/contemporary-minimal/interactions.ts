import type { ThemeContext } from "../../core/theme-context.js";
import { ProductDialogController } from "../../design-system/functional/product-dialog.js";
import { CartController } from "../../design-system/functional/cart-controller.js";
import { CategoryNavigationController } from "../../design-system/functional/category-navigation.js";
import { QuantityController } from "../../design-system/functional/quantity-controller.js";
import { ImageLoaderController } from "../../design-system/functional/image-loader.js";
import { initContemporaryMotion } from "./motion.js";

/** Contemporary Minimal interaction wiring. */
export function initContemporaryInteractions(context: ThemeContext): void {
  new ProductDialogController(context).init();
  new CartController(context).init();
  new CategoryNavigationController(context).init();
  new QuantityController().init();
  new ImageLoaderController().init();
  initContemporaryMotion();
}
