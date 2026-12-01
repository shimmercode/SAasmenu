# RESPONSIVE-QA.md

## Required widths

320, 360, 375, 390, 430, 768, 1024, 1440.

## Rules

- Mobile-first; desktop composition intentionally adapted (never stretched mobile).
- No horizontal overflow at any width (automated check in `tests/browser/`).
- Sticky nav never obscures category headings (`scroll-margin-block-start`).
- Touch targets ≥ 44px. Safe-area insets respected on cart/dialog.
- Dialogs usable on short viewports (max-block-size + scroll).
