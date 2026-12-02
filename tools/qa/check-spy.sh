#!/bin/bash
# check-spy — Validate scroll-spy and sticky navigation
# Usage: ./check-spy.sh <html-file>
# Exit: 0 = valid, 1 = missing features

set -euo pipefail

FILE="${1:-theme-preview/theme-04.html}"

echo "=== check-spy ==="
echo "Checking: $FILE"
echo ""

python3 << PYEOF
import re, sys

with open("$FILE", "r", encoding="utf-8") as f:
    content = f.read()

errors = []
features = []

# Check for sticky navigation
if "position: sticky" in content or "position:sticky" in content:
    features.append("Sticky navigation")
    print("✅ Sticky navigation found")
else:
    errors.append("No sticky navigation")
    print("❌ No sticky navigation")

print("")

# Check for scroll-spy (IntersectionObserver)
if "IntersectionObserver" in content:
    features.append("Scroll-spy (IntersectionObserver)")
    print("✅ Scroll-spy found")
else:
    errors.append("No scroll-spy (IntersectionObserver)")
    print("❌ No scroll-spy")

print("")

# Check for scroll-snap
if "scroll-snap" in content:
    features.append("Scroll-snap")
    print("✅ Scroll-snap found")
else:
    errors.append("No scroll-snap")
    print("❌ No scroll-snap")

print("")

# Check for smooth scrolling
if "scroll-behavior: smooth" in content or "scrollIntoView" in content:
    features.append("Smooth scrolling")
    print("✅ Smooth scrolling found")
else:
    errors.append("No smooth scrolling")
    print("❌ No smooth scrolling")

print("")

# Check for category navigation
if "chip" in content.lower() or "category" in content.lower():
    features.append("Category navigation (chips)")
    print("✅ Category navigation found")
else:
    errors.append("No category navigation")
    print("❌ No category navigation")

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
