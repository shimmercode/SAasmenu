#!/bin/bash
# check-no-emoji — Scan source code for emoji characters
# Usage: ./check-no-emoji.sh <file-or-directory>
# Exit: 0 = clean, 1 = violations found

set -euo pipefail

TARGET="${1:-theme-preview}"
VIOLATIONS=0

echo "=== check-no-emoji ==="
echo "Scanning: $TARGET"
echo ""

# Scan files
while IFS= read -r file; do
  # Skip binary files
  [[ "$file" == *".png" ]] && continue
  [[ "$file" == *".jpg" ]] && continue
  [[ "$file" == *".webp" ]] && continue
  [[ "$file" == *".woff"* ]] && continue

  # Check for emoji ranges using Python
  if python3 -c "
import re, sys
with open('$file', 'r', encoding='utf-8', errors='ignore') as f:
    content = f.read()
emoji_pattern = re.compile(
    '['
    '\U0001F300-\U0001F9FF'
    '\U00002600-\U000027BF'
    '\U0000FE00-\U0000FE0F'
    ']+',
    re.UNICODE
)
matches = emoji_pattern.findall(content)
if matches:
    print(f'Found: {matches[:5]}')
    sys.exit(1)
sys.exit(0)
" 2>/dev/null; then
    :
  else
    echo "❌ $file: emoji found"
    VIOLATIONS=$((VIOLATIONS + 1))
  fi
done < <(find "$TARGET" -type f \( -name "*.html" -o -name "*.js" -o -name "*.css" -o -name "*.php" -o -name "*.md" \) 2>/dev/null)

echo ""
if [ $VIOLATIONS -eq 0 ]; then
  echo "✅ PASS — No emoji characters found"
  exit 0
else
  echo "❌ FAIL — Emoji found in $VIOLATIONS file(s)"
  exit 1
fi
