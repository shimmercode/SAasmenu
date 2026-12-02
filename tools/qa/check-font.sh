#!/bin/bash
# check-font — Verify font loading and declarations
# Usage: ./check-font.sh <html-file>
# Exit: 0 = valid, 1 = issues found

set -euo pipefail

FILE="${1:-theme-preview/theme-04.html}"

echo "=== check-font ==="
echo "Checking: $FILE"
echo ""

python3 << PYEOF
import re, sys

with open("$FILE", "r", encoding="utf-8") as f:
    content = f.read()

errors = []
warnings = []

# Check font-family declarations
font_families = re.findall(r"font-family\s*:\s*([^;]+);", content)
print("Font families found:")
for ff in font_families[:5]:
    print(f"  - {ff.strip()}")

print("")

# Check for Yekan Bakh
if "YekanBakhFaNum" in content:
    print("✅ YekanBakhFaNum declared")
    
    # Check format declaration
    if "format('truetype')" in content:
        print("✅ Correctly declared as format('truetype')")
    elif "format('woff')" in content:
        errors.append("YekanBakhFaNum declared as format('woff') but file is TTF")
        print("❌ YekanBakhFaNum incorrectly declared as format('woff')")
else:
    warnings.append("YekanBakhFaNum not found")
    print("⚠️  YekanBakhFaNum not declared")

print("")

# Check for fake font-weight
if "font-weight" in content:
    weights = re.findall(r"font-weight\s*:\s*(\d+)", content)
    unique_weights = sorted(set(weights))
    print(f"Font weights used: {', '.join(unique_weights)}")
    
    # YekanBakhFaNum should only have 400
    if "YekanBakhFaNum" in content:
        if "700" in weights or "600" in weights or "500" in weights:
            # Check if it's specifically for YekanBakhFaNum
            yekan_blocks = re.findall(r"font-family\s*:\s*['\"]?YekanBakhFaNum['\"]?[^}]*font-weight\s*:\s*(\d+)", content, re.DOTALL)
            if any(int(w) != 400 for w in yekan_blocks):
                errors.append("YekanBakhFaNum has fake font-weight (not 400)")
                print("❌ YekanBakhFaNum has fake weight")
            else:
                print("✅ YekanBakhFaNum only uses weight 400")

print("")

# Check letter-spacing (should not be on Persian text)
if "letter-spacing" in content:
    ls_count = content.count("letter-spacing")
    warnings.append(f"letter-spacing found {ls_count} time(s) — verify not on Persian text")
    print(f"⚠️  letter-spacing found {ls_count} time(s)")
    print("   Note: Verify it's not applied to Persian text")
else:
    print("✅ No letter-spacing found")

print("")

if errors:
    print("ERRORS:")
    for e in errors:
        print(f"  - {e}")
    sys.exit(1)
elif warnings:
    print("WARNINGS:")
    for w in warnings:
        print(f"  - {w}")
    sys.exit(0)
else:
    print("✅ PASS — Font declarations valid")
    sys.exit(0)
PYEOF
