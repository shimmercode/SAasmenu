# FUNCTIONAL-QA.md

## Checklist

- [ ] Theme loads; only active theme assets requested
- [ ] Category nav: click scrolls, active state tracks, keyboard accessible
- [ ] Product dialog: open/close/Escape/backdrop/focus trap/focus restore
- [ ] Add to cart, quantity, remove, totals, empty state
- [ ] Missing images, long names, empty descriptions, empty categories
- [ ] RTL direction + Persian numerals + تومان formatting
- [ ] No JS failure breaks the server-rendered menu

## Status

Unit tests pass locally (`npm run test`). Playwright specs authored
(`tests/browser/`); execution requires CI browser binaries.
