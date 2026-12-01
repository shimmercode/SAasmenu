# Contracts

- `menu-data.schema.json` — the canonical normalized menu DTO (Layer B output, Layer D
  input). Mirrored 1:1 by `src/core/contracts/*.ts`. Only fields listed here may reach a
  theme template. Optional fields must degrade gracefully (no cover image, no description,
  no logo are all normal).
- `theme-manifest.schema.json` — validates every `src/themes/<id>/theme.json`.
- `theme-config.schema.json` — the safe customization surface. Themes declare a narrower
  `configSchema` in their manifest; `ThemeConfig` drops anything undeclared.

Rules: themes never see raw DB rows. The normalizer allowlists fields; the validator
rejects malformed image URLs and unknown theme IDs with safe fallbacks.
