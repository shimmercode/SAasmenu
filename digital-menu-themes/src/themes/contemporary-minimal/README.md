# Contemporary Minimal

**ID:** `contemporary-minimal` · **Version:** 1.0.0 · **Status:** active · **Direction:** rtl

Calm, editorial specialty-coffee and brunch menu. Warm white surfaces, confident
sans typography (Vazirmatn), generous whitespace, asymmetric featured blocks,
and typographic product lists (no cards).

## Signature

Text-first product lists with oversized index numerals — the typography is the
visual system. Imagery appears only where it earns its place (intro + featured).

## Motion

Native CSS fades + gentle rises via IntersectionObserver. No GSAP, no timelines.
Reduced motion: static, fully revealed.

## Structure

- `views/` — menu, header, navigation, featured, categories, product, product-dialog, cart, footer
- `components/` — brand-mark, typographic-product, asymmetric-feature, category-heading, price-display
- `styles/` — header, navigation, featured, products, dialogs, cart, footer, responsive, motion
- `tokens.scss` — warm white / ink / matcha palette
- `motion.ts` — shared MotionEngine (native CSS only)
- `interactions.ts` — shared controllers + theme motion

## Preview

`npm run prototypes && npm run dev` → `/prototypes/contemporary-minimal/`
