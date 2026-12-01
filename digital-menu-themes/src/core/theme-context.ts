import { MenuService } from "./services/menu-service.js";
import { CategoryService } from "./services/category-service.js";
import { ProductService } from "./services/product-service.js";
import { CartService } from "./services/cart-service.js";
import { AvailabilityService } from "./services/availability-service.js";
import { AnalyticsService } from "./services/analytics-service.js";
import { EventBus } from "./utils/events.js";
import { Announcer } from "./accessibility/announcements.js";
import type { ThemeConfig } from "./theme-config.js";

/** Shared runtime context passed to every theme entry. Visuals stay in the theme. */
export interface ThemeContext {
  themeId: string;
  config: ThemeConfig;
  menuService: MenuService;
  categoryService: CategoryService;
  productService: ProductService;
  cartService: CartService;
  availabilityService: AvailabilityService;
  analytics: AnalyticsService;
  events: EventBus;
  announcer: Announcer;
}

export function createThemeContext(themeId: string, config: ThemeConfig, menuService: MenuService): ThemeContext {
  return {
    themeId,
    config,
    menuService,
    categoryService: new CategoryService(menuService),
    productService: new ProductService(menuService),
    cartService: new CartService(menuService),
    availabilityService: new AvailabilityService(menuService),
    analytics: new AnalyticsService(),
    events: new EventBus(),
    announcer: new Announcer()
  };
}
