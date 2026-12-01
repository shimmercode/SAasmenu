# CONTRIBUTING.md

## Adding a new theme

1. Copy the structure of an existing theme (do **not** copy its visuals):
   `src/themes/<new-id>/` with `theme.json`, `manifest.ts`, `entry.ts`, `tokens.scss`,
   `theme.scss`, `motion.ts`, `interactions.ts`, `views/`, `components/`, `styles/`,
   `assets/`, `README.md`.
2. Register the entry in `vite.config.ts` (`rollupOptions.input`) and add
   `src/entries/<new-id>.ts`.
3. Write independent PHP views. Reusing another theme's view markup is a defect —
   `npm run validate:isolation` fails the build if two themes share view structure.
4. Write independent SCSS partials under the theme namespace (e.g. `.theme-<id>`,
   `.wc-…`). Never add theme-specific CSS to `src/design-system/`.
5. Wire shared controllers (`src/design-system/functional/`) in `interactions.ts`;
   keep visuals in the theme.
6. Add a prototype fixture + generator entry (`scripts/generate-prototypes.mjs`) and a
   gallery card. Add Playwright coverage under `tests/`.
7. Run: `npm run typecheck && npm run lint && npm run lint:styles && npm run build &&
   npm run validate:themes && npm run validate:assets && npm run validate:isolation`.

## Rules

- **No database access from themes.** Render the normalized DTO only.
- **No universal product card.** Each theme designs its own product presentation.
- **Escape everything.** Use `e()` / `url()` in PHP; no `innerHTML` with data in TS.
- **Logical CSS properties** for all layout (`margin-inline`, `inset-inline`, …).
- **Persian-first.** Test with `tests/fixtures/sample-menu.json` (real Persian content).
- **Reduced motion** must work: check `prefers-reduced-motion` in CSS and JS.
- **No runtime CDNs.** Fonts/icons/libs are local. No new dependency without justification.
- **PHP 7.4-compatible syntax** in `php/` and theme views.

## Commit style

Logical groups (foundation → contracts → design system → theme → integration → QA).
Do not commit build output (`public/` is git-ignored) or secrets.
