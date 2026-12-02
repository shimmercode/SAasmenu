#!/bin/bash
# check-detail — Validate detail view completeness
# Usage: ./check-detail.sh <html-file>
# Exit: 0 = valid, 1 = missing features

set -euo pipefail

FILE="${1:-theme-preview/theme-04.html}"

echo "=== check-detail ==="
echo "Checking: $FILE"
echo ""

python3 << PYEOF
import re, sys

with open("$FILE", "r", encoding="utf-8") as f:
    content = f.read()

errors = []
features = []

# Check for detail sheet/modal
if "sheet" in content.lower() or "modal" in content.lower() or "lightbox" in content.lower():
    features.append("Detail view (sheet/modal/lightbox)")
    print("✅ Detail view found")
else:
    errors.append("No detail view found")
    print("❌ No detail view")

print("")

# Check for required detail elements
required_elements = {
    "name": ["name", "نام"],
    "price": ["price", "قیمت", "تومان"],
    "description": ["description", "توضیحات", "desc"],
    "ingredients": ["ingredients", "مواد", "ترکیبات"],
    "allergens": ["allergens", "آلرژن", "حساسیت"],
    "status": ["available", "موجود", "ناموجود"],
}

print("Detail view elements:")
for element, keywords in required_elements.items():
    found = any(kw in content for kw in keywords)
    if found:
        features.append(element)
        print(f"  ✅ {element}")
    else:
        errors.append(f"Missing: {element}")
        print(f"  ❌ {element}")

print("")

# Check for gallery/lightbox
if "gallery" in content.lower() or "lightbox" in content.lower():
    features.append("Gallery/Lightbox")
    print("✅ Gallery/Lightbox found")
else:
    warnings.append("No gallery/lightbox")
    print("⚠️  No gallery/lightbox")

print("")

# Check for deep link (#p-id)
if "#p-" in content or "history.replaceState" in content or "location.hash" in content:
    features.append("Deep link (#p-id)")
    print("✅ Deep link (#p-id) found")
else:
    errors.append("No deep link (#p-id)")
    print("❌ No deep link (#p-id)")

print("")

# Check for ESC key handling
if "Escape" in content or "keydown" in content:
    features.append("ESC key handling")
    print("✅ ESC key handling found")
else:
    errors.append("No ESC key handling")
    print("❌ No ESC key handling")

print("")

if errors:
    print("ERRORS:")
    for e in errors:
        print(f"  - {e}")
    sys.exit(1)
else:
    print(f"✅ PASS — {len(features)} features found")
    sys.exit(0)
PYEOF
