# VISUAL-QA.md

## Checklist (per theme)

- [ ] First screen: restaurant identity + personality + navigation clear
- [ ] Intro, nav, featured, every category, products, dialog, cart, footer inspected
- [ ] Long Persian names/descriptions do not overflow (320–1440px)
- [ ] Missing logo/cover/image states look intentional
- [ ] Unavailable + empty-category states designed
- [ ] Three pilots recognizable as distinct identities in screenshots
- [ ] Photography supports the brand (no unrelated stock)

## Status

Visual regression specs exist (`tests/visual/`). Browser execution requires CI
(Playwright binaries unavailable in the build sandbox). Owner review via live
preview is the visual approval gate — internal QA ≠ visual approval.
