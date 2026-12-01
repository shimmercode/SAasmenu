# ACCESSIBILITY-QA.md

## Checklist

- [ ] Heading hierarchy (one h1, logical h2/h3)
- [ ] Contrast: text ≥ 4.5:1, large text ≥ 3:1 (verify per theme palette)
- [ ] All interactive elements have accessible names
- [ ] Dialog: focus trap, Escape, restore, labelled title
- [ ] Focus indicators visible (`:focus-visible`)
- [ ] Image alt text (decorative = empty alt)
- [ ] Touch targets ≥ 44px
- [ ] Reduced motion respected (CSS + JS)
- [ ] Screen-reader announcements for cart actions

## Status

axe-core specs authored (`tests/accessibility/`); execution requires CI.
Contrast of pilot palettes should be verified with a tool before launch.
