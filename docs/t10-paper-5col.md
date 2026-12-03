# T10 — paper-5col (Reference R8: Korean café printed menu)

**Architecture:** editorial printed-menu sheet. Centred title block; sections (e.g. BRUNCH / DESSERT / DRINKS) each a 5-column grid with dashed vertical dividers, numbered items, round plate photos, prices; a bordered «Signature recommendation» box at the end.
**Mode:** light, paper. **Tags:** روشن، مینیمال، چاپی، کافه، دسر. **Best dataset:** Atelier Coffee (6 categories map to 6 sections).
**Image kinds:** `topdown` / clean 1:1 plates on white round base, neutral background, consistent angle & light (important: this theme exposes inconsistent photography).

## Intent
A beautiful typographic menu sheet: calm, dense, orderly. It should look printable. Character comes from hairlines, numbering, dashed dividers, botanical ornaments.

## Tokens (sample from R8)
```
--c-bg:#FBF6EF  (add faint paper noise, CSS only or tiny tile)   --c-ink:#3A2417  --c-muted:#8B7765
--c-accent:#D9B58A (time tag bg)  --c-dash:#C9B8A6  --c-line:#3A2417 (rules 1px)  --c-surface:#FFFFFF (plate base)
--r-pill:999  --r-md:16     container 1200
```
Type: venue title 40 (Persian) + Latin subtitle `CAFE & DESSERT` `lang=en` uppercase tracked .3em (Latin only) 12; section title 36 ink; item number 12 muted (۰۱…۰۵); item name 16 ink; description 12.5 muted (no italics in Persian); price 15 ink; combo title 14.

## Desktop wireframe 1440×900 (this theme's hero layout)
```
┌────────────────────────────────────────────────────────────────────┐
│                         ◦ آتلیه کافی ◦                             │
│                      ── CAFE & DESSERT ──                          │
│ صبحانه و برانچ ╌╌╌╌╌╌╌╌╌╌╌╌╌╌╌╌╌╌╌╌╌╌╌╌╌╌╌╌╌╌╌╌ 🌿(SVG branch)    │
│ [ساعت ۱۰ تا ۱۴]  (tan tag, from category.note)                      │
│ ۰۱      ┊ ۰۲      ┊ ۰۳      ┊ ۰۴      ┊ ۰۵                         │
│ نام      ┊ نام      ┊ نام      ┊ نام      ┊ نام                    │
│ توضیح۳خط ┊ توضیح…   ┊ …        ┊ …        ┊ …                      │
│ (◯plate)┊ (◯plate) ┊ (◯plate) ┊ (◯plate) ┊ (◯plate)               │
│ ۳۸٬۰۰۰   ┊ ۳۵٬۰۰۰   ┊ …        ┊ …        ┊ …                      │
│ ─ second row of 5 (items 06–10), dashed dividers continue ─        │
│ دسرها ╌╌╌╌╌╌╌╌╌╌╌╌╌╌╌╌╌╌╌╌╌╌╌╌╌╌╌╌╌╌╌╌╌╌╌╌╌╌╌╌╌╌╌ 🌿            │
│ …same grid…                                                        │
│ ┌ پیشنهاد ویژه ─────────────────────────────────────────────┐      │
│ │ (combo plate)(combo cup)  ساندو + لاته ۶۵٬۰۰۰ │ (…)  ۶۰٬۰۰۰ │      │
│ └───────────────────────────────────────────────────────────┘      │
│ footer: address · phone · social                                   │
└────────────────────────────────────────────────────────────────────┘
```
Dashed vertical dividers: 1px dashed `--c-dash`, extend full height of the row. Item blocks are centre-aligned.

## Mobile wireframe 390×844
```
┌────────────────────────────────┐
│       آتلیه کافی               │
│     ── CAFE & DESSERT ──       │
│ [برانچ][دسر][نوشیدنی]→ sticky mini pills
│ صبحانه و برانچ ╌╌╌╌╌ 🌿        │
│ [۱۰ تا ۱۴]                      │
│ ۰۱        ┊ ۰۲                 │  2 columns, dashed divider between
│ نام        ┊ نام                │
│ توضیح…     ┊ توضیح…             │
│ (plate)   ┊ (plate)            │  plate = 100% col width round
│ ۳۸٬۰۰۰     ┊ ۳۵٬۰۰۰              │
│ ╌╌╌╌╌╌╌╌╌╌╌╌ (row rule) ╌╌╌╌╌ │
│ …                              │
│ odd last item: horizontal row (plate start, text end) spanning 2 cols
└────────────────────────────────┘
```
Breakpoints: ≥1100 → 5 columns; 768–1099 → 3 columns; <768 → 2 columns.

## Detail
Tap an item → centred paper-card modal (desktop) / sheet (mobile): large plate photo, name, description, ingredients as dotted list (leader dots), allergens icons with labels, status, gallery.

## Signature details
numbering ۰۱…, dashed dividers, hairline rules with botanical SVG branch at the end, tan time tag, bordered signature combo box with two combos, paper texture, Latin tracked subtitle, `@media print` stylesheet (A4, black on white, dividers kept, no sticky UI).

## Acceptance
- Sections of 10+ items render as rows of 5 (desktop) without orphan misalignment.
- Plates look uniform (same crop, same white base, same shadow).
- Persian numbering and prices use the font correctly (specimen verified).
- Print preview screenshot included.
