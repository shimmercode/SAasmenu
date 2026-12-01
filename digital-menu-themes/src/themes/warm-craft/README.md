# Warm Craft

**ID:** `warm-craft` · **Version:** 1.0.0 · **Status:** active · **Direction:** rtl

Warm, tactile artisan bakery and café menu. Paper tones, earthy ink, terracotta
accents, organic arch-shaped image frames, and handcrafted product groupings.

## Signature

Arch-shaped (rounded-top) image frames on the intro cover and every product —
a bakery-window silhouette that no other theme uses.

## Motion

Soft rises + gentle image settles via native CSS. No GSAP, no timelines.
Reduced motion: static, fully revealed.

## Structure

- `views/` — menu, header, navigation, featured, categories, product, product-dialog, cart, footer
- `components/` — brand-mark, organic-product, category-heading, price-display
- `styles/` — header, navigation, featured, products, dialogs, cart, footer, responsive, motion
- `tokens.scss` — paper / earthy ink / terracotta palette
- `motion.ts` — shared MotionEngine (native CSS only)
- `interactions.ts` — shared controllers + theme motion

## Preview

`npm run prototypes && npm run dev` → `/prototypes/warm-craft/`
