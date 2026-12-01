# CHANGELOG.md

## 1.0.0 — 2026-12-01

Initial theme subsystem release (three pilot themes).

### Added

- PHP rendering engine (`php/`): registry, resolver, renderer, asset manager, config,
  manifest, normalizer, validator, escaping helpers.
- Data contracts (`contracts/` + `src/core/contracts/`): restaurant, menu, category,
  product, cart, theme, events.
- Design system (`src/design-system/`): tokens, foundations, utilities, functional
  controllers (dialog, cart, category nav, quantity, image loader, motion).
- Motion layer (`src/motion/`): preferences, IntersectionObserver reveals, presets.
- Three pilot themes:
  - `dark-luxury` — Dark Luxury Editorial (GSAP intro, editorial dish presentation).
  - `contemporary-minimal` — Contemporary Minimal (typographic lists, asymmetric features).
  - `warm-craft` — Warm Craft (organic frames, tactile groupings, paper warmth).
- Prototypes generator + fixtures (Persian sample menu, 3 categories, 12 products).
- Gallery review tool (`gallery/`).
- Toolchain: Vite 5 multi-entry build, TypeScript 5 strict, ESLint, Stylelint, Prettier,
  Playwright specs (browser/a11y/visual), unit tests (node:test via tsx), validation scripts.
- Docs: architecture, design system, theme strategy/differentiation, motion system,
  RTL guidelines, research, QA checklists, licenses.

### Notes

- Repository contained no SaaS core at build time; integration is via the documented
  `ThemeEngine::render()` adapter against fixtures/prototypes (see `ARCHITECTURE.md`).
- Playwright browser execution requires CI (browser binaries unavailable in the build
  sandbox). Unit tests, typecheck, lint, and production build are verified locally.
