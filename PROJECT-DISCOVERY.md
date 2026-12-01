# PROJECT-DISCOVERY.md — Phase 0 Repository Baseline

**Date:** 2026-12-01
**Branch:** `arena/1efe2cbf-saasmenu` (branched from `main` @ `f9cf0a5`)
**Scope:** Verification only. No production code was changed in this phase.

---

## 1. Repository structure (verified)

```
SAasmenu/
└── README.md        # single line: "# SAasmenu"
```

`git ls-files` returns exactly one file: `README.md`.
Single commit on `main`: `f9cf0a5 Initial commit`.
Working tree is clean. There is **no application code in the repository**.

## 2. PHP version and framework

**None present.** No `composer.json`, no PHP files, no framework (no Laravel/Symfony/custom bootstrap).
The sandbox has no PHP runtime (`php: command not found`) and Debian apt mirrors are unreachable
from this environment, so PHP cannot be executed here. All PHP in this subsystem is therefore
written for **PHP 7.4+ compatibility** (no PHP 8-only syntax: no union types, no `match`, no
named arguments, no attributes, no `str_contains`) and must be syntax-verified in CI or on the
production host. The production PHP version must be confirmed by the owner before go-live.

## 3. Existing frontend technology

**None present.** No `package.json`, no JS/TS/SCSS, no templates, no static assets.

## 4. Public menu rendering lifecycle

**Does not exist yet.** There is no public route, no controller, no view layer, no tenant
resolution, no QR route. The subsystem therefore ships with:

- `php/ThemeEngine.php` — the callable rendering engine (Layer B).
- `prototypes/` — static, fixture-driven previews of each theme for owner review.
- `gallery/` — review tool that links to the prototypes.

When the SaaS core is built (or provided), the existing public-menu route only needs to call
`ThemeEngine::render($restaurantId, $themeId, $config)` with normalized DTOs. See
`digital-menu-themes/ARCHITECTURE.md` § "Integration bridge".

## 5. Existing tenant architecture

**None present.** No database, no migrations, no tenant model, no auth, no billing.

## 6. Existing menu data structure

**None present.** The canonical contract in `digital-menu-themes/contracts/` and
`src/core/contracts/` is therefore the *target* contract. `php/MenuDataNormalizer.php`
accepts plain arrays (the shape any future ORM/DB layer can produce) and is the single
adaptation point. A mapping table for the future real schema is documented in
`ARCHITECTURE.md` § "Data mapping (future SaaS core)".

## 7. Existing theme implementation

**None present.** No themes, no theme registry, no theme selection storage.

## 8. Existing asset handling

**None present.** Asset resolution is owned by `php/ThemeAssetManager.php`, reading the Vite
build manifest. Production serves prebuilt files from `public/themes/`; Node/Vite are
dev/CI-only, per the brief.

## 9. Existing build tools

**None present.** This subsystem introduces its own isolated toolchain under
`digital-menu-themes/` (Vite 5, TypeScript 5, sass, PostCSS/autoprefixer, ESLint 8,
Stylelint 16, Prettier 3, Playwright 1.4x, `tsx` for TS scripts/tests). Versions are pinned
in `package.json` with a committed lockfile.

## 10. Current tests

**None present.** This subsystem introduces: unit tests (`tests/unit`, node:test via `tsx`),
Playwright browser + accessibility specs (`tests/browser`, `tests/accessibility`), visual
specs (`tests/visual`), and validation scripts (`scripts/`). Playwright browser binaries
cannot be downloaded from this sandbox (CDN not in the allowed host list), so browser/visual
tests are authored but must be executed in CI or on a machine with browser access. This is
stated honestly in `qa/` and in every phase report — no fake QA results.

## 11. Git branch and working tree status

- Current branch: `arena/1efe2cbf-saasmenu` (active, per Arena session).
- Base: `main` @ `f9cf0a5`.
- Status at discovery: clean (only `README.md` tracked).
- No force-push, no history rewrite, no user work to preserve (repository was empty).

## 12. Protected files and modules

There is no existing application to protect. The following are treated as protected going
forward and are **not** modified by the theme subsystem:

- `README.md` (repo root) — left untouched.
- Any future SaaS core (auth, tenants, billing, DB, admin panel) — the theme subsystem must
  never write to it; integration is via the documented adapter only.
- `.git/` — never touched.

## 13. Integration risks

| # | Risk | Mitigation in this subsystem |
|---|------|------|
| R1 | No SaaS core exists; "integration" cannot be verified against real tenant data | Engine accepts plain-array DTOs; fixtures + prototypes demonstrate the contract; adapter documented |
| R2 | Production PHP version unknown | PHP 7.4-compatible syntax only; owner must confirm version |
| R3 | No PHP runtime in sandbox | PHP lint deferred to CI; code reviewed manually; no claims of PHP execution |
| R4 | Playwright browsers unavailable in sandbox | Specs authored; execution deferred to CI; stated in QA docs |
| R5 | Font licensing (IRANSansX etc.) | Only OFL fonts used (Vazirmatn, Noto Naskh Arabic), self-hosted via Fontsource; see `LICENSES.md` |
| R6 | Food photography licensing | `image_search` assets recorded in `research/IMAGE-LICENSES.md` as "verify before commercial use" — not claimed as licensed |
| R7 | Future real schema may differ from target contract | `MenuDataNormalizer` is the single mapping point; optional fields degrade gracefully |

## 14. Compatibility constraints

- **PHP:** 7.4+ syntax ceiling. No Node required on production. Prebuilt assets only.
- **Browsers:** mobile-first; targets modern mobile Safari/Chrome (CSS logical properties,
  `dialog` with fallback, `scroll-snap`, `clamp()`).
- **Direction:** RTL-first (`fa`), LTR-safe via logical properties. No hardcoded `left/right`
  for layout.
- **Fonts:** WOFF2, `font-display: swap`, self-hosted, Persian-capable only.
- **No runtime CDNs.** All JS/CSS/fonts/icons local.

## 15. Exact implementation plan (per prescribed architecture)

Because the repository is empty, the prescribed four-layer architecture is implemented as a
**self-contained subsystem** that can later be mounted into the SaaS core without changes:

- **Layer A (SaaS core):** absent — represented by the documented adapter + fixtures.
- **Layer B (Theme Rendering Engine):** `digital-menu-themes/php/` (registry, resolver,
  renderer, asset manager, normalizer, validator, manifest).
- **Layer C (Design system + shared frontend):** `src/core/`, `src/design-system/`, `src/motion/`.
- **Layer D (Themes):** `src/themes/{dark-luxury, contemporary-minimal, warm-craft}/`, each with
  independent PHP views, SCSS partials, TS entry, tokens, manifest, and README.

Phases executed in this session (per §24, without skipping):

1. **Phase 0** — this report.
2. **Phase 1** — `research/` (visual research, reference library, design opportunities).
3. **Phase 2** — `design/THEME-STRATEGY.md`, `design/THEME-DIFFERENTIATION.md`.
4. **Phase 3** — folder structure, package/Vite/TS/SCSS config, PHP engine, contracts.
5. **Phase 4** — design system (`design/DESIGN-SYSTEM.md` + tokens/foundations/utilities).
6. **Phase 5** — three pilot themes, each complete and independently art-directed.
7. **Phase 6** — integration via fixtures/prototypes (real SaaS core absent — see R1).
8. **Phase 7** — typecheck, lint, build, unit tests, validation scripts (browser/visual deferred, R4).
9. **Phase 8** — owner review via live preview + `gallery/` + `prototypes/`.
10. **Phase 9** — **not started**; requires owner approval of the three pilots.

### Conflicts with the prescribed architecture and smallest adapters

| Prescribed | Reality | Adapter |
|---|---|---|
| "Existing PHP SaaS application" | Repository empty | Subsystem is standalone; integration = one documented function call (`ThemeEngine::render`) |
| "Map existing DB fields" | No DB | Target contract + normalizer as the mapping point; mapping table in `ARCHITECTURE.md` |
| "Inspect existing fonts" | No fonts | OFL fonts via Fontsource (Vazirmatn, Noto Naskh Arabic); documented in `LICENSES.md` |
| "Existing public-menu route" | No route | Prototypes + gallery serve as review surfaces; route integration documented, not invented |
| PHP/Playwright execution | No runtimes in sandbox | Authored + deferred to CI; honestly reported |

No architectural substitution was made: PHP + TS + SCSS + Vite, four layers, three pilot
themes, no framework migration, no CDN runtime dependencies.
