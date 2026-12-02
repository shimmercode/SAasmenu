#!/bin/bash
# check-data — Validate fixture data against contract
# Usage: ./check-data.sh <fixtures-directory>
# Exit: 0 = valid, 1 = invalid

set -euo pipefail

FIXTURES="${1:-theme-preview/fixtures}"
ERRORS=0

echo "=== check-data ==="
echo "Checking: $FIXTURES"
echo ""

for fixture in "$FIXTURES"/*.json; do
  [ -f "$fixture" ] || continue
  
  basename=$(basename "$fixture")
  echo "→ $basename"
  
  # Parse JSON and validate
  result=$(python3 << PYEOF
import json, sys

with open("$fixture", "r", encoding="utf-8") as f:
    data = json.load(f)

errors = []

# Check required keys
if "restaurant" not in data:
    errors.append("Missing 'restaurant' key")
if "categories" not in data:
    errors.append("Missing 'categories' key")
if "products" not in data:
    errors.append("Missing 'products' key")

# Validate categories
if "categories" in data:
    cats = data["categories"]
    if len(cats) < 1:
        errors.append(f"0 categories (need ≥1)")
    for i, cat in enumerate(cats):
        if "id" not in cat:
            errors.append(f"Category {i}: missing 'id'")
        if "name" not in cat:
            errors.append(f"Category {i}: missing 'name'")

# Validate products
if "products" in data:
    prods = data["products"]
    if len(prods) < 1:
        errors.append(f"0 products (need ≥1)")
    
    # Check each product
    for i, prod in enumerate(prods):
        required = ["id", "category_id", "name", "description", "price"]
        for key in required:
            if key not in prod:
                errors.append(f"Product {i} ({prod.get('id','?')}): missing '{key}'")
                break  # one error per product
        
        # Validate price is number
        if "price" in prod and not isinstance(prod["price"], (int, float)):
            errors.append(f"Product {i}: price is not a number")
        
        # Validate category_id exists
        if "category_id" in prod and "categories" in data:
            valid_cats = [c["id"] for c in data["categories"]]
            if prod["category_id"] not in valid_cats:
                errors.append(f"Product {i}: category_id '{prod['category_id']}' not in categories")
        
        # Check for images
        if "images" not in prod and "photo" not in prod:
            errors.append(f"Product {i}: missing 'images'")

# Validate categories ≥10 products
if "categories" in data and "products" in data:
    cat_counts = {}
    for prod in data["products"]:
        cat_id = prod.get("category_id")
        cat_counts[cat_id] = cat_counts.get(cat_id, 0) + 1
    
    for cat in data["categories"]:
        count = cat_counts.get(cat["id"], 0)
        if count < 10:
            errors.append(f"Category '{cat['id']}' has {count} products (need ≥10)")

if errors:
    print("ERRORS:")
    for e in errors:
        print(f"  - {e}")
    sys.exit(1)
else:
    cat_count = len(data.get("categories", []))
    prod_count = len(data.get("products", []))
    print(f"  ✅ {cat_count} categories, {prod_count} products")
    sys.exit(0)
PYEOF
  )
  
  echo "$result"
  
  if [ $? -ne 0 ]; then
    ERRORS=$((ERRORS + 1))
  fi
  echo ""
done

if [ $ERRORS -eq 0 ]; then
  echo "✅ PASS — All fixtures valid"
  exit 0
else
  echo "❌ FAIL — $ERRORS fixture(s) invalid"
  exit 1
fi
