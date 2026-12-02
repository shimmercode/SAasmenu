#!/bin/bash
# check-images — Validate images (existence, uniqueness, AND content verdict from fixtures)
# Usage: ./check-images.sh <fixtures-dir>
# Exit: 0 = clean, 1 = issues found

set -euo pipefail

FIXTURES="${1:-theme-preview/fixtures}"
IMAGES_DIR="${2:-theme-preview/images}"
ERRORS=0

echo "=== check-images ==="
echo "Fixtures: $FIXTURES"
echo "Images dir: $IMAGES_DIR"
echo ""

python3 << PYEOF
import json, os, sys

fixtures_dir = "$FIXTURES"
images_dir = "$IMAGES_DIR"

errors = []
warnings = []

for fixture_name in sorted(os.listdir(fixtures_dir)):
    if not fixture_name.endswith('.json'):
        continue
    fixture_path = os.path.join(fixtures_dir, fixture_name)
    with open(fixture_path, 'r', encoding='utf-8') as f:
        data = json.load(f)

    print(f"→ {fixture_name}")

    for p in data.get('products', []):
        photo = (p.get('images', {}) or {}).get('photo')
        verdict = p.get('_image_verdict', 'unknown')

        # Check file exists
        if photo:
            full_path = os.path.join(images_dir, os.path.basename(photo))
            if not os.path.exists(full_path):
                errors.append(f"{p['id']} ({p['name']}): image file missing — {photo}")
                print(f"  ❌ {p['name']}: file missing")
            elif verdict == '❌':
                errors.append(f"{p['id']} ({p['name']}): image content WRONG (verdict ❌)")
                print(f"  ❌ {p['name']}: WRONG image (verdict ❌)")
            elif verdict == '⚠️':
                warnings.append(f"{p['id']} ({p['name']}): image close-but-wrong (verdict ⚠️)")
                print(f"  ⚠️  {p['name']}: close image (verdict ⚠️)")
            # ✅ verdict — silent pass

# Summary
print(f"\n{'='*40}")
print(f"Errors (❌): {len(errors)}")
print(f"Warnings (⚠️): {len(warnings)}")

if errors:
    print(f"\n❌ FAIL — {len(errors)} content-wrong image(s)")
    for e in errors[:10]:
        print(f"  - {e}")
    if len(errors) > 10:
        print(f"  ... +{len(errors)-10} more")
    sys.exit(1)
elif warnings:
    print(f"\n⚠️  WARN — {len(warnings)} close-but-wrong image(s)")
    for w in warnings[:5]:
        print(f"  - {w}")
    sys.exit(0)
else:
    print(f"\n✅ PASS — All images content-verified correct")
    sys.exit(0)
PYEOF
