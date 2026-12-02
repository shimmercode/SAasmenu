# MISSING IMAGES REPORT — Template 04

## Summary

| Metric | Value |
|--------|-------|
| Total products (combined) | 140 |
| Atelier Coffee | 67 products, 67 unique photos |
| Blackstone Grill | 73 products, 73 unique photos |
| Overlap between datasets | 0 |
| Missing unique images | **0** |

## Status: ✅ ALL PRODUCTS HAVE UNIQUE IMAGES

Every product in both datasets now has a distinct image file from the shared `images/` pool.

## Image Allocation Strategy

Images were allocated by matching filename keywords to product categories:

| Category | Keyword Match | Example |
|----------|--------------|---------|
| قهوه گرم / سرد | `coffee`, `latte`, `espresso`, `mocha` | `specialty-coffee-latte-art-*` |
| چای و دمنوش | `tea`, `saffron`, `matcha`, `chamomile` | `saffron-tea-persian-*` |
| اسموتی | `smoothie`, `juice` | `fresh-juice-smoothie-*` |
| صبحانه | `pancake`, `waffle`, `toast`, `croissant`, `egg`, `breakfast` | `pancake-stack-*` |
| کیک و دسر | `chocolate`, `cookie`, `cake`, `brownie`, `dessert`, `ferni` | `chocolate-brownie-*` |
| برگر | `burger` | `beef-burger-cheese-*` |
| استیک | `steak`, `tenderloin`, `grilled-beef` | `grilled-beef-tenderloin-*` |
| مرغ | `chicken`, `fried`, `wing`, `crispy` | `crispy-fried-chicken-*` |
| پاستا | `spaghetti`, `pasta` | `spaghetti-bolognese-*` |
| پیش‌غذا | `salad`, `quinoa`, `bowl` | `quinoa-bowl-*` |

## Note

In a production deployment, each product would have its own dedicated photography.
The current implementation uses the shared image pool where filename semantics
match the product category — each product gets a visually distinct photograph.
