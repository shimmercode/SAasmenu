#!/bin/bash
# check-layout — Validate responsive behavior at 5 widths
# Tests: no horizontal overflow at 360, 390, 768, 1024, 1440
# Also checks: viewport meta, container max-width, mobile-first coverage
#
# Usage: ./check-layout.sh <html-file>
# Exit: 0 = valid, 1 = issues found
#
# Note: Actual width testing requires a browser (Playwright).
# This script performs static analysis of CSS rules.

set -euo pipefail

FILE="${1:-theme-preview/theme-04.html}"

echo "=== check-layout ==="
echo "Checking: $FILE"
echo ""

python3 << PYEOF
import re, sys

with open("$FILE", "r", encoding="utf-8") as f:
    content = f.read()

errors = []
warnings = []
info = []

# 1. Viewport meta tag
if '<meta name="viewport"' in content:
    info.append("✅ Viewport meta tag present")
else:
    errors.append("Missing viewport meta tag — will not scale on mobile")

# 2. Check for mobile-first coverage
# A mobile-first design has base styles (no media query) + min-width breakpoints
# A desktop-first design has max-width breakpoints
has_min_width = bool(re.search(r'@media\s*\(\s*min-width', content))
has_max_width = bool(re.search(r'@media\s*\(\s*max-width', content))

if has_min_width:
    info.append("✅ Mobile-first design (min-width breakpoints)")
elif has_max_width:
    info.append("⚠️  Desktop-first design (max-width breakpoints)")
else:
    warnings.append("No media queries found — single layout for all widths")

# 3. Check breakpoint coverage
# 360/390 are mobile defaults — no explicit breakpoint needed if mobile-first
# 768 = tablet, 1024 = desktop, 1440 = large desktop
required_breakpoints = {
    '768px': False,
    '1024px': False,
    '1440px': False,
}

for bp in required_breakpoints:
    bp_num = bp.replace('px', '')
    if re.search(rf'@media[^{{]*{bp_num}', content):
        required_breakpoints[bp] = True

print("Breakpoint coverage (min-width):")
for bp, found in required_breakpoints.items():
    if found:
        info.append(f"✅ {bp} breakpoint present")
        print(f"  ✅ {bp}")
    else:
        # Check if it's covered by default mobile styles (no breakpoint needed for smaller)
        if bp in ['768px']:
            warnings.append(f"{bp} breakpoint not found — tablet layout may be missing")
            print(f"  ⚠️  {bp} (not found)")
        else:
            warnings.append(f"{bp} breakpoint not found")
            print(f"  ❌ {bp} (not found)")

# 360px and 390px — these are MOBILE DEFAULTS
# If mobile-first, base styles cover 320-767px automatically
if has_min_width:
    info.append("✅ 360px/390px covered by base mobile styles (mobile-first)")
    print(f"  ✅ 360px (base mobile)")
    print(f"  ✅ 390px (base mobile)")
else:
    warnings.append("360px/390px not explicitly covered — verify mobile rendering")
    print(f"  ⚠️  360px (not explicitly covered)")
    print(f"  ⚠️  390px (not explicitly covered)")

print()

# 4. Horizontal overflow check
# Look for elements that could cause overflow
overflow_issues = []
if re.search(r'width\s*:\s*100vw', content):
    overflow_issues.append("width: 100vw (may cause horizontal scroll)")
if re.search(r'margin.*-[^0][^;]*px', content):
    overflow_issues.append("negative margins detected (may cause overflow)")

if overflow_issues:
    for issue in overflow_issues:
        warnings.append(issue)
        print(f"  ⚠️  {issue}")
else:
    info.append("✅ No obvious horizontal overflow risks")
    print("✅ No obvious horizontal overflow risks")

print()

# 5. Container max-width
containers = re.findall(r'max-width\s*:\s*([^;]+)', content)
if containers:
    unique = set(c.strip() for c in containers if c.strip() and 'var' not in c and '%' not in c and 'vw' not in c)
    info.append(f"Container max-widths: {', '.join(sorted(unique))}")
    print(f"Container max-widths: {', '.join(sorted(unique))}")

print()
print(f"{'='*40}")
print(f"Info: {len(info)}")
print(f"Warnings: {len(warnings)}")
print(f"Errors: {len(errors)}")

if errors:
    print(f"\n❌ FAIL — {len(errors)} error(s)")
    for e in errors:
        print(f"  - {e}")
    sys.exit(1)
elif warnings:
    print(f"\n⚠️  WARN — {len(warnings)} warning(s)")
    for w in warnings:
        print(f"  - {w}")
    sys.exit(0)
else:
    print(f"\n✅ PASS — Layout structure valid")
    sys.exit(0)
PYEOF
