# Dark Luxury Editorial

**ID:** `dark-luxury` · **Version:** 1.0.0 · **Status:** active · **Direction:** rtl

Intimate, editorial fine-dining menu for steakhouses and contemporary restaurants.
Deep charcoal surfaces, serif display type (Noto Naskh Arabic), quiet champagne
prices, numbered dishes with dotted leaders, and large alternating featured blocks.

## Signature

Numbered editorial dish rows (۰۱، ۰۲…) with hairline rules and dotted price
leaders — the menu reads like a printed tasting menu, not a card grid.

## Motion

GSAP intro timeline (rule draw, title rise, cover clip-reveal) + IntersectionObserver
category reveals. No loops, no ScrollTrigger. Reduced motion: static, fully revealed.

## Structure

- `views/` — menu, header, navigation, featured, categories, product, product-dialog, cart, footer
- `components/` — brand-mark, editorial-product, signature-dish, category-heading, price-display
- `styles/` — header, navigation, featured, products, dialogs, cart, footer, responsive, motion
- `tokens.scss` — art-directed palette (espresso/ivory/champagne)
- `motion.ts` — GSAP intro (only theme using GSAP)
- `interactions.ts` — shared controllers + theme motion

## Preview

`npm run prototypes && npm run dev` → `/prototypes/dark-luxury/`
