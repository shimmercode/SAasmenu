# Gallery

Owner review tool (not part of the production SaaS). Lists all implemented themes
with metadata and links to live prototype previews.

- Dev: `npm run dev` → `/gallery/`
- PHP hosting (future): `gallery/index.php` lists themes via `ThemeRegistry`.

The gallery never recreates themes; it links to the actual rendered prototypes
(`/prototypes/<theme-id>/`) which run the real theme bundles.
