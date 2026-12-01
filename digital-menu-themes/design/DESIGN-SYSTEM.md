# DESIGN-SYSTEM.md

## Purpose

Shared engineering rules and primitives (Layer C). The system defines tokens,
foundations, utilities, and functional controllers — it does **not** force themes
to share visual composition. Each theme owns its look via `--theme-*` tokens.

## Tokens

| Group | File | Key values |
|-------|------|------------|
| Global | `src/design-system/tokens/global.scss` | spacing scale, radius, motion durations/easings, z-index, content widths, touch target (44px) |
| Typography | `src/design-system/tokens/typography.scss` | Vazirmatn + Noto Naskh Arabic stacks, fluid `clamp()` scale, Persian line heights |
| Spacing | `src/design-system/tokens/spacing.scss` | semantic gaps, section rhythm |
| Radius | `src/design-system/tokens/radius.scss` | card/button/image radii |
| Shadows | `src/design-system/tokens/shadows.scss` | sm/md/lg/dialog (restrained) |
| Motion | `src/design-system/tokens/motion.scss` | micro 140ms → editorial 640ms |
| Z-index | `src/design-system/tokens/z-index.scss` | base 1, sticky 20, overlay 50, dialog 60, toast 70 |

Theme tokens (`--theme-bg`, `--theme-text`, `--theme-accent`, `--theme-line`,
`--theme-display-font`, …) are defined per theme in `tokens.scss` with semantic
names (never `--color-1`).

## Foundations

`reset`, `typography`, `spacing`, `layout`, `accessibility` (focus-visible +
reduced-motion), `motion` (reveal primitives), `rtl` (logical properties, bidi
isolation), `responsive` (mobile-first mixins: 480/768/1024/1440).

## Utilities

`visually-hidden`, `focus-ring`, `text-balance`, `container`, `safe-area`.

## Functional controllers (theme-agnostic behavior)

| Controller | File | Binds to |
|------------|------|----------|
| Product dialog | `functional/product-dialog.ts` | `dialog[data-product-dialog]`, `[data-product-open]`, `[data-dialog-*]` |
| Cart | `functional/cart-controller.ts` | `[data-cart-toggle/panel/items/total/count/empty]`, `[data-cart-add/inc/dec/remove]` |
| Category nav | `functional/category-navigation.ts` | `[data-category-link]`, `[data-category-id]` |
| Quantity | `functional/quantity-controller.ts` | `[data-quantity]` |
| Image loader | `functional/image-loader.ts` | `img[data-lazy]` |
| Motion | `functional/motion-controller.ts` | `[data-reveal]` |

Themes style the DOM these controllers operate on; they never reimplement the behavior.

## Typography rules

- Persian line heights: tight 1.35, normal 1.7, relaxed 1.9.
- No letter-spacing on Persian text (breaks joined glyphs). Latin micro-labels may track.
- `clamp()` for fluid scale; test long Persian names/descriptions at 320px.
