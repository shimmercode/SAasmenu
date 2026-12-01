export type MenuEvent =
  | { type: "category:select"; categoryId: string }
  | { type: "product:open"; productId: string }
  | { type: "product:close"; productId?: string }
  | { type: "cart:add"; productId: string; quantity: number }
  | { type: "cart:remove"; productId: string }
  | { type: "cart:update"; productId: string; quantity: number }
  | { type: "cart:open" }
  | { type: "cart:close" }
  | { type: "theme:ready"; themeId: string };
