# PERFORMANCE-QA.md

## Budget

- One theme's CSS+JS per page; no unused themes; no runtime CDNs.
- Fonts: WOFF2, required weights only, `font-display: swap`.
- Images: lazy below fold, eager hero, explicit dimensions/aspect-ratio.
- JS: event delegation, passive listeners, no scroll listeners, cleanup on destroy.

## Targets (measure, don't claim)

LCP ≤ 2.5s, INP ≤ 200ms, CLS ≤ 0.1 on mid-range mobile + slow 4G.

## Status

Bundle sizes reported by `npm run validate:assets` after `npm run build`.
Lighthouse measurement requires a browser environment (CI) — not yet run.
