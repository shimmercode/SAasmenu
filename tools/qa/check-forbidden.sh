#!/bin/bash
# check-forbidden — Scan source code for commerce-related terms (word boundary)
# Usage: ./check-forbidden.sh <file-or-directory>
# Exit: 0 = clean, 1 = violations found

set -euo pipefail

TARGET="${1:-theme-preview}"
VIOLATIONS=0

echo "=== check-forbidden ==="
echo "Scanning: $TARGET"
echo ""

# English terms (word boundary)
EN_TERMS=(
  "cart"
  "checkout"
  "basket"
  "order"
  "payment"
  "add-to-cart"
)

# Persian terms
FA_TERMS=(
  "سبد"
  "سفارش"
  "خرید"
  "پرداخت"
  "افزودن به سبد"
)

# Scan files
while IFS= read -r file; do
  # Skip node_modules, .git, binary files
  [[ "$file" == *node_modules* ]] && continue
  [[ "$file" == *.git* ]] && continue
  [[ "$file" == *".png" ]] && continue
  [[ "$file" == *".jpg" ]] && continue
  [[ "$file" == *".webp" ]] && continue

  # Check English terms with word boundary
  for term in "${EN_TERMS[@]}"; do
    if grep -qE "\b${term}\b" "$file" 2>/dev/null; then
      # Check if it's in CSS property (border, order) — exclude
      matches=$(grep -nE "\b${term}\b" "$file" | grep -v "^\s*//\|border\|border-radius\|border-bottom" || true)
      if [ -n "$matches" ]; then
        echo "❌ $file: found '$term'"
        echo "$matches" | head -3
        VIOLATIONS=$((VIOLATIONS + 1))
      fi
    fi
  done

  # Check Persian terms
  for term in "${FA_TERMS[@]}"; do
    if grep -q "$term" "$file" 2>/dev/null; then
      matches=$(grep -n "$term" "$file" | grep -v "^\s*//" || true)
      if [ -n "$matches" ]; then
        echo "❌ $file: found '$term'"
        echo "$matches" | head -3
        VIOLATIONS=$((VIOLATIONS + 1))
      fi
    fi
  done
done < <(find "$TARGET" -type f -name "*.html" -o -name "*.js" -o -name "*.css" -o -name "*.php" -o -name "*.json" 2>/dev/null)

echo ""
if [ $VIOLATIONS -eq 0 ]; then
  echo "✅ PASS — No forbidden commerce terms found"
  exit 0
else
  echo "❌ FAIL — $VIOLATIONS violation(s) found"
  exit 1
fi
